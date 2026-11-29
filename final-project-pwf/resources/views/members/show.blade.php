@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between">
            <h4 class="mb-0">Detail Anggota</h4>
            <a href="{{ route('members.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>

        <div class="card-body">
            <table class="table">
                <tr>
                    <th width="200">Kode Anggota</th>
                    <td>{{ $member->kode_anggota }}</td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td>{{ $member->nama }}</td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>{{ $member->jenis_kelamin }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $member->alamat }}</td>
                </tr>
                <tr>
                    <th>Nomor Telepon</th>
                    <td>{{ $member->no_telepon }}</td>
                </tr>
                <tr>
                    <th>Tanggal Daftar</th>
                    <td>{{ $member->tanggal_daftar }}</td>
                </tr>
            </table>

            <a href="{{ route('members.edit', $member->id) }}" class="btn btn-warning">
                Edit Anggota
            </a>
        </div>
    </div>
</div>
@endsection
