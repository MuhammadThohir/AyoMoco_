<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoanApiController extends Controller
{
    private const MAX_BOOKS = 3;
    private const DAYS = 7;

    public function index(Request $request)
    {
        $query = Loan::with(['member', 'details.book'])->latest('id');

        if ($request->user()->role !== 'admin') {
            $query->where('member_id', $request->user()->member?->id ?? 0);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return response()->json(['data' => $query->get()]);
    }

    public function show(Request $request, string $id)
    {
        $loan = Loan::with(['member', 'details.book'])->findOrFail($id);
        abort_if(
            $request->user()->role !== 'admin' && $loan->member_id !== $request->user()->member?->id,
            403,
            'Akses ditolak'
        );

        return response()->json(['data' => $loan]);
    }

    public function store(Request $request)
    {
        $isAdmin = $request->user()->role === 'admin';
        $data = $request->validate([
            'member_id'       => [$isAdmin ? 'required' : 'nullable', 'integer', 'exists:members,id'],
            'items'           => ['required', 'array', 'min:1'],
            'items.*.book_id' => ['required', 'integer', 'distinct', 'exists:books,id'],
            'items.*.qty'     => ['required', 'integer', 'min:1'],
            'notes'           => ['nullable', 'string'],
        ]);

        // User hanya boleh meminjam atas nama sendiri.
        $memberId = $isAdmin ? $data['member_id'] : $request->user()->member?->id;

        if (!$memberId) {
            $this->fail('member_id', 'Akun ini belum memiliki data anggota.');
        }
        if (array_sum(array_column($data['items'], 'qty')) > self::MAX_BOOKS) {
            $this->fail('items', 'Maksimal ' . self::MAX_BOOKS . ' eksemplar per transaksi.');
        }
        if (Loan::where('member_id', $memberId)->where('status', 'approved')
            ->whereDate('due_date', '<', today())->exists()) {
            $this->fail('member_id', 'Masih ada peminjaman yang melewati jatuh tempo.');
        }

        $loan = DB::transaction(function () use ($data, $memberId) {
            $loan = Loan::create([
                'member_id' => $memberId,
                'loan_code' => 'PJM-' . Str::upper(Str::random(8)),
                'loan_date' => today(),
                'due_date'  => today()->addDays(self::DAYS),
                'status'    => 'pending',
                'notes'     => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $book = Book::findOrFail($item['book_id']);
                if ($book->available_stock < $item['qty']) {
                    $this->fail('items', "Stok buku \"{$book->title}\" tidak mencukupi.");
                }
                // Stok belum dikurangi sampai admin menyetujui.
                $loan->details()->create(['book_id' => $book->id, 'quantity' => $item['qty']]);
            }

            return $loan;
        });

        return response()->json([
            'message' => 'Pengajuan peminjaman menunggu persetujuan admin.',
            'data'    => $loan->load(['member', 'details.book']),
        ], 201);
    }

    public function approve(Request $request, string $id)
    {
        $loan = DB::transaction(function () use ($request, $id) {
            $loan = $this->lockPending($id);

            foreach ($loan->details as $detail) {
                $book = Book::lockForUpdate()->findOrFail($detail->book_id);
                $before = $book->available_stock;

                if ($before < $detail->quantity) {
                    $this->fail('items', "Stok buku \"{$book->title}\" tidak mencukupi.");
                }

                $book->update(['available_stock' => $before - $detail->quantity]);
                StockLog::create([
                    'book_id' => $book->id,
                    'user_id' => $request->user()->id,
                    'type' => 'loan',
                    'quantity' => -$detail->quantity,
                    'stock_before' => $before,
                    'stock_after' => $before - $detail->quantity,
                    'reference_type' => 'loan',
                    'reference_id' => $loan->id,
                ]);
            }

            $loan->forceFill([
                'status' => 'approved',
                'loan_date' => today(),
                'due_date' => today()->addDays(self::DAYS),
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ])->save();

            return $loan;
        });

        return response()->json(['message' => 'Peminjaman disetujui.', 'data' => $loan->load('details.book')]);
    }

    public function reject(Request $request, string $id)
    {
        $loan = DB::transaction(function () use ($request, $id) {
            $loan = $this->lockPending($id);
            $loan->forceFill([
                'status' => 'rejected',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ])->save();

            return $loan;
        });

        return response()->json(['message' => 'Peminjaman ditolak. Stok tidak berubah.', 'data' => $loan]);
    }

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $loan = Loan::lockForUpdate()->findOrFail($id);

            if (!in_array($loan->status, ['pending', 'rejected'], true)) {
                $this->fail('loan', 'Hanya pengajuan pending atau ditolak yang dapat dihapus.');
            }

            $loan->delete();
        });

        return response()->json(['message' => 'Data peminjaman berhasil dihapus.']);
    }

    private function lockPending(string $id): Loan
    {
        $loan = Loan::lockForUpdate()->findOrFail($id);

        if ($loan->status !== 'pending') {
            $this->fail('status', 'Hanya pengajuan pending yang dapat diproses.');
        }

        return $loan;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => [$message]]);
    }
}
