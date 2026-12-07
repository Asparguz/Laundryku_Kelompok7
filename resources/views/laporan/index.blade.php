@extends('layouts.admin')

@section('title', 'Laporan Transaksi - LaundryKu')

@section('admin-content')

{{-- ===================================== --}}
{{-- JUDUL HALAMAN                        --}}
{{-- ===================================== --}}

<div class="page-heading">

    <h1>Laporan Transaksi</h1>

    <p class="muted">

        Pantau transaksi, pendapatan,
        dan performa layanan LaundryKu.

    </p>

</div>


{{-- ===================================== --}}
{{-- FILTER LAPORAN                       --}}
{{-- ===================================== --}}

<div class="card no-print">

    <h3>Filter Laporan</h3>

    <form method="GET"
          action="{{ route('admin.laporan.index') }}">

        <div class="report-filter-grid">

            {{-- TANGGAL AWAL --}}

            <div class="form-group">

                <label for="tanggal_awal">

                    Tanggal Awal

                </label>

                <input type="date"
                       name="tanggal_awal"
                       id="tanggal_awal"
                       class="form-control"
                       value="{{ $tanggalAwal }}"
                       required>

                @error('tanggal_awal')

                    <p class="error-text">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- TANGGAL AKHIR --}}

            <div class="form-group">

                <label for="tanggal_akhir">

                    Tanggal Akhir

                </label>

                <input type="date"
                       name="tanggal_akhir"
                       id="tanggal_akhir"
                       class="form-control"
                       value="{{ $tanggalAkhir }}"
                       required>

                @error('tanggal_akhir')

                    <p class="error-text">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- STATUS PESANAN --}}

            <div class="form-group">

                <label for="status">

                    Status Pesanan

                </label>

                <select name="status"
                        id="status"
                        class="form-control">

                    <option value="">

                        Semua Status

                    </option>

                    @foreach([
                        'menunggu_konfirmasi',
                        'menunggu_penjemputan',
                        'sudah_dijemput',
                        'menunggu_penimbangan',
                        'menunggu_persetujuan',
                        'dalam_antrean',
                        'diproses',
                        'siap_diserahkan',
                        'selesai',
                        'dibatalkan'
                    ] as $item)

                        <option value="{{ $item }}"
                            @selected($status === $item)>

                            {{ ucwords(str_replace(
                                '_',
                                ' ',
                                $item
                            )) }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- METODE PEMBAYARAN --}}

            <div class="form-group">

                <label for="metode">

                    Metode Pembayaran

                </label>

                <select name="metode"
                        id="metode"
                        class="form-control">

                    <option value="">

                        Semua Metode

                    </option>

                    @foreach([
                        'tunai',
                        'transfer',
                        'qris'
                    ] as $item)

                        <option value="{{ $item }}"
                            @selected($metode === $item)>

                            {{ strtoupper($item) }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>


        {{-- TOMBOL FILTER DAN CETAK --}}

        <div class="action-group mt-24">

            <button type="submit"
                    class="btn btn-primary">

                Tampilkan Laporan

            </button>

            <a href="{{ route('admin.laporan.index') }}"
               class="btn btn-outline">

                Reset Filter

            </a>

            <a href="{{ route('admin.laporan.cetak', [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'status' => $status,
                'metode' => $metode
            ]) }}"
               target="_blank"
               rel="noopener"
               class="btn btn-success">

                Cetak Laporan / PDF

            </a>

        </div>

    </form>

</div>


{{-- ===================================== --}}
{{-- INFORMASI PERIODE                    --}}
{{-- ===================================== --}}

<div class="notice-box mt-24">

    <strong>

        Periode Laporan

    </strong>

    <p>

        {{ \Carbon\Carbon::parse(
            $tanggalAwal
        )->format('d/m/Y') }}

        sampai

        {{ \Carbon\Carbon::parse(
            $tanggalAkhir
        )->format('d/m/Y') }}

    </p>

    <p>

        Transaksi dan layanan terlaris dihitung
        berdasarkan tanggal pemesanan.

        Pendapatan dihitung berdasarkan
        tanggal pembayaran lunas.

    </p>

    <p>

        Untuk mencetak periode yang berbeda,
        tampilkan laporan sesuai filter terlebih dahulu.

    </p>

</div>


{{-- ===================================== --}}
{{-- MENAMPILKAN ISI LAPORAN              --}}
{{-- ===================================== --}}

@include('laporan.isi', [
    'modeCetak' => false
])


{{-- ===================================== --}}
{{-- JAVASCRIPT FILTER TANGGAL            --}}
{{-- ===================================== --}}

<script>

    const tanggalAwal =
        document.getElementById(
            'tanggal_awal'
        );

    const tanggalAkhir =
        document.getElementById(
            'tanggal_akhir'
        );

    function aturTanggal() {

        tanggalAkhir.min =
            tanggalAwal.value;

        if (
            tanggalAkhir.value &&
            tanggalAkhir.value < tanggalAwal.value
        ) {

            tanggalAkhir.value =
                tanggalAwal.value;

        }

    }

    tanggalAwal.addEventListener(
        'change',
        aturTanggal
    );

    aturTanggal();

</script>

@endsection
