@extends('layouts.admin')

@section('title', 'Form Layanan - LaundryKu')

@section('admin-content')

<div class="page-heading">

    <h1>
        {{ $layanan->exists
            ? 'Edit Layanan'
            : 'Tambah Layanan' }}
    </h1>

    <p class="muted">
        Lengkapi informasi layanan laundry.
    </p>

</div>

<div class="card form-card">

    <form method="POST"
          action="{{ $layanan->exists
              ? route('admin.layanan.update', $layanan->id)
              : route('admin.layanan.store') }}">

        @csrf

        @if($layanan->exists)
            @method('PUT')
        @endif

        <div class="form-group">

            <label>Kategori Layanan</label>

            <select name="kategori_layanan_id"
                    class="form-control"
                    required>

                <option value="">
                    -- Pilih Kategori --
                </option>

                @foreach($kategori as $item)

                    <option value="{{ $item->id }}"
                        @selected(old('kategori_layanan_id', $layanan->kategori_layanan_id) == $item->id)>

                        {{ $item->nama_kategori }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="form-group">

            <label>Nama Layanan</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ old('nama', $layanan->nama) }}"
                   placeholder="Contoh: Cuci + Setrika"
                   required>

        </div>

        <div class="form-group">

            <label>Deskripsi</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="3">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>

        </div>

        <div class="form-grid">

            <div class="form-group">

                <label>Tarif (Rp)</label>

                <input type="number"
                       name="tarif"
                       class="form-control"
                       min="1"
                       step="0.01"
                       value="{{ old('tarif', $layanan->tarif) }}"
                       required>

            </div>

            <div class="form-group">

                <label>Satuan</label>

                <select name="satuan"
                        class="form-control"
                        required>

                    <option value="kg"
                        @selected(old('satuan', $layanan->satuan ?? 'kg') == 'kg')>
                        Kilogram (kg)
                    </option>

                    <option value="pcs"
                        @selected(old('satuan', $layanan->satuan) == 'pcs')>
                        Satuan (pcs)
                    </option>

                </select>

            </div>

        </div>

        <div class="form-group">

            <label>Estimasi Pengerjaan (Jam)</label>

            <input type="number"
                   name="estimasi_jam"
                   min="1"
                   max="720"
                   value="{{ old('estimasi_jam', $layanan->estimasi_jam) }}"
                   class="form-control"
                   required>

        </div>

        <div class="form-group">

            <label>Status Layanan</label>

            <select name="aktif"
                    class="form-control">

                <option value="1"
                    @selected(old('aktif', $layanan->aktif ?? true) == 1)>
                    Aktif
                </option>

                <option value="0"
                    @selected(old('aktif', $layanan->aktif ?? true) == 0)>
                    Nonaktif
                </option>

            </select>

        </div>

        <div class="form-submit action-group">

            <button class="btn btn-primary">
                Simpan Layanan
            </button>

            <a href="{{ route('admin.layanan.index') }}"
               class="btn btn-outline">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
