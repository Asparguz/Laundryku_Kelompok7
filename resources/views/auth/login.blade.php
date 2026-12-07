@extends('layouts.app')

@section('title', 'Login Pelanggan - LaundryKu')

@section('content')

<nav class="navbar">

    <div class="container navbar-content">

        <a href="{{ route('home') }}" class="logo">
            LaundryKu.
        </a>

        <div class="nav-links">

            <a href="{{ route('home') }}">
                Beranda
            </a>

            <a href="{{ route('register') }}"
               class="btn btn-primary">
                Daftar
            </a>

        </div>

    </div>

</nav>


<div class="auth-wrapper customer-login-wrapper">

    <div class="auth-card customer-login-card">

        <div class="login-brand">

            <div class="login-symbol">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="32"
                     height="32"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <circle cx="12" cy="8" r="4"/>

                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                </svg>

            </div>

            <h1>Login Pelanggan</h1>

            <p class="muted">

                Selamat datang kembali di LaundryKu.
                Masuk untuk mengelola pesanan kamu.

            </p>

        </div>


        {{-- NOTIFIKASI --}}

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger">

                {{ session('error') }}

            </div>

        @endif


        {{-- FORM LOGIN PELANGGAN --}}

        <form method="POST"
              action="{{ route('login.process') }}">

            @csrf

            <div class="form-group">

                <label for="email">
                    Alamat Email
                </label>

                <input type="email"
                       name="email"
                       id="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email kamu"
                       autocomplete="email"
                       required
                       autofocus>

                @error('email')

                    <p class="error-text">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="login-password-wrapper">

                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required>

                    <button type="button"
                            id="togglePassword"
                            class="login-password-toggle">

                        Lihat

                    </button>

                </div>

                @error('password')

                    <p class="error-text">

                        {{ $message }}

                    </p>

                @enderror

            </div>


            <div class="form-submit">

                <button type="submit"
                        class="btn btn-primary btn-block">

                    Masuk sebagai Pelanggan

                </button>

            </div>

        </form>


        {{-- LINK REGISTRASI --}}

        <div class="login-register-link">

            <p>

                Belum mempunyai akun?

                <a href="{{ route('register') }}">

                    Daftar Sekarang

                </a>

            </p>

        </div>


        {{-- LINK KHUSUS ADMIN --}}

        <div class="login-admin-link">

            <p class="muted">

                Bagian operasional LaundryKu?

            </p>

            <a href="{{ route('admin.login') }}"
               class="admin-portal-link">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="16"
                     height="16"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11"/>

                    <path d="m9 12 2 2 4-4"/>

                </svg>

                Login Administrator

            </a>

        </div>

    </div>

</div>


<footer class="footer">

    <div class="container">

        <p class="muted">

            &copy; {{ date('Y') }} LaundryKu.
            Solusi laundry praktis dan terpercaya.

        </p>

    </div>

</footer>


<script>

    document.addEventListener('DOMContentLoaded', function () {

        const password = document.getElementById('password');

        const toggle = document.getElementById('togglePassword');

        toggle.addEventListener('click', function () {

            const terlihat = password.type === 'text';

            password.type = terlihat
                ? 'password'
                : 'text';

            toggle.textContent = terlihat
                ? 'Lihat'
                : 'Sembunyikan';

        });

    });

</script>

@endsection
