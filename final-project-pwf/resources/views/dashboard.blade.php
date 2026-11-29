@extends('layouts.app')

@section('title', 'Dashboard Perpustakaan')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold">Dashboard Perpustakaan</h2>
    <p class="text-muted mb-0">
        Selamat datang, {{ $user->name }}!
        Kamu login sebagai {{ ucfirst($user->role) }}.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Buku</p>
                <h3 class="fw-bold text-primary">{{ $totalBuku }}</h3>
                <a href="{{ route('books.index') }}" class="small">Lihat buku</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Anggota</p>
                <h3 class="fw-bold text-primary">{{ $totalAnggota }}</h3>
                <a href="{{ route('members.index') }}" class="small">Lihat anggota</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Kategori</p>
                <h3 class="fw-bold text-primary">{{ $totalKategori }}</h3>
                <a href="{{ route('categories.index') }}" class="small">Lihat kategori</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Peminjaman</p>
                <h3 class="fw-bold text-primary">{{ $totalPeminjaman }}</h3>
                <a href="{{ route('loans.index') }}" class="small">Lihat transaksi</a>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Sedang Dipinjam</p>
                <h3 class="fw-bold text-warning">{{ $peminjamanAktif }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Sudah Dikembalikan</p>
                <h3 class="fw-bold text-success">{{ $peminjamanSelesai }}</h3>
            </div>
        </div>
    </div>

</div>

@if($user->role === 'admin')
    <div class="alert alert-primary">
        <strong>Panel Admin:</strong>
        Kamu memiliki akses untuk mengelola data buku, kategori, anggota,
        transaksi, dan pengguna.
        <a href="{{ route('users.index') }}" class="alert-link">
            Kelola pengguna
        </a>
    </div>
@else
    <div class="alert alert-info">
        <strong>Panel Petugas:</strong>
        Kamu dapat mengelola data buku, kategori, anggota, serta transaksi
        peminjaman dan pengembalian.
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Transaksi Peminjaman Terbaru</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Peminjaman</th>
                        <th>Anggota</th>
                        <th>Petugas</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksiTerbaru as $transaksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $transaksi->kode_peminjaman }}</td>
                            <td>{{ $transaksi->member->nama ?? '-' }}</td>
                            <td>{{ $transaksi->user->name ?? '-' }}</td>
                            <td>{{ $transaksi->tanggal_pinjam }}</td>
                            <td>{{ $transaksi->tanggal_jatuh_tempo }}</td>
                            <td>
                                @if($transaksi->status === 'dipinjam')
                                    <span class="badge bg-warning text-dark">
                                        Dipinjam
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        Dikembalikan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada transaksi peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('loans.index') }}" class="btn btn-primary btn-sm">
            Lihat Semua Transaksi
        </a>
    </div>
</div>
@endsection
