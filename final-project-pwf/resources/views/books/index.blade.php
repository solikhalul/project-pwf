@extends('layouts.app')

@section('title', 'Daftar Buku - Perpustakaan')

@section('content')

<style>
    body {
        background: #f0f4fa;
    }

    .book-container {
        max-width: 1100px;
        margin: 35px auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(16, 43, 80, 0.08);
    }

    h1 {
        color: #102b50;
        margin-bottom: 20px;
    }

    .btn {
        display: inline-block;
        padding: 9px 14px;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .add {
        background: #153d6b;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    th {
        background: #153d6b;
        color: white;
    }

    .success {
        background: #d1fae5;
        padding: 12px;
        margin-top: 15px;
        border-radius: 5px;
    }

    .action {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .detail {
        background: #2563eb;
    }

    .edit {
        background: #f59e0b;
    }

    .delete {
        background: #dc2626;
    }
</style>

<div class="book-container">

    <h1>Daftar Buku Perpustakaan</h1>

    <a href="{{ route('books.create') }}" class="btn add">
        + Tambah Buku
    </a>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tahun Terbit</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $book->judul }}</td>
                    <td>{{ $book->penulis }}</td>
                    <td>{{ $book->category->nama_kategori ?? '-' }}</td>
                    <td>{{ $book->tahun_terbit ?? '-' }}</td>
                    <td>{{ $book->stok }}</td>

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
                    <td colspan="7" style="text-align:center;">
                        Belum ada data buku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection