@extends('layouts.admin')

@section('title', 'Form Pelanggan - LaundryKu')

@section('admin-content')

<div class="page-heading">
    <h1>
        {{ $pelanggan->exists
            ? 'Edit Pelanggan'
            : 'Tambah Pelanggan' }}
    </h1>

    <p class="muted">
        Lengkapi informasi pelanggan.
    </p>
</div>

<div class="card form-card">

    <form method="POST"
          action="{{ $pelanggan->exists
              ? route('admin.pelanggan.update', $pelanggan->id)
              : route('admin.pelanggan.store') }}">

        @csrf

        @if($pelanggan->exists)
            @method('PUT')
        @endif

        <div class="form-group">

            <label>Nama Lengkap</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $pelanggan->user?->name) }}"
                   required>

        </div>

        <div class="form-group">

            <label>Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $pelanggan->user?->email) }}"
                   required>

        </div>

        <div class="form-group">

            <label>Nomor HP</label>

            <input type="tel"
                   name="no_hp"
                   class="form-control"
                   value="{{ old('no_hp', $pelanggan->no_hp) }}"
                   required>

        </div>

        <div class="form-group">

            <label>Alamat</label>

            <textarea name="alamat"
                      class="form-control"
                      rows="4"
                      required>{{ old('alamat', $pelanggan->alamat) }}</textarea>

        </div>

        <div class="form-group">

            <label>Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   autocomplete="new-password"
                   @if(!$pelanggan->exists) required @endif>

            @if($pelanggan->exists)
                <p class="muted">
                    Kosongkan jika tidak ingin mengganti password.
                </p>
            @endif

        </div>

        <div class="form-group">

            <label>Konfirmasi Password</label>

            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   autocomplete="new-password"
                   @if(!$pelanggan->exists) required @endif>

        </div>

        @if($pelanggan->exists)

            <div class="form-group">

                <label>Status Akun</label>

                <select name="aktif"
                        class="form-control">

                    <option value="1"
                        @selected(old('aktif', $pelanggan->user->aktif) == 1)>
                        Aktif
                    </option>

                    <option value="0"
                        @selected(old('aktif', $pelanggan->user->aktif) == 0)>
                        Nonaktif
                    </option>

                </select>

            </div>

        @endif

        <div class="form-submit action-group">

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('admin.pelanggan.index') }}"
               class="btn btn-outline">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
