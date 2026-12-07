@extends('layouts.admin')

@section('title', 'Penimbangan Laundry - LaundryKu')

@section('admin-content')

@php
    $biayaJemput = $pesanan->antarJemput
        ->where('jenis', 'jemput')
        ->where('status', '!=', 'dibatalkan')
        ->sum('biaya');

    $biayaAntar = $pesanan->antarJemput
        ->where('jenis', 'antar')
        ->where('status', '!=', 'dibatalkan')
        ->sum('biaya');
@endphp

<div class="page-heading">

    <h1>Penimbangan Laundry</h1>

    <p class="muted">
        Masukkan berat atau jumlah aktual pakaian.
    </p>

</div>

<div class="card">

    <h3>Informasi Pesanan</h3>

    <div class="detail-grid mt-24">

        <div>

            <p class="muted">Kode Pesanan</p>

            <strong>{{ $pesanan->kode_pesanan }}</strong>

        </div>

        <div>

            <p class="muted">Nama Pelanggan</p>

            <strong>
                {{ $pesanan->pelanggan->user->name }}
            </strong>

        </div>

        <div>

            <p class="muted">Metode Penerimaan</p>

            <strong>
                {{ ucwords(str_replace(
                    '_',
                    ' ',
                    $pesanan->metode_penerimaan
                )) }}
            </strong>

        </div>

        <div>

            <p class="muted">Tanggal Pemesanan</p>

            <strong>
                {{ $pesanan->tanggal_pesanan->format('d/m/Y H:i') }}
            </strong>

        </div>

    </div>

</div>

@if($pesanan->tagihan?->status === 'ditolak')

    <div class="alert alert-danger">

        <strong>Tagihan sebelumnya ditolak pelanggan.</strong>

        <p>
            Alasan: {{ $pesanan->tagihan->catatan }}
        </p>

        <p>
            Silakan periksa kembali hasil penimbangan.
        </p>

    </div>

@endif

<form method="POST"
      action="{{ route('admin.tagihan.store', $pesanan->id) }}">

    @csrf

    <div class="card mt-24">

        <h3>Input Berat dan Jumlah Aktual</h3>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>Layanan</th>
                        <th>Tarif</th>
                        <th>Satuan</th>
                        <th>Jumlah Aktual</th>
                        <th>Subtotal</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($pesanan->detailPesanan as $item)

                        <tr>

                            <td>{{ $item->nama_layanan }}</td>

                            <td>

                                Rp{{ number_format(
                                    $item->tarif,
                                    2, ',', '.'
                                ) }}

                            </td>

                            <td>{{ $item->satuan }}</td>

                            <td>

                                <input type="number"
                                       class="form-control input-jumlah"
                                       name="jumlah[{{ $item->id }}]"
                                       data-tarif="{{ $item->tarif }}"
                                       data-id="{{ $item->id }}"
                                       min="{{ $item->satuan === 'pcs' ? '1' : '0.01' }}"
                                       max="1000"
                                       step="{{ $item->satuan === 'pcs' ? '1' : '0.01' }}"
                                       value="{{ old(
                                           'jumlah.'.$item->id,
                                           $item->jumlah
                                       ) }}"
                                       placeholder="0"
                                       required>

                                @error('jumlah.'.$item->id)

                                    <p class="error-text">
                                        {{ $message }}
                                    </p>

                                @enderror

                            </td>

                            <td>

                                <strong id="subtotal-{{ $item->id }}">
                                    Rp0
                                </strong>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="form-group">

            <label>Catatan Penimbangan</label>

            <textarea name="catatan"
                      class="form-control"
                      rows="3"
                      placeholder="Catatan tambahan apabila diperlukan.">{{ old('catatan') }}</textarea>

        </div>

    </div>

    <div class="card mt-24 invoice-card">

        <h3>Ringkasan Tagihan</h3>

        <div class="summary-row mt-24">

            <span>Subtotal Layanan</span>

            <strong id="subtotalLayanan">Rp0</strong>

        </div>

        <div class="summary-row">

            <span>Biaya Penjemputan</span>

            <strong id="biayaJemput"
                    data-biaya="{{ $biayaJemput }}">

                Rp{{ number_format(
                    $biayaJemput, 2, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="summary-row">

            <span>Biaya Pengantaran</span>

            <strong id="biayaAntar"
                    data-biaya="{{ $biayaAntar }}">

                Rp{{ number_format(
                    $biayaAntar, 2, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="summary-row summary-total">

            <strong>Total Tagihan</strong>

            <strong id="totalTagihan">Rp0</strong>

        </div>

        <p class="muted mt-24">

            Tagihan akan dikirim ke akun pelanggan
            untuk mendapatkan persetujuan.

        </p>

        <div class="action-group mt-24">

            <button type="submit"
                    class="btn btn-primary"
                    onclick="return confirm('Terbitkan tagihan ini?')">

                Terbitkan Tagihan

            </button>

            <a href="{{ route('admin.tagihan.index') }}"
               class="btn btn-outline">

                Batal

            </a>

        </div>

    </div>

</form>

<script>

    const formatRupiah = (nilai) => {

        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 2
        }).format(nilai);

    };

    function hitungTagihan() {

        let subtotalLayanan = 0;

        document.querySelectorAll('.input-jumlah')
            .forEach(function (input) {

                const jumlah = Math.max(
                    0,
                    Number(input.value) || 0
                );

                const tarif = Number(input.dataset.tarif) || 0;

                const id = input.dataset.id;

                const subtotal = Math.round(
                    jumlah * tarif * 100
                ) / 100;

                subtotalLayanan += subtotal;

                document.getElementById(
                    'subtotal-' + id
                ).textContent = formatRupiah(subtotal);

            });

        const biayaJemput = Number(
            document.getElementById('biayaJemput')
                .dataset.biaya
        ) || 0;

        const biayaAntar = Number(
            document.getElementById('biayaAntar')
                .dataset.biaya
        ) || 0;

        const totalTagihan =
            subtotalLayanan + biayaJemput + biayaAntar;

        document.getElementById(
            'subtotalLayanan'
        ).textContent = formatRupiah(subtotalLayanan);

        document.getElementById(
            'totalTagihan'
        ).textContent = formatRupiah(totalTagihan);

    }

    document.querySelectorAll('.input-jumlah')
        .forEach(function (input) {

            input.addEventListener(
                'input',
                hitungTagihan
            );

        });

    hitungTagihan();

</script>

@endsection
