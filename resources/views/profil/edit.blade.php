@extends('layouts.pelanggan')

@section('title', 'Edit Profil - LaundryKu')

@section('pelanggan-content')

{{-- ===================================== --}}
{{-- JUDUL HALAMAN                        --}}
{{-- ===================================== --}}

<div class="page-heading">

    <h1>Edit Profil</h1>

    <p class="muted">

        Perbarui informasi pribadi
        dan kontak kamu.

    </p>

</div>


{{-- ===================================== --}}
{{-- FORM EDIT PROFIL                     --}}
{{-- ===================================== --}}

<div class="card form-card">

    <h3>Informasi Akun</h3>

    <form method="POST"
          action="{{ route(
              'pelanggan.profil.update'
          ) }}">

        @csrf
        @method('PATCH')


        {{-- NAMA LENGKAP --}}

        <div class="form-group">

            <label for="name">

                Nama Lengkap

            </label>

            <input type="text"
                   name="name"
                   id="name"
                   class="form-control"
                   value="{{ old(
                       'name',
                       $user->name
                   ) }}"
                   maxlength="100"
                   placeholder="Masukkan nama lengkap"
                   required>

            @error('name')

                <p class="error-text">

                    {{ $message }}

                </p>

            @enderror

        </div>


        {{-- EMAIL --}}

        <div class="form-group">

            <label for="email">

                Alamat Email

            </label>

            <input type="email"
                   name="email"
                   id="email"
                   class="form-control"
                   value="{{ old(
                       'email',
                       $user->email
                   ) }}"
                   maxlength="255"
                   placeholder="Masukkan alamat email"
                   required>

            @error('email')

                <p class="error-text">

                    {{ $message }}

                </p>

            @enderror

        </div>


        {{-- NOMOR HP --}}

        <div class="form-group">

            <label for="no_hp">

                Nomor HP

            </label>

            <input type="tel"
                   name="no_hp"
                   id="no_hp"
                   class="form-control"
                   value="{{ old(
                       'no_hp',
                       $pelanggan->no_hp
                   ) }}"
                   maxlength="20"
                   placeholder="081234567890"
                   required>

            @error('no_hp')

                <p class="error-text">

                    {{ $message }}

                </p>

            @enderror

        </div>


        {{-- ALAMAT --}}

        <div class="form-group">

            <label for="alamat">

                Alamat Lengkap

            </label>

            <textarea name="alamat"
                      id="alamat"
                      class="form-control"
                      rows="5"
                      maxlength="1000"
                      placeholder="Masukkan alamat lengkap"
                      required>{{ old(
                          'alamat',
                          $pelanggan->alamat
                      ) }}</textarea>

            @error('alamat')

                <p class="error-text">

                    {{ $message }}

                </p>

            @enderror

        </div>


        {{-- INFORMASI PERUBAHAN PROFIL --}}

        <div class="notice-box mt-24">

            <strong>

                Perhatian

            </strong>

            <p>

                Apabila alamat email diubah,
                gunakan email yang baru
                saat login berikutnya.

            </p>

            <p>

                Perubahan alamat profil tidak
                mengubah alamat transaksi
                antar jemput yang sudah dibuat.

            </p>

        </div>


        {{-- TOMBOL SIMPAN DAN BATAL --}}

        <div class="action-group mt-24">

            <button type="submit"
                    class="btn btn-primary">

                Simpan Perubahan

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

@endsection
