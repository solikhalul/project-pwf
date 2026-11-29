@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Tambah Peminjaman Buku</h2>

        <a href="{{ route('loans.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- Pesan error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Peminjaman gagal!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        {{-- Data anggota dan tanggal --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <strong>Informasi Peminjaman</strong>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Anggota Perpustakaan</label>

                    <select name="member_id" class="form-control" required>
                        <option value="">-- Pilih Anggota --</option>

                        @foreach($members as $member)
                            <option value="{{ $member->id }}"
                                {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->kode_anggota }} - {{ $member->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Pinjam</label>

                        <input type="date"
                               name="tanggal_pinjam"
                               class="form-control"
                               value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Jatuh Tempo</label>

                        <input type="date"
                               name="tanggal_jatuh_tempo"
                               class="form-control"
                               value="{{ old('tanggal_jatuh_tempo') }}"
                               required>
                    </div>
                </div>

            </div>
        </div>

        {{-- Daftar buku --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <strong>Daftar Buku yang Dipinjam</strong>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Cari Judul Buku</label>

                    <input type="text"
                           id="searchBook"
                           class="form-control"
                           placeholder="Ketik judul buku yang ingin dicari...">
                </div>

                <div id="book-list">

                    <div class="row book-item mb-3">

                        <div class="col-md-8">
                            <label class="form-label">Pilih Buku</label>

                            <select name="books[0][book_id]"
                                    class="form-control book-select"
                                    required>

                                <option value="">-- Pilih Buku --</option>

                                @foreach($books as $book)
                                    <option value="{{ $book->id }}"
                                        data-title="{{ strtolower($book->judul) }}"
                                        {{ old('books.0.book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->judul }} (Stok: {{ $book->stok }})
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jumlah</label>

                            <input type="number"
                                   name="books[0][jumlah]"
                                   class="form-control"
                                   min="1"
                                   value="{{ old('books.0.jumlah', 1) }}"
                                   required>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button"
                                    class="btn btn-danger remove-button"
                                    onclick="removeBook(this)"
                                    disabled>
                                X
                            </button>
                        </div>

                    </div>

                </div>

                <button type="button"
                        class="btn btn-outline-primary btn-sm"
                        onclick="addBook()">
                    + Tambah Buku
                </button>

            </div>
        </div>

        {{-- Tombol --}}
        <div class="mb-4">
            <button type="submit" class="btn btn-primary">
                Simpan Peminjaman
            </button>

            <a href="{{ route('loans.index') }}"
               class="btn btn-secondary">
                Batal
            </a>
        </div>

    </form>
</div>

<script>
    let bookIndex = 1;

    // Tambah pilihan buku
    function addBook() {
        const container = document.getElementById('book-list');

        const row = document.createElement('div');
        row.className = 'row book-item mb-3';

        row.innerHTML = `
            <div class="col-md-8">
                <label class="form-label">Pilih Buku</label>

                <select name="books[${bookIndex}][book_id]"
                        class="form-control book-select"
                        required>
                    <option value="">-- Pilih Buku --</option>

                    @foreach($books as $book)
                        <option value="{{ $book->id }}"
                                data-title="{{ strtolower($book->judul) }}">
                            {{ $book->judul }} (Stok: {{ $book->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Jumlah</label>

                <input type="number"
                       name="books[${bookIndex}][jumlah]"
                       class="form-control"
                       min="1"
                       value="1"
                       required>
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button type="button"
                        class="btn btn-danger remove-button"
                        onclick="removeBook(this)">
                    X
                </button>
            </div>
        `;

        container.appendChild(row);
        bookIndex++;

        applyBookSearch();
    }

    // Hapus pilihan buku
    function removeBook(button) {
        button.closest('.book-item').remove();
    }

    // Pencarian judul buku
    document.getElementById('searchBook').addEventListener('input', function () {
        applyBookSearch();
    });

    function applyBookSearch() {
        const keyword = document.getElementById('searchBook')
            .value.toLowerCase();

        document.querySelectorAll('.book-select').forEach(function (select) {
            Array.from(select.options).forEach(function (option, index) {
                if (index === 0) {
                    return;
                }

                const title = option.getAttribute('data-title') || '';

                option.hidden = !title.includes(keyword);
            });
        });
    }
</script>
@endsection
