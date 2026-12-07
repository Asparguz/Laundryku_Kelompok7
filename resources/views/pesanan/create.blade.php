@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Pesan Laundry - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $prefix = auth()->user()->isAdmin()
        ? 'admin'
        : 'pelanggan';

    $profil = auth()->user()->pelanggan;
@endphp

<div class="page-heading">
    <h1>Buat Pesanan Laundry</h1>
    <p class="muted">
        Pilih layanan dan metode antar jemput.
    </p>
</div>

<form method="POST"
      action="{{ route($prefix.'.pesanan.store') }}">

    @csrf

    @if(auth()->user()->isAdmin())

        <div class="card">
            <h3>Data Pelanggan</h3>

            <div class="form-group">
                <label>Pilih Pelanggan</label>

                <select name="pelanggan_id"
                        class="form-control"
                        required>

                    <option value="">
                        -- Pilih Pelanggan --
                    </option>

                    @foreach($pelanggan as $item)

                        <option value="{{ $item->id }}"
                            @selected(old('pelanggan_id') == $item->id)>

                            {{ $item->user->name }}
                            ({{ $item->no_hp }})

                        </option>

                    @endforeach

                </select>
            </div>
        </div>

    @endif

    <div class="card mt-24">

        <h3>1. Pilih Layanan</h3>

        <p class="muted">
            Kamu dapat memilih lebih dari satu layanan.
        </p>

        <div class="service-grid mt-24">

            @forelse($layanan as $item)

                <label class="service-option">

                    <input type="checkbox"
                           name="layanan_id[]"
                           value="{{ $item->id }}"
                           @checked(in_array(
                               $item->id,
                               (array) old('layanan_id', [
                                   request('layanan_id')
                               ])
                           ))>

                    <div>

                        <span class="service-category">
                            {{ $item->kategori->nama_kategori }}
                        </span>

                        <h3>{{ $item->nama }}</h3>

                        <div class="price">
                            Rp{{ number_format(
                                $item->tarif, 2, ',', '.'
                            ) }}
                            <small>/{{ $item->satuan }}</small>
                        </div>

                        <p class="muted">
                            Estimasi {{ $item->estimasi_jam }} jam
                        </p>

                    </div>

                </label>

            @empty
                <p>Belum ada layanan yang tersedia.</p>
            @endforelse

        </div>

    </div>

    <div class="card mt-24">

        <h3>2. Metode Penerimaan</h3>

        <div class="option-group mt-24">

            <label class="option-card">
                <input type="radio"
                       name="metode_penerimaan"
                       value="datang_langsung"
                       @checked(old(
                           'metode_penerimaan',
                           'datang_langsung'
                       ) === 'datang_langsung')>

                <span>
                    <strong>Datang Langsung</strong>
                    <p class="muted">
                        Bawa pakaian ke outlet laundry.
                    </p>
                </span>
            </label>

            <label class="option-card">

                <input type="radio"
                       name="metode_penerimaan"
                       value="jemput"
                       @checked(old('metode_penerimaan') === 'jemput')>

                <span>
                    <strong>Jemput Pakaian</strong>
                    <p class="muted">
                        Biaya penjemputan Rp5.000.
                    </p>
                </span>

            </label>

        </div>

    </div>

    <div class="card mt-24">

        <h3>3. Metode Pengembalian</h3>

        <div class="option-group mt-24">

            <label class="option-card">

                <input type="radio"
                       name="metode_pengembalian"
                       value="ambil_sendiri"
                       @checked(old(
                           'metode_pengembalian',
                           'ambil_sendiri'
                       ) === 'ambil_sendiri')>

                <span>
                    <strong>Ambil Sendiri</strong>
                    <p class="muted">
                        Ambil pakaian yang sudah selesai.
                    </p>
                </span>

            </label>

            <label class="option-card">

                <input type="radio"
                       name="metode_pengembalian"
                       value="antar"
                       @checked(old('metode_pengembalian') === 'antar')>

                <span>
                    <strong>Antar ke Rumah</strong>
                    <p class="muted">
                        Biaya pengantaran Rp5.000.
                    </p>
                </span>

            </label>

        </div>

    </div>

    <div class="card mt-24" id="formAlamat" hidden>

        <h3>4. Informasi Antar Jemput</h3>

        <div class="form-group">

            <label>Alamat Lengkap</label>

            <textarea name="alamat"
                      id="alamat"
                      rows="4"
                      class="form-control">{{ old(
                          'alamat',
                          $profil?->alamat
                      ) }}</textarea>

        </div>

        <div class="form-group">

            <label>Nomor HP</label>

            <input type="tel"
                   name="no_hp"
                   id="no_hp"
                   class="form-control"
                   value="{{ old('no_hp', $profil?->no_hp) }}">

        </div>

        <div class="form-group" id="formJemput" hidden>

            <label>Jadwal Penjemputan</label>

            <input type="datetime-local"
                   name="jadwal_jemput"
                   id="jadwal_jemput"
                   value="{{ old('jadwal_jemput') }}"
                   class="form-control">

        </div>

        <div class="form-group" id="formAntar" hidden>

            <label>Usulan Jadwal Pengantaran</label>

            <input type="datetime-local"
                   name="jadwal_antar"
                   id="jadwal_antar"
                   value="{{ old('jadwal_antar') }}"
                   class="form-control">

            <p class="muted">
                Jadwal dapat disesuaikan dengan waktu
                penyelesaian laundry.
            </p>

        </div>

    </div>

    <div class="card mt-24">

        <h3>Catatan Tambahan</h3>

        <div class="form-group">

            <textarea name="catatan"
                      class="form-control"
                      rows="3"
                      placeholder="Contoh: pisahkan pakaian putih.">{{ old('catatan') }}</textarea>

        </div>

    </div>

    <div class="card mt-24">

        <h3>Ringkasan Pemesanan</h3>

        <p class="muted">
            Total biaya laundry akan ditentukan setelah
            admin melakukan penimbangan pakaian.
        </p>

        <div class="summary-row mt-24">
            <span>Biaya penjemputan</span>
            <strong id="biayaJemput">Rp0</strong>
        </div>

        <div class="summary-row">
            <span>Biaya pengantaran</span>
            <strong id="biayaAntar">Rp0</strong>
        </div>

        <div class="summary-row summary-total">
            <span>Total biaya antar jemput</span>
            <strong id="totalBiaya">Rp0</strong>
        </div>

        <div class="action-group mt-24">

            <button type="submit" class="btn btn-primary">
                Buat Pesanan
            </button>

            <a href="{{ route($prefix.'.pesanan.index') }}"
               class="btn btn-outline">
                Batal
            </a>

        </div>

    </div>

