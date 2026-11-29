@extends('layouts.app')

@section('title', 'Data Anggota - Perpustakaan')

@section('content')
<style>
    body {
        background: #dceeff;
        font-family: Arial, sans-serif;
    }

    .member-container {
        max-width: 1200px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .page-title {
        color: #173c5c;
        margin-bottom: 8px;
        font-weight: bold;
    }

    .subtitle {
        color: #66829d;
        margin-bottom: 25px;
    }

    .member-card {
        background: white;
        border-radius: 15px;
        overflow-x: auto;
        box-shadow: 0 5px 20px rgba(16,43,80,.06);
    }

    .card-heading {
        padding: 22px;
        border-bottom: 1px solid #e5edf5;
    }

    .card-heading h4 {
        color: #173c5c;
        margin: 0 0 5px;
    }

    .search-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 20px 22px;
    }

    .search-form input {
        flex: 1;
        min-width: 220px;
        padding: 11px 14px;
        border: 1px solid #d5e2ef;
        border-radius: 8px;
    }

    .btn {
        display: inline-block;
        padding: 9px 13px;
        border: 0;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: bold;
    }

    .btn-add, .btn-search {
        background: #204768;
        color: white;
    }

    .btn-reset {
        background: #e5f1fb;
        color: #17466e;
    }

    .btn-detail {
        background: #e5f1fb;
        color: #17466e;
    }

    .btn-edit {
        background: #fff1c7;
        color: #936500;
    }

    .btn-delete {
        background: #fde5e5;
        color: #b42323;
    }

    table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    th, td {
        padding: 15px 18px;
        border-bottom: 1px solid #e5edf5;
        text-align: left;
    }

    th {
        background: #f5f9fd;
        color: #52718e;
        font-size: 12px;
        text-transform: uppercase;
    }

    td {
        color: #24445f;
    }

    .action {
        display: flex;
        gap: 6px;
    }

    .message {
        padding: 13px 18px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .success {
        background: #d1fae5;
        color: #065f46;
    }

    .error {
        background: #fde5e5;
        color: #b42323;
    }

    .pagination-area {
        padding: 20px;
    }

    .pagination-area nav {
        display: flex;
        justify-content: center;
    }

    .pagination-area svg {
        width: 18px;
        height: 18px;
    }
</style>

<div class="member-container">

    <h1 class="page-title">Data Anggota</h1>
    <p class="subtitle">Kelola data anggota perpustakaan.</p>

    @if(session('success'))
        <div class="message success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="message error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="member-card">

        <div class="card-heading">
            <h4>Daftar Anggota</h4>
            <span style="color:#71869b;">Informasi anggota yang terdaftar.</span>
        </div>

        <form action="{{ route('members.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Cari kode anggota, nama, atau nomor telepon..."
                value="{{ $search ?? '' }}"
            >

            <button type="submit" class="btn btn-search">Cari</button>

            @if(!empty($search))
                <a href="{{ route('members.index') }}" class="btn btn-reset">Reset</a>
            @endif

            <a href="{{ route('members.create') }}" class="btn btn-add">
                + Tambah Anggota
            </a>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Anggota</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>No. Telepon</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($members as $member)
                    <tr>
                        <td>{{ $members->firstItem() + $loop->index }}</td>
                        <td>{{ $member->kode_anggota }}</td>
                        <td><strong>{{ $member->nama }}</strong></td>
                        <td>{{ $member->jenis_kelamin }}</td>
                        <td>{{ $member->no_telepon }}</td>
                        <td>{{ $member->tanggal_daftar }}</td>
                        <td>
                            <div class="action">
                                <a href="{{ route('members.show', $member->id) }}"
                                   class="btn btn-detail">Detail</a>

                                <a href="{{ route('members.edit', $member->id) }}"
                                   class="btn btn-edit">Edit</a>

                                <form action="{{ route('members.destroy', $member->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:25px;">
                            @if(!empty($search))
                                Anggota dengan kata kunci tersebut tidak ditemukan.
                            @else
                                Belum ada data anggota.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($members->hasPages())
            <div class="pagination-area">
                {{ $members->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
