@extends('layouts.app')

@section('title', 'Register - Perpustakaan')

@section('content')
<div class="container d-flex justify-content-center align-items-center py-5"
     style="min-height: 90vh;">

    <div class="card auth-card p-4 p-md-5">

        <div class="text-center mb-4">
            <div class="mb-3">
                <span style="font-size: 48px;">📚</span>
            </div>

            <h3 class="fw-bold" style="color: #102b50;">
                Daftar Akun
            </h3>

            <p class="text-secondary">
                Buat akun untuk mengakses perpustakaan.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    autofocus
                    placeholder="Masukkan nama lengkap"
                >

                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input
                    id="email"
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    placeholder="Masukkan email"
                >

                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input
                    id="password"
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                >

                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password-confirm" class="form-label fw-semibold">
                    Konfirmasi Password
                </label>

                <input
                    id="password-confirm"
                    type="password"
                    class="form-control"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                >
            </div>

            <button type="submit"
                    class="btn btn-primary w-100 py-2 fw-semibold">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <span class="text-secondary">Sudah punya akun?</span>
            <a href="{{ route('login') }}"
               class="fw-semibold text-decoration-none"
               style="color: #153d6b;">
                Login di sini
            </a>
        </div>

    </div>
</div>
@endsection