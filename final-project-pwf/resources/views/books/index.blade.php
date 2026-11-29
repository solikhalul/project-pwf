@extends('layouts.app')

@section('title', 'Koleksi Buku - Perpustakaan')

@section('content')

<style>
    body {
        font-family: Arial, sans-serif;
        background: #dceeff;
        margin: 0;
    }

    .book-container {
        max-width: 1250px;
        margin: 35px auto;
        padding: 0 25px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 30px;
    }

    .eyebrow {
        color: #52789b;
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 2px;
    }

    h1 {
        color: #173c5c;
        font-size: 36px;
        margin: 8px 0;
    }

    .subtitle {
        color: #66829d;
        margin: 0;
    }

    .header-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
    }

    .user-info {
        background: white;
        padding: 10px 15px;
        border-radius: 10px;
        color: #173c5c;
        box-shadow: 0 3px 12px rgba(0,0,0,.05);
    }

    .role {
        display: inline-block;
        background: #e3f1ff;
        color: #17466e;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        margin-left: 5px;
    }

    .btn {
        display: inline-block;
        padding: 11px 17px;
        color: white;
        text-decoration: none;
        border-radius: 9px;
        border: none;
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
    }

    .add {
        background: #204768;
    }

    .logout {
        background: #dc3545;
    }

    .success {
        background: #d1fae5;
        color: #065f46;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: 1px solid #a7e6c3;
        border-radius: 10px;
    }

    .table-card {
        background: white;
        border-radius: 18px;
        overflow-x: auto;
        box-shadow: 0 5px 20px rgba(16,43,80,.06);
    }

    .table-heading {
        padding: 22px 25px;
        border-bottom: 1px solid #e5edf5;
    }

    .table-heading h2 {
        color: #173c5c;
        margin: 0 0 6px;
        font-size: 23px;
    }

    .table-heading p {
        color: #71869b;
        margin: 0;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        padding: 20px 25px;
        border-bottom: 1px solid #e5edf5;
    }

    .search-input {
        flex: 1;
        min-width: 220px;
        padding: 12px 15px;
        border: 1px solid #d5e2ef;
        border-radius: 9px;
        font-size: 14px;
        outline: none;
    }

    .search-input:focus {
        border-color: #204768;
    }

    .search-btn {
        background: #204768;
    }

    .reset-btn {
        background: #e5f1fb;
        color: #17466e;
        text-decoration: none;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    th, td {
        padding: 16px 20px;
        border-bottom: 1px solid #e5edf5;
        text-align: left;
    }

    th {
        background: #f5f9fd;
        color: #52718e;
        font-size: 13px;
        text-transform: uppercase;
    }

    td {
        color: #24445f;
    }

    .action {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .action .btn {
        padding: 8px 11px;
        font-size: 12px;
    }

    .detail {
        background: #e5f1fb;
        color: #17466e;
    }

    .edit {
        background: #fff1c7;
        color: #936500;
    }

    .delete {
        background: #fde5e5;
        color: #b42323;
    }

    .pagination-area {
        padding: 20px 25px;
    }

    .pagination-info {
        color: #71869b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .pagination-area nav {
        display: flex;
        justify-content: center;
    }

    .pagination-area svg {
        width: 18px;
        height: 18px;
    }

    @media(max-width: 700px) {
        .book-container {
            margin: 20px auto;
            padding: 0 15px;
        }

        .page-header {
            align-items: flex-start;
        }

        .header-right {
            justify-content: flex-start;
        }

        h1 {
            font-size: 29px;
        }
    }
</style>

<div class="book-container">

    <div class="page-header">
        <div>
            <div class="eyebrow">LIBRARY MANAGEMENT</div>
            <h1>Koleksi Buku</h1>
            <p class="subtitle">
                Kelola dan lihat seluruh koleksi buku perpustakaan.
            </p>
        </div>

        <div class="header-right">

            <div class="user-info">
                <strong>{{ Auth::user()->name }}</strong>
                <span class="role">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>

            <a href="{{ route('books.create') }}" class="btn add">
                + Tambah Buku
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn logout">
                    Logout
                </button>
            </form>

        </div>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-card">

        <div class="table-heading">
            <h2>Daftar Buku</h2>
            <p>Semua buku yang tersimpan di perpustakaan.</p>
        </div>

        {{-- Form pencarian --}}
        <form action="{{ route('books.index') }}" method="GET" class="search-form">

            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Cari judul, penulis, tahun, atau kategori..."
                value="{{ $search ?? '' }}"
            >

            <button type="submit" class="btn search-btn">
                Cari Buku
            </button>

            @if(!empty($search))
                <a href="{{ route('books.index') }}" class="btn reset-btn">
                    Reset
                </a>
            @endif

        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Buku</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>
                            {{ $books->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $book->judul }}</strong><br>
                            <span style="color:#71869b;font-size:14px;">
                                {{ $book->penulis }}
                            </span>
                        </td>

                        <td>{{ $book->tahun_terbit ?? '-' }}</td>

                        <td>{{ $book->stok }}</td>

                        <td>
                            {{ $book->category->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            <div class="action">

                                <a href="{{ route('books.show', $book->id) }}"
                                   class="btn detail">
                                    Detail
                                </a>

                                <a href="{{ route('books.edit', $book->id) }}"
                                   class="btn edit">
                                    Edit
                                </a>

                                <form action="{{ route('books.destroy', $book->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:25px;">
                            @if(!empty($search))
                                Buku dengan kata kunci "{{ $search }}" tidak ditemukan.
                            @else
                                Belum ada data buku.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($books->hasPages())
            <div class="pagination-area">

                <div class="pagination-info">
                    Menampilkan {{ $books->firstItem() }} -
                    {{ $books->lastItem() }} dari {{ $books->total() }} buku.
                </div>

                {{ $books->links() }}

            </div>
        @endif

    </div>

</div>

@endsection
