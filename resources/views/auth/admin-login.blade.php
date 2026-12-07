@extends('layouts.app')

@section('title', 'Login Administrator - LaundryKu')

@section('content')

<div class="admin-login-page">

    <nav class="admin-login-navbar">

        <div class="container navbar-content">

            <a href="{{ route('home') }}"
               class="admin-login-logo">

                LaundryKu.

            </a>

            <a href="{{ route('home') }}"
               class="admin-back-link">

                Kembali ke Beranda

            </a>

        </div>

    </nav>


    <div class="admin-login-wrapper">

        <div class="admin-login-card">

            {{-- HEADER LOGIN ADMIN --}}

            <div class="admin-login-header">

                <div class="admin-login-symbol">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="36"
                         height="36"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11"/>

                        <path d="m9 12 2 2 4-4"/>

                    </svg>

                </div>

                <span class="admin-login-label">
                    ADMINISTRATION PANEL
                </span>

                <h1>Login Administrator</h1>

                <p>

                    Masuk untuk mengelola operasional
                    dan transaksi LaundryKu.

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


            {{-- FORM LOGIN ADMIN --}}

            <form method="POST"
                  action="{{ route('admin.login.process') }}">

                @csrf

                <div class="form-group">

                    <label for="email">

                        Email Administrator

                    </label>

                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email administrator"
                           autocomplete="username"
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
                                class="login-password-toggle"
                                aria-controls="password"
                                aria-pressed="false">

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
                            class="btn btn-primary btn-block admin-login-button">

                        Masuk sebagai Administrator

                    </button>

                </div>

            </form>


            {{-- INFORMASI KEAMANAN --}}

            <div class="admin-security-notice">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="20"
                     height="20"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="3" y="11"
                          width="18" height="11"
                          rx="2"/>

                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>

                </svg>

                <div>

                    <strong>Akses Terbatas</strong>

                    <p>

                        Halaman ini hanya diperuntukkan
                        bagi Administrator LaundryKu.

                    </p>

                </div>

            </div>


            {{-- KEMBALI KE LOGIN PELANGGAN --}}

            <div class="admin-customer-link">

                <p>Bukan Administrator?</p>

                <a href="{{ route('login') }}">

                    Kembali ke Login Pelanggan

                </a>

            </div>

        </div>

    </div>


    {{-- FOOTER --}}

    <footer class="admin-login-footer">

        <p>

            &copy; {{ date('Y') }} LaundryKu.

        </p>

        <p>

            Laundry Management System

        </p>

    </footer>

</div>


{{-- JAVASCRIPT LIHAT PASSWORD --}}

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

            toggle.setAttribute(
                'aria-pressed',
                String(!terlihat)
            );

        });

    });

</script>

@endsection
