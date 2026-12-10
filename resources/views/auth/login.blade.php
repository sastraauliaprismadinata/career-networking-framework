@extends('layouts.guest')

@section('title', 'Login')

@section('hero_title', 'Langkah berikutnya untuk kariermu dimulai di sini.')

@section('hero_description', 'Masuk untuk mengelola portofolio, menemukan kesempatan magang, atau menjangkau talenta
    TI.')

@section('content')

    <div class="auth-card">

        {{-- HEADER LOGIN --}}
        <div class="auth-heading">

            <span class="auth-subtitle">
                SELAMAT DATANG KEMBALI
            </span>

            <h2>Masuk ke akunmu</h2>

            <p>
                Silakan masuk menggunakan email dan password.
            </p>

        </div>

        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div class="auth-alert auth-alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if ($errors->any())
            <div class="auth-alert auth-alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- FORM LOGIN --}}
        <form method="POST" action="{{ route('login.submit') }}" class="auth-form">

            @csrf

            {{-- EMAIL --}}
            <div class="auth-form-group">

                <label for="email">
                    Email
                </label>

                <input type="email" id="email" name="email" class="auth-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="email" required autofocus>

            </div>

            {{-- PASSWORD --}}
            <div class="auth-form-group">

                <label for="password">
                    Password
                </label>

                <div class="auth-password-container">

                    <input type="password" id="password" name="password"
                        class="auth-input @error('password') is-invalid @enderror" placeholder="Masukkan password"
                        autocomplete="current-password" required>

                    <button type="button" class="auth-password-button" data-toggle-password="password"
                        aria-label="Tampilkan password" aria-pressed="false">
                        Tampilkan
                    </button>

                </div>

            </div>

            {{-- TOMBOL LOGIN --}}
            <button type="submit" class="auth-button">
                Masuk
            </button>

        </form>

        {{-- LINK REGISTER --}}
        <div class="auth-bottom-link">

            Belum punya akun?

            <a href="{{ route('register') }}">
                Daftar sekarang
            </a>

        </div>

    </div>

@endsection
