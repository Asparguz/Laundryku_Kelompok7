@extends('layouts.admin')

@section('title', 'Form Kategori - LaundryKu')

@section('admin-content')

<div class="page-heading">

    <h1>
        {{ $kategori->exists
            ? 'Edit Kategori'
            : 'Tambah Kategori' }}
    </h1>

    <p class="muted">
        Lengkapi informasi kategori layanan.
    </p>

</div>

<div class="card form-card">

    <form method="POST"
          action="{{ $kategori->exists
              ? route('admin.kategori.update', $kategori->id)
              : route('admin.kategori.store') }}">

        @csrf

        @if($kategori->exists)
            @method('PUT')
        @endif

        <div class="form-group">

            <label>Nama Kategori</label>

            <input type="text"
                   name="nama_kategori"
                   class="form-control"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   placeholder="Contoh: Kiloan"
                   required>

        </div>

        <div class="form-group">

            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="4">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

        </div>

        <div class="form-group">

            <label>Status Kategori</label>

            <select name="aktif"
                    class="form-control">

                <option value="1"
                    @selected(old('aktif', $kategori->aktif ?? true) == 1)>
                    Aktif
                </option>

                <option value="0"
                    @selected(old('aktif', $kategori->aktif ?? true) == 0)>
                    Nonaktif
                </option>

            </select>

        </div>

        <div class="form-submit action-group">

            <button class="btn btn-primary">
                Simpan Kategori
            </button>

            <a href="{{ route('admin.kategori.index') }}"
               class="btn btn-outline">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
