@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Peminjaman</h2>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr>
                    <th width="220">Kode Peminjaman</th>
                    <td>: {{ $loan->kode_peminjaman }}</td>
                </tr>
                <tr>
                    <th>Nama Anggota</th>
                    <td>: {{ $loan->member->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Petugas</th>
                    <td>: {{ $loan->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal Pinjam</th>
                    <td>: {{ $loan->tanggal_pinjam }}</td>
                </tr>
                <tr>
                    <th>Jatuh Tempo</th>
                    <td>: {{ $loan->tanggal_jatuh_tempo }}</td>
                </tr>
                <tr>
                    <th>Tanggal Kembali</th>
                    <td>: {{ $loan->tanggal_kembali ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>:
                        @if($loan->status == 'dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        @else
                            <span class="badge bg-success">Dikembalikan</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <strong>Daftar Buku yang Dipinjam</strong>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Status Pengembalian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($loan->details as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $detail->book->judul ?? '-' }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>
                                    @if($detail->status_pengembalian == 'dikembalikan')
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Dikembalikan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($detail->status_pengembalian != 'dikembalikan')
                                        <form action="{{ route('loans.return', [$loan->id, $detail->id]) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
