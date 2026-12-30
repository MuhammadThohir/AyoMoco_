
@extends('layout.admin')

@section('content')
<div class="content-body">
    <div class="container-fluid">

        {{-- HEADER HALAMAN --}}
        <div class="row page-titles mx-0">
            <div class="col-sm-8 p-md-0">
                <h4>Dashboard</h4>
                <p class="mb-0">Selamat datang di sistem inventory perpustakaan.</p>
            </div>
        </div>

        {{-- FORM PENGEMBALIAN --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <div class="mb-4">
                            <h4 class="card-title mb-2">Data Pengembalian</h4>
                            <p class="text-muted mb-0">
                                Catat dan pantau transaksi pengembalian buku.
                            </p>
                        </div>

                        {{-- PESAN ERROR --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>Periksa kembali data berikut:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($loanOptions->isEmpty())

                            <div class="alert alert-info">
                                Belum ada peminjaman yang disetujui dan memiliki
                                buku yang belum dikembalikan.
                            </div>

                            <a href="{{ route('returns.index') }}"
                               class="btn btn-secondary">
                                Kembali
                            </a>

                        @else

                            <form action="{{ route('returns.store') }}"
                                  method="POST"
                                  id="returnForm">

                                @csrf

                                {{-- INFORMASI TRANSAKSI --}}
                                <div class="row">

                                    {{-- PILIH PEMINJAMAN --}}
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <label for="loan_id">
                                            Pilih Peminjaman
                                            <span class="text-danger">*</span>
                                        </label>

                                        <select name="loan_id"
                                                id="loan_id"
                                                class="form-control"
                                                required>

                                            <option value="">
                                                -- Pilih Peminjaman --
                                            </option>

                                            @foreach($loanOptions as $loan)
                                                <option value="{{ $loan['id'] }}"
                                                    {{ old('loan_id') == $loan['id'] ? 'selected' : '' }}>
                                                    {{ $loan['code'] }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    {{-- NAMA ANGGOTA --}}
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <label for="member_name">
                                            Nama Anggota
                                        </label>

                                        <input type="text"
                                               id="member_name"
                                               class="form-control"
                                               placeholder="Otomatis terisi"
                                               readonly>
                                    </div>

                                    {{-- KODE PEMINJAMAN --}}
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <label for="loan_code">
                                            Kode Peminjaman
                                        </label>

                                        <input type="text"
                                               id="loan_code"
                                               class="form-control"
                                               placeholder="Otomatis terisi"
                                               readonly>
                                    </div>

                                    {{-- TANGGAL PENGEMBALIAN --}}
                                    <div class="col-lg-3 col-md-6 mb-3">
                                        <label for="return_date">
                                            Tanggal Pengembalian
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="date"
                                               name="return_date"
                                               id="return_date"
                                               class="form-control"
                                               value="{{ old('return_date', now()->toDateString()) }}"
                                               required>
                                    </div>

                                </div>

                                <hr>

                                {{-- DAFTAR BUKU --}}
                                <div class="mt-4 mb-3">
                                    <h5 class="mb-2">
                                        Daftar Buku yang Dikembalikan
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Pilih buku yang dikembalikan, kemudian
                                        tentukan jumlah dan kondisi buku.
                                    </p>
                                </div>

                                <div id="bookList">
                                    <div class="alert alert-light border">
                                        Silakan pilih transaksi peminjaman
                                        terlebih dahulu.
                                    </div>
                                </div>

                                {{-- CATATAN --}}
                                <div class="form-group mt-4">
                                    <label for="notes">
                                        Catatan Pengembalian
                                    </label>

                                    <textarea name="notes"
                                              id="notes"
                                              class="form-control"
                                              rows="3"
                                              placeholder="Masukkan catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                                </div>

                                <hr>

                                {{-- TOMBOL --}}
                                <div class="mt-3">

                                    <button type="submit"
                                            class="btn btn-primary"
                                            id="submitButton"
                                            disabled>
                                        <i class="fa fa-save"></i>
                                        Catat Pengembalian
                                    </button>

                                    <button type="button"
                                            class="btn btn-secondary ml-2"
                                            onclick="window.location.reload()">
                                        <i class="fa fa-refresh"></i>
                                        Muat Ulang
                                    </button>

                                </div>

                            </form>

                        @endif

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@if($loanOptions->isNotEmpty())
<script>
document.addEventListener('DOMContentLoaded', function () {

    const loans = @json($loanOptions);

    const loanSelect = document.getElementById('loan_id');
    const memberName = document.getElementById('member_name');
    const loanCode = document.getElementById('loan_code');
    const bookList = document.getElementById('bookList');
    const submitButton = document.getElementById('submitButton');
    const returnForm = document.getElementById('returnForm');

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function updateSubmitButton() {
        const checked = bookList.querySelectorAll('.book-checkbox:checked');

        submitButton.disabled = checked.length === 0;
    }

    function renderBooks() {

        const selectedId = Number(loanSelect.value);

        const loan = loans.find(function (item) {
            return Number(item.id) === selectedId;
        });

        bookList.innerHTML = '';

        memberName.value = '';
        loanCode.value = '';

        if (!loan) {
            bookList.innerHTML = `
                <div class="alert alert-light border">
                    Silakan pilih transaksi peminjaman terlebih dahulu.
                </div>
            `;

            submitButton.disabled = true;
            return;
        }

        memberName.value = loan.member || '';
        loanCode.value = loan.code || '';

        if (!loan.details || loan.details.length === 0) {
            bookList.innerHTML = `
                <div class="alert alert-warning">
                    Tidak ada buku yang tersisa untuk dikembalikan.
                </div>
            `;

            submitButton.disabled = true;
            return;
        }

        loan.details.forEach(function (detail, index) {

            const card = document.createElement('div');

            card.className = 'card border mb-3';

            card.innerHTML = `
                <div class="card-body">

                    <div class="form-check mb-3">

                        <input type="checkbox"
                               class="form-check-input book-checkbox"
                               id="book_${index}">

                        <label class="form-check-label font-weight-bold"
                               for="book_${index}">
                            ${escapeHtml(detail.title)}
                        </label>

                        <div class="text-muted small mt-1">
                            Dipinjam: ${detail.borrowed} buku
                            &nbsp; | &nbsp;
                            Belum dikembalikan: ${detail.remaining} buku
                        </div>

                    </div>

                    <div class="book-fields" style="display:none;">

                        <input type="hidden"
                               name="loan_detail_ids[]"
                               value="${detail.id}"
                               disabled>

                        <div class="row">

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Jumlah Dikembalikan</label>

                                    <input type="number"
                                           name="quantities[]"
                                           class="form-control quantity-input"
                                           min="1"
                                           max="${detail.remaining}"
                                           value="1"
                                           disabled>

                                    <small class="text-muted">
                                        Maksimal ${detail.remaining} buku
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Kondisi Buku</label>

                                    <select name="conditions[]"
                                            class="form-control"
                                            disabled>

                                        <option value="good">Baik</option>
                                        <option value="damaged">Rusak</option>
                                        <option value="lost">Hilang</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Catatan Buku</label>

                                    <input type="text"
                                           name="detail_notes[]"
                                           class="form-control"
                                           placeholder="Opsional"
                                           disabled>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            `;

            bookList.appendChild(card);

            const checkbox = card.querySelector('.book-checkbox');
            const fields = card.querySelector('.book-fields');
            const inputs = fields.querySelectorAll('input, select');

            checkbox.addEventListener('change', function () {

                fields.style.display = this.checked ? 'block' : 'none';

                inputs.forEach(function (input) {
                    input.disabled = !checkbox.checked;
                });

                updateSubmitButton();
            });

            const quantityInput = card.querySelector('.quantity-input');

            quantityInput.addEventListener('input', function () {

                const max = Number(this.max);
                const value = Number(this.value);

                if (value > max) {
                    this.value = max;
                }

                if (value < 1 && this.value !== '') {
                    this.value = 1;
                }

            });

        });

        updateSubmitButton();
    }

    loanSelect.addEventListener('change', renderBooks);

    returnForm.addEventListener('submit', function (event) {

        const checked = bookList.querySelectorAll('.book-checkbox:checked');

        if (checked.length === 0) {
            event.preventDefault();
            alert('Pilih minimal satu buku yang dikembalikan.');
            return;
        }

        let valid = true;

        checked.forEach(function (checkbox) {

            const card = checkbox.closest('.card');
            const quantity = card.querySelector('.quantity-input');

            if (
                quantity.value === '' ||
                Number(quantity.value) < 1 ||
                Number(quantity.value) > Number(quantity.max)
            ) {
                valid = false;
            }

        });

        if (!valid) {
            event.preventDefault();
            alert('Periksa kembali jumlah buku yang dikembalikan.');
        }

    });

    // Tampilkan data jika transaksi sebelumnya sudah dipilih
    renderBooks();

});
</script>
@endif

@endsection
