@extends('layouts.app')

@section('title', 'Registrasi - LaundryKu')

@section('content')

<div class="auth-wrapper">

    <div class="auth-banner">

        <h2>LaundryKu.</h2>

        <h1>
            Laundry lebih mudah,
            mulai hari ini.
        </h1>

        <p>
            Daftar sekarang untuk menikmati
            pemesanan online, antar jemput pakaian,
            dan tracking laundry.
        </p>

    </div>

    <div class="auth-form-wrapper">

        <div class="auth-form">

            <h2>Buat Akun</h2>

            <p class="muted">
                Lengkapi informasi akun kamu.
            </p>

            <form action="{{ route('register.process') }}"
                  method="POST">

                @csrf

                <div class="form-group">
                    <label>Nama Lengkap</label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control"
                           required>

                    @error('name')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control"
                           required>

                    @error('email')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>

                    <input type="tel"
                           name="no_hp"
                           value="{{ old('no_hp') }}"
                           class="form-control"
                           required>

                    @error('no_hp')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Alamat</label>

                    <textarea name="alamat"
                              rows="3"
                              class="form-control"
                              required>{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           required>

                    @error('password')
                        <div class="error-text">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           autocomplete="new-password"
                           required>
                </div>

                <div class="form-submit">

                    <button type="submit"
                            class="btn btn-primary btn-block">
                        Daftar
                    </button>

                </div>

            </form>

            <div class="form-footer">

                Sudah punya akun?

                <a href="{{ route('login') }}">
                    Masuk
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
