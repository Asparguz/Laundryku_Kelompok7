@extends('layouts.pelanggan')

@section('title', 'Ganti Password - LaundryKu')

@section('pelanggan-content')

{{-- ===================================== --}}
{{-- JUDUL HALAMAN                        --}}
{{-- ===================================== --}}

<div class="page-heading">

    <h1>Ganti Password</h1>

    <p class="muted">

        Perbarui password untuk
        menjaga keamanan akun.

    </p>

</div>


{{-- ===================================== --}}
{{-- FORM GANTI PASSWORD                  --}}
{{-- ===================================== --}}

<div class="card form-card">

    <h3>Keamanan Akun</h3>

    <form method="POST"
          action="{{ route(
              'pelanggan.profil.password.update'
          ) }}">

        @csrf
        @method('PATCH')


        {{-- PASSWORD LAMA --}}

        <div class="form-group">

            <label for="password_lama">

                Password Lama

            </label>

            <div class="password-field">

                <input type="password"
                       name="password_lama"
                       id="password_lama"
                       class="form-control"
                       autocomplete="current-password"
                       placeholder="Masukkan password lama"
                       maxlength="72"
                       required>

                <button type="button"
                        class="password-toggle"
                        data-target="password_lama">

                    Lihat

                </button>

            </div>

            @error('password_lama')

                <p class="error-text">

                    {{ $message }}

                </p>

            @enderror

        </div>


        {{-- PASSWORD BARU --}}

        <div class="form-group">

            <label for="password">

                Password Baru

            </label>

            <div class="password-field">

                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       autocomplete="new-password"
                       placeholder="Masukkan password baru"
                       minlength="8"
                       maxlength="72"
                       required>

                <button type="button"
                        class="password-toggle"
                        data-target="password">

                    Lihat

                </button>

            </div>

            <p class="muted mt-12">

                Password baru minimal 8 karakter.

            </p>

            @error('password')

                <p class="error-text">

                    {{ $message }}

                </p>

            @enderror

        </div>


        {{-- KONFIRMASI PASSWORD BARU --}}

        <div class="form-group">

            <label for="password_confirmation">

                Konfirmasi Password Baru

            </label>

            <div class="password-field">

                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       class="form-control"
                       autocomplete="new-password"
                       placeholder="Ulangi password baru"
                       minlength="8"
                       maxlength="72"
                       required>

                <button type="button"
                        class="password-toggle"
                        data-target="password_confirmation">

                    Lihat

                </button>

            </div>

            <p id="passwordInfo"
               class="muted mt-12"
               aria-live="polite"></p>

            @error('password_confirmation')

                <p class="error-text">

                    {{ $message }}

                </p>

            @enderror

        </div>


        {{-- TIPS KEAMANAN --}}

        <div class="notice-box mt-24">

            <strong>

                Tips Keamanan

            </strong>

            <p>

                Gunakan kombinasi huruf besar,
                huruf kecil, angka, dan simbol.

            </p>

            <p>

                Jangan menggunakan password
                yang mudah ditebak atau
                sama dengan password lama.

            </p>

            <p>

                Jangan memberikan password
                kepada orang lain.

            </p>

        </div>


        {{-- TOMBOL SIMPAN PASSWORD --}}

        <div class="action-group mt-24">

            <button type="submit"
                    id="simpanPassword"
                    class="btn btn-primary">

                Simpan Password Baru

            </button>

            <a href="{{ route(
                'pelanggan.profil.index'
            ) }}"
               class="btn btn-outline">

                Batal

            </a>

        </div>

    </form>

</div>


{{-- ===================================== --}}
{{-- JAVASCRIPT LIHAT PASSWORD            --}}
{{-- ===================================== --}}

<script>

    document.querySelectorAll(
        '.password-toggle'
    ).forEach(function (button) {

        button.addEventListener(
            'click',
            function () {

                const input =
                    document.getElementById(
                        this.dataset.target
                    );

                const terlihat =
                    input.type === 'text';

                input.type = terlihat
                    ? 'password'
                    : 'text';

                this.textContent = terlihat
                    ? 'Lihat'
                    : 'Sembunyikan';

            }
        );

    });


    // ======================================
    // VALIDASI KONFIRMASI PASSWORD
    // ======================================

    const passwordLama =
        document.getElementById(
            'password_lama'
        );

    const passwordBaru =
        document.getElementById(
            'password'
        );

    const konfirmasiPassword =
        document.getElementById(
            'password_confirmation'
        );

    const passwordInfo =
        document.getElementById(
            'passwordInfo'
        );

    const simpanPassword =
        document.getElementById(
            'simpanPassword'
        );


    function cekPassword() {

        const lama = passwordLama.value;

        const password = passwordBaru.value;

        const konfirmasi =
            konfirmasiPassword.value;


        // Memeriksa password baru

        if (password.length < 8) {

            passwordInfo.textContent =
                'Password baru minimal 8 karakter.';

            passwordInfo.style.color =
                '#b91c1c';

            simpanPassword.disabled = true;

            return;

        }


        // Password baru tidak boleh sama

        if (lama === password) {

            passwordInfo.textContent =
                'Password baru harus berbeda dari password lama.';

            passwordInfo.style.color =
                '#b91c1c';

            simpanPassword.disabled = true;

            return;

        }


        // Memeriksa konfirmasi password

        if (!konfirmasi) {

            passwordInfo.textContent = '';

            simpanPassword.disabled = true;

            return;

        }

        const sesuai =
            password === konfirmasi;

        passwordInfo.textContent = sesuai
            ? 'Konfirmasi password sesuai.'
            : 'Konfirmasi password belum sesuai.';

        passwordInfo.style.color = sesuai
            ? '#15803d'
            : '#b91c1c';

        simpanPassword.disabled =
            !sesuai || !lama;

    }


    // Menjalankan validasi ketika input berubah

    passwordLama.addEventListener(
        'input',
        cekPassword
    );

    passwordBaru.addEventListener(
        'input',
        cekPassword
    );

    konfirmasiPassword.addEventListener(
        'input',
        cekPassword
    );


    // Validasi awal halaman

    simpanPassword.disabled = true;

</script>

@endsection