</form>

<script>
    function updateForm() {

        const jemput = document.querySelector(
            'input[name="metode_penerimaan"]:checked'
        ).value === 'jemput';

        const antar = document.querySelector(
            'input[name="metode_pengembalian"]:checked'
        ).value === 'antar';

        document.getElementById('formAlamat').hidden =
            !(jemput || antar);

        document.getElementById('formJemput').hidden =
            !jemput;

        document.getElementById('formAntar').hidden =
            !antar;

        document.getElementById('alamat').required =
            jemput || antar;

        document.getElementById('no_hp').required =
            jemput || antar;

        document.getElementById('jadwal_jemput').required =
            jemput;

        document.getElementById('jadwal_jemput').disabled =
            !jemput;

        document.getElementById('jadwal_antar').required =
            antar;

        document.getElementById('jadwal_antar').disabled =
            !antar;

        document.getElementById('biayaJemput').textContent =
            jemput ? 'Rp5.000' : 'Rp0';

        document.getElementById('biayaAntar').textContent =
            antar ? 'Rp5.000' : 'Rp0';

        const total = (jemput ? 5000 : 0)
                    + (antar ? 5000 : 0);

        document.getElementById('totalBiaya').textContent =
            'Rp' + total.toLocaleString('id-ID');
    }

    document.querySelectorAll(
        'input[type="radio"]'
    ).forEach(function (item) {
        item.addEventListener('change', updateForm);
    });

    updateForm();
</script>

@endsection
