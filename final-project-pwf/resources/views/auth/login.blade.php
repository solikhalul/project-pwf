@extends('layouts.app')

@section('title', 'Login - Perpustakaan')

@section('content')

<div class="container d-flex justify-content-center align-items-center py-5"
     style="min-height: 90vh;">

    <div class="card auth-card p-4 p-md-5">

        <div class="text-center mb-4">

            <div class="mb-3">
                <span style="font-size: 48px;">📚</span>
            </div>

            <h3 class="fw-bold" style="color: #102b50;">
                Login Perpustakaan
            </h3>

            <p class="text-secondary">
                Masuk untuk melanjutkan.
            </p>

        </div>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">

                <label for="email" class="form-label fw-semibold">
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="Masukkan email"
                >

                @error('email')
                    <span class="invalid-feedback">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="mb-3">

                <label for="password" class="form-label fw-semibold">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                >

                @error('password')
                    <span class="invalid-feedback">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="mb-4">

                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember"
                        {{ old('remember') ? 'checked' : '' }}
                    >

                    <label class="form-check-label" for="remember">
                        Ingat saya
                    </label>
                </div>

            </div>

            <button type="submit"
                    class="btn btn-primary w-100 py-2 fw-semibold">
                Login
            </button>

        </form>

        <div class="text-center mt-4">

            <span class="text-secondary">
                Belum punya akun?
            </span>

            <a href="{{ route('register') }}"
               class="fw-semibold text-decoration-none"
               style="color: #153d6b;">
                Daftar sekarang
            </a>

        </div>

    </div>

</div>

@endsection