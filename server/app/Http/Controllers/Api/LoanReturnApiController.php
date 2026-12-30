<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class LoanReturnApiController extends Controller
{
    /**
     * Menampilkan seluruh data pengembalian.
     */
    public function index()
    {
        $rows = DB::table('loan_returns as lr')
            ->join('loans as l', 'l.id', '=', 'lr.loan_id')
            ->leftJoin('members as m', 'm.id', '=', 'l.member_id')
            ->leftJoin('users as u', 'u.id', '=', 'lr.approved_by')
            ->select(
                'lr.id',
                'lr.loan_id',
                'lr.return_date',
                'lr.status',
                'lr.notes',
                'lr.approved_by',
                'lr.approved_at',
                'lr.created_at',
                'l.loan_code',
                'l.status as loan_status',
                'l.loan_date',
                'l.due_date',
                'm.name as member_name',
                'u.name as approved_by_name'
            )
            ->orderByDesc('lr.id')
            ->get();

        $returns = $rows->map(function ($row) {
            $details = DB::table('loan_return_details as lrd')
                ->join(
                    'loan_details as ld',
                    'ld.id',
                    '=',
                    'lrd.loan_detail_id'
                )
                ->join('books as b', 'b.id', '=', 'ld.book_id')
                ->where('lrd.loan_return_id', $row->id)
                ->select(
                    'b.id as book_id',
                    'b.title',
                    'lrd.loan_detail_id',
                    'lrd.quantity',
                    'lrd.condition',
                    'lrd.notes'
                )
                ->get();

            $row->books = $details;

            $row->books_summary = $details->map(function ($book) {
                return $book->title . ' (x' . $book->quantity . ')';
            })->implode(', ');

            $row->fine = Schema::hasColumn('loan_returns', 'fine')
                ? (float) (
                    DB::table('loan_returns')
                        ->where('id', $row->id)
                        ->value('fine') ?? 0
                )
                : 0;

            return $row;
        });

        return response()->json([
            'success' => true,
            'data' => $returns
        ]);
    }

    /**
     * Membuat pengajuan pengembalian buku.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_id' => ['required', 'integer', 'exists:loans,id'],
            'return_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'books' => ['required', 'array', 'min:1'],
            'books.*.loan_detail_id' => [
                'required',
                'integer',
                'distinct'
            ],
            'books.*.quantity' => [
                'required',
                'integer',
                'min:1'
            ],
            'books.*.condition' => [
                'required',
                'in:good,damaged,lost'
            ],
            'books.*.notes' => [
                'nullable',
                'string'
            ],
        ]);

        $return = DB::transaction(function () use ($validated) {

            $loan = Loan::query()
                ->lockForUpdate()
                ->find($validated['loan_id']);

            if (!$loan || $loan->status !== 'approved') {
                throw ValidationException::withMessages([
                    'loan_id' => [
                        'Peminjaman tidak tersedia untuk pengembalian.'
                    ]
                ]);
            }

            abort_if(
                auth()->user()->role !== 'admin' && $loan->member_id !== auth()->user()->member?->id,
                403,
                'Akses ditolak'
            );

            $existing = DB::table('loan_returns')
                ->where('loan_id', $loan->id)
                ->where('status', 'pending')
                ->exists();

            if ($existing) {
                throw ValidationException::withMessages([
                    'loan_id' => [
                        'Peminjaman ini sudah memiliki pengajuan pengembalian aktif atau telah selesai.'
                    ]
                ]);
            }

            $loanDetails = DB::table('loan_details')
                ->where('loan_id', $loan->id)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($validated['books'] as $item) {

                $loanDetail = $loanDetails->get(
                    $item['loan_detail_id']
                );

                if (!$loanDetail) {
                    throw ValidationException::withMessages([
                        'books' => [
                            'Detail buku tidak sesuai dengan peminjaman.'
                        ]
                    ]);
                }

                if ((int) $item['quantity'] > (int) $loanDetail->quantity) {
                    throw ValidationException::withMessages([
                        'books' => [
                            'Jumlah pengembalian melebihi jumlah peminjaman.'
                        ]
                    ]);
                }
            }

            $returnId = DB::table('loan_returns')->insertGetId([
                'loan_id' => $loan->id,
                'return_date' => $validated['return_date'] ?? now()->toDateString(),
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
                'approved_by' => null,
                'approved_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($validated['books'] as $item) {
                DB::table('loan_return_details')->insert([
                    'loan_return_id' => $returnId,
                    'loan_detail_id' => $item['loan_detail_id'],
                    'quantity' => $item['quantity'],
                    'condition' => $item['condition'],
                    'notes' => $item['notes'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return DB::table('loan_returns')
                ->where('id', $returnId)
                ->first();
        });

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan pengembalian berhasil dibuat.',
            'data' => $return
        ], 201);
    }

    /**
     * Menyetujui pengembalian buku.
     */
    public function approve(string $id)
    {
        $return = DB::transaction(function () use ($id) {

            $record = DB::table('loan_returns')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$record) {
                throw ValidationException::withMessages([
                    'return' => ['Data pengembalian tidak ditemukan.']
                ]);
            }

            if ($record->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => [
                        'Hanya pengajuan pending yang dapat disetujui.'
                    ]
                ]);
            }

            $loan = Loan::query()
                ->lockForUpdate()
                ->find($record->loan_id);

            if (!$loan || $loan->status !== 'approved') {
                throw ValidationException::withMessages([
                    'loan' => [
                        'Peminjaman tidak lagi berstatus approved.'
                    ]
                ]);
            }

            $returnDetails = DB::table('loan_return_details')
                ->where('loan_return_id', $record->id)
                ->get();

            if ($returnDetails->isEmpty()) {
                throw ValidationException::withMessages([
                    'details' => [
                        'Detail pengembalian tidak ditemukan.'
                    ]
                ]);
            }

            foreach ($returnDetails as $detail) {

                $loanDetail = DB::table('loan_details')
                    ->where('id', $detail->loan_detail_id)
                    ->where('loan_id', $loan->id)
                    ->first();

                if (!$loanDetail) {
                    throw ValidationException::withMessages([
                        'details' => [
                            'Detail peminjaman tidak ditemukan.'
                        ]
                    ]);
                }

                $previousQuantity = DB::table('loan_return_details as lrd')
                    ->join(
                        'loan_returns as lr',
                        'lr.id',
                        '=',
                        'lrd.loan_return_id'
                    )
                    ->where('lrd.loan_detail_id', $loanDetail->id)
                    ->where('lr.status', 'approved')
                    ->where('lr.id', '!=', $record->id)
                    ->sum('lrd.quantity');

                $quantity = (int) $detail->quantity;

                if (
                    $quantity + (int) $previousQuantity >
                    (int) $loanDetail->quantity
                ) {
                    throw ValidationException::withMessages([
                        'quantity' => [
                            'Jumlah pengembalian melebihi sisa buku yang dipinjam.'
                        ]
                    ]);
                }

                $book = Book::query()
                    ->lockForUpdate()
                    ->find($loanDetail->book_id);

                if (!$book) {
                    throw ValidationException::withMessages([
                        'book' => ['Data buku tidak ditemukan.']
                    ]);
                }

                // Buku kondisi baik dapat masuk kembali ke stok tersedia.
                if ($detail->condition === 'good') {

                    $newAvailable =
                        (int) $book->available_stock + $quantity;

                    if ($newAvailable > (int) $book->stock) {
                        throw ValidationException::withMessages([
                            'stock' => [
                                'Stok tersedia melebihi stok total untuk buku '
                                . $book->title
                            ]
                        ]);
                    }

                    \App\Models\StockLog::create([
                        'book_id' => $book->id,
                        'user_id' => auth()->id(),
                        'type' => 'return',
                        'quantity' => $quantity,
                        'stock_before' => $book->available_stock,
                        'stock_after' => $newAvailable,
                        'reference_type' => 'loan_return',
                        'reference_id' => $record->id,
                    ]);

                    $book->available_stock = $newAvailable;
                    $book->save();
                }

                // Buku rusak/poor tidak ditambahkan ke stok tersedia.
            }

            DB::table('loan_returns')
                ->where('id', $record->id)
                ->update([
                    'status' => 'approved',
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'updated_at' => now(),
                ]);

            // Periksa apakah semua buku dalam peminjaman sudah dikembalikan.
            $allLoanDetails = DB::table('loan_details')
                ->where('loan_id', $loan->id)
                ->get();

            $allReturned = true;

            foreach ($allLoanDetails as $loanDetail) {

                $returnedQuantity = DB::table('loan_return_details as lrd')
                    ->join(
                        'loan_returns as lr',
                        'lr.id',
                        '=',
                        'lrd.loan_return_id'
                    )
                    ->where('lrd.loan_detail_id', $loanDetail->id)
                    ->where('lr.status', 'approved')
                    ->sum('lrd.quantity');

                if (
                    (int) $returnedQuantity <
                    (int) $loanDetail->quantity
                ) {
                    $allReturned = false;
                    break;
                }
            }

            if ($allReturned) {
                $loan->status = 'completed';

                if (Schema::hasColumn('loans', 'returned_at')) {
                    $loan->returned_at = $record->return_date;
                }

                $loan->save();
            }

            return DB::table('loan_returns')
                ->where('id', $record->id)
                ->first();
        });

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian berhasil disetujui. Stok tersedia telah diperbarui.',
            'data' => $return
        ]);
    }

    /**
     * Menolak pengajuan pengembalian.
     */
    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:3']
        ]);

        $return = DB::transaction(function () use ($id, $validated) {

            $record = DB::table('loan_returns')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$record) {
                throw ValidationException::withMessages([
                    'return' => ['Data pengembalian tidak ditemukan.']
                ]);
            }

            if ($record->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => [
                        'Hanya pengajuan pending yang dapat ditolak.'
                    ]
                ]);
            }

            DB::table('loan_returns')
                ->where('id', $record->id)
                ->update([
                    'status' => 'rejected',
                    'notes' => $validated['notes'],
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                    'updated_at' => now(),
                ]);

            return DB::table('loan_returns')
                ->where('id', $record->id)
                ->first();
        });

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan pengembalian berhasil ditolak. Stok tidak berubah.',
            'data' => $return
        ]);
    }
}
