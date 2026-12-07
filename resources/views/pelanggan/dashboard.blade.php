@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan - LaundryKu')

@section('pelanggan-content')

@php

    $user = auth()->user();

    $pelanggan = $user->pelanggan;

    $totalPesanan = $pelanggan->pesanan()
        ->count();

    $pesananAktif = $pelanggan->pesanan()
        ->whereNotIn('status', [
            'selesai',
            'dibatalkan',
        ])
        ->count();

    $pesananSelesai = $pelanggan->pesanan()
        ->where('status', 'selesai')
        ->count();

    $pesananBatal = $pelanggan->pesanan()
        ->where('status', 'dibatalkan')
        ->count();

    $pesananTerbaru = $pelanggan->pesanan()
        ->with([
            'tagihan.pembayaran',
            'antrean',
        ])
        ->latest('tanggal_pesanan')
        ->limit(5)
        ->get();

    $layananAktif = \App\Models\Layanan::with('kategori')
        ->where('aktif', true)
        ->whereHas('kategori', function ($query) {
            $query->where('aktif', true);
        })
        ->orderBy('nama')
        ->get();

@endphp


{{-- ===================================== --}}
{{-- WELCOME BANNER                       --}}
{{-- ===================================== --}}

<div class="welcome-banner">

    <h1>

        Selamat Datang, {{ $user->name }}!

    </h1>

    <p>

        Nikmati layanan laundry yang mudah,
        praktis, dan terpercaya bersama LaundryKu.

    </p>

    <div class="action-group mt-24">

        <a href="{{ route(
            'pelanggan.pesanan.create'
        ) }}"
           class="btn btn-outline">

            Pesan Laundry Sekarang

        </a>

        <a href="{{ route(
            'pelanggan.profil.index'
        ) }}"
           class="btn btn-outline">

            Profil Saya

        </a>

    </div>

</div>


{{-- ===================================== --}}
{{-- STATISTIK PESANAN                    --}}
{{-- ===================================== --}}

<div class="page-heading">

    <h1>Dashboard Pelanggan</h1>

    <p class="muted">

        Pantau seluruh aktivitas laundry kamu
        dalam satu halaman.

    </p>

</div>

<div class="stats-grid">

    {{-- TOTAL PESANAN --}}

    <div class="card">

        <p class="stat-label">

            Total Pesanan

        </p>

        <div class="stat-value">

            {{ $totalPesanan }}

        </div>

        <p class="muted">

            Seluruh riwayat pemesanan.

        </p>

    </div>


    {{-- PESANAN AKTIF --}}

    <div class="card">

        <p class="stat-label">

            Pesanan Aktif

        </p>

        <div class="stat-value">

            {{ $pesananAktif }}

        </div>

        <p class="muted">

            Pesanan masih berlangsung.

        </p>

    </div>


    {{-- PESANAN SELESAI --}}

    <div class="card">

        <p class="stat-label">

            Pesanan Selesai

        </p>

        <div class="stat-value text-success">

            {{ $pesananSelesai }}

        </div>

        <p class="muted">

            Laundry telah diterima.

        </p>

    </div>


    {{-- PESANAN DIBATALKAN --}}

    <div class="card">

        <p class="stat-label">

            Pesanan Dibatalkan

        </p>

        <div class="stat-value text-danger">

            {{ $pesananBatal }}

        </div>

        <p class="muted">

            Pesanan tidak dilanjutkan.

        </p>

    </div>

</div>


{{-- ===================================== --}}
{{-- MENU AKSES CEPAT                     --}}
{{-- ===================================== --}}

<div class="page-heading mt-24">

    <h2>Akses Cepat</h2>

    <p class="muted">

        Akses seluruh fitur LaundryKu dengan mudah.

    </p>

</div>

<div class="service-grid">


    {{-- T1 - PEMESANAN --}}

    <div class="card service-card">

        <p class="service-category">

            Pemesanan

        </p>

        <h3>Pesanan Saya</h3>

        <p class="muted">

            Buat pesanan laundry baru dan
            pantau seluruh riwayat pesanan kamu.

        </p>

        <div class="mt-24">

            <a href="{{ route(
                'pelanggan.pesanan.index'
            ) }}"
               class="btn btn-primary btn-block">

                Lihat Pesanan

            </a>

        </div>

    </div>


    {{-- T2 - ANTAR JEMPUT --}}

    <div class="card service-card">

        <p class="service-category">

            Antar & Jemput

        </p>

        <h3>Antar Jemput Laundry</h3>

        <p class="muted">

            Pantau jadwal penjemputan
            dan pengantaran pakaian kamu.

        </p>

        <div class="mt-24">

            <a href="{{ route(
                'pelanggan.antar-jemput.index'
            ) }}"
               class="btn btn-primary btn-block">

                Lihat Antar Jemput

            </a>

        </div>

    </div>


    {{-- T3 - TAGIHAN --}}

    <div class="card service-card">

        <p class="service-category">

            Penimbangan & Tagihan

        </p>

        <h3>Tagihan Saya</h3>

        <p class="muted">

            Periksa hasil penimbangan,
            rincian biaya, dan konfirmasi tagihan.

        </p>

        <div class="mt-24">

            <a href="{{ route(
                'pelanggan.tagihan.index'
            ) }}"
               class="btn btn-primary btn-block">

                Lihat Tagihan

            </a>

        </div>

    </div>


    {{-- T4 - ANTREAN --}}

    <div class="card service-card">

        <p class="service-category">

            Antrean & Proses

        </p>

        <h3>Antrean Laundry</h3>

        <p class="muted">

            Lihat nomor antrean dan
            progres pengerjaan laundry kamu.

        </p>

        <div class="mt-24">

            <a href="{{ route(
                'pelanggan.antrean.index'
            ) }}"
               class="btn btn-primary btn-block">

                Lihat Antrean

            </a>

        </div>

    </div>


    {{-- T5 - PEMBAYARAN --}}

    <div class="card service-card">

        <p class="service-category">

            Pembayaran

        </p>

        <h3>Pembayaran Saya</h3>

        <p class="muted">

            Lakukan pembayaran,
            unggah bukti transfer,
            dan lihat status pembayaran.

        </p>

        <div class="mt-24">

            <a href="{{ route(
                'pelanggan.pembayaran.index'
            ) }}"
               class="btn btn-primary btn-block">

                Lihat Pembayaran

            </a>

        </div>

    </div>


    {{-- PROFIL PELANGGAN --}}

    <div class="card service-card">

        <p class="service-category">

            Akun

        </p>

        <h3>Profil Saya</h3>

        <p class="muted">

            Kelola informasi pribadi,
            alamat, nomor HP, dan password akun.

        </p>

        <div class="mt-24">

            <a href="{{ route(
                'pelanggan.profil.index'
            ) }}"
               class="btn btn-primary btn-block">

                Kelola Profil

            </a>

        </div>

    </div>

</div>


{{-- ===================================== --}}
{{-- RIWAYAT PESANAN TERBARU              --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <div class="toolbar">

        <div>

            <h3>Pesanan Terbaru</h3>

            <p class="muted">

                Lima transaksi laundry terakhir kamu.

            </p>

        </div>

        <a href="{{ route(
            'pelanggan.pesanan.index'
        ) }}"
           class="btn btn-outline">

            Lihat Semua Pesanan

        </a>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>Kode Pesanan</th>

                    <th>Tanggal Pesanan</th>

                    <th>Nomor Antrean</th>

                    <th>Total Tagihan</th>

                    <th>Status Pesanan</th>

                    <th>Pembayaran</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($pesananTerbaru as $item)

                    @php

                        $statusBayar =
                            $item->tagihan
                                ?->pembayaran?->status
                            ?? 'belum_bayar';

                    @endphp

                    <tr>

                        {{-- KODE PESANAN --}}

                        <td>

                            <strong>

                                {{ $item->kode_pesanan }}

                            </strong>

                        </td>


                        {{-- TANGGAL PESANAN --}}

                        <td>

                            {{ $item->tanggal_pesanan
                                ->format('d/m/Y H:i') }}

                        </td>


                        {{-- NOMOR ANTREAN --}}

                        <td>

                            {{ $item->antrean
                                ?->nomor_antrean ?? '-' }}

                        </td>


                        {{-- TOTAL TAGIHAN --}}

                        <td>

                            @if($item->tagihan)

                                Rp{{ number_format(
                                    $item->tagihan->total_tagihan,
                                    2,
                                    ',',
                                    '.'
                                ) }}

                            @else

                                <span class="muted">

                                    Belum ditimbang

                                </span>

                            @endif

                        </td>


                        {{-- STATUS PESANAN --}}

                        <td>

                            <span class="status-badge
                                {{ $item->status === 'selesai'
                                    ? 'badge-active' : '' }}
                                {{ $item->status === 'dibatalkan'
                                    ? 'badge-rejected' : '' }}
                                {{ $item->status === 'diproses'
                                    ? 'badge-processing' : '' }}
                                {{ $item->status === 'menunggu_konfirmasi'
                                    ? 'badge-pending' : '' }}">

                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $item->status
                                )) }}

                            </span>

                        </td>


                        {{-- STATUS PEMBAYARAN --}}

                        <td>

                            <span class="status-badge
                                {{ $statusBayar === 'lunas'
                                    ? 'badge-active' : '' }}
                                {{ $statusBayar === 'ditolak'
                                    ? 'badge-rejected' : '' }}
                                {{ $statusBayar === 'menunggu_verifikasi'
                                    ? 'badge-pending' : '' }}">

                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $statusBayar
                                )) }}

                            </span>

                        </td>


                        {{-- TOMBOL DETAIL --}}

                        <td>

                            <a href="{{ route(
                                'pelanggan.pesanan.show',
                                $item->id
                            ) }}"
                               class="btn btn-small btn-edit">

                                Detail

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="empty-state">

                            <p>

                                Kamu belum memiliki
                                pesanan laundry.

                            </p>

                            <div class="mt-24">

                                <a href="{{ route(
                                    'pelanggan.pesanan.create'
                                ) }}"
                                   class="btn btn-primary">

                                    Buat Pesanan Pertama

                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- ===================================== --}}
{{-- KATALOG LAYANAN                      --}}
{{-- ===================================== --}}

<section id="katalog" class="section">

    <div class="page-heading">

        <h2>Katalog Layanan Laundry</h2>

        <p class="muted">

            Pilih layanan laundry sesuai
            dengan kebutuhan kamu.

        </p>

    </div>

    <div class="service-grid">

        @forelse($layananAktif as $item)

            <div class="card service-card">


                {{-- KATEGORI LAYANAN --}}

                <p class="service-category">

                    {{ $item->kategori
                        ?->nama_kategori
                        ?? 'Layanan Laundry' }}

                </p>


                {{-- NAMA LAYANAN --}}

                <h3>

                    {{ $item->nama }}

                </h3>


                {{-- DESKRIPSI LAYANAN --}}

                <p class="muted">

                    {{ $item->deskripsi
                        ?? 'Layanan laundry LaundryKu.' }}

                </p>


                {{-- HARGA LAYANAN --}}

                <div class="price">

                    Rp{{ number_format(
                        $item->tarif,
                        0,
                        ',',
                        '.'
                    ) }}

                    <small>

                        / {{ $item->satuan }}

                    </small>

                </div>


                {{-- ESTIMASI PENGERJAAN --}}

                <p class="muted">

                    Estimasi pengerjaan:
                    {{ $item->estimasi_jam }} jam

                </p>


                {{-- STATUS LAYANAN --}}

                <div class="mt-12">

                    <span class="status-badge badge-active">

                        Tersedia

                    </span>

                </div>


                {{-- TOMBOL PESAN --}}

                <div class="mt-24">

                    <a href="{{ route(
                        'pelanggan.pesanan.create',
                        [
                            'layanan_id' => $item->id
                        ]
                    ) }}"
                       class="btn btn-primary btn-block">

                        Pesan Sekarang

                    </a>

                </div>

            </div>

        @empty

            <div class="card">

                <p class="empty-state">

                    Belum ada layanan laundry
                    yang tersedia saat ini.

                </p>

            </div>

        @endforelse

    </div>

</section>


{{-- ===================================== --}}
{{-- CARA KERJA LAUNDRYKU                  --}}
{{-- ===================================== --}}

<div class="page-heading mt-24">

    <h2>Cara Kerja LaundryKu</h2>

    <p class="muted">

        Proses laundry yang mudah dan transparan.

    </p>

</div>

<div class="service-grid">

    <div class="card">

        <p class="service-category">

            Langkah 01

        </p>

        <h3>Buat Pesanan</h3>

        <p class="muted">

            Pilih layanan laundry serta
            metode penerimaan dan pengembalian.

        </p>

    </div>

    <div class="card">

        <p class="service-category">

            Langkah 02

        </p>

        <h3>Penimbangan</h3>

        <p class="muted">

            Admin akan menimbang pakaian
            dan menerbitkan tagihan.

        </p>

    </div>

    <div class="card">

        <p class="service-category">

            Langkah 03

        </p>

        <h3>Konfirmasi Tagihan</h3>

        <p class="muted">

            Setujui tagihan untuk mendapatkan
            nomor antrean laundry.

        </p>

    </div>

    <div class="card">

        <p class="service-category">

            Langkah 04

        </p>

        <h3>Proses Laundry</h3>

        <p class="muted">

            Pantau pengerjaan laundry
            melalui fitur antrean dan tracking.

        </p>

    </div>

    <div class="card">

        <p class="service-category">

            Langkah 05

        </p>

        <h3>Pembayaran</h3>

        <p class="muted">

            Lakukan pembayaran tunai,
            transfer bank, atau QRIS.

        </p>

    </div>

    <div class="card">

        <p class="service-category">

            Langkah 06

        </p>

        <h3>Laundry Selesai</h3>

        <p class="muted">

            Ambil pakaian di outlet
            atau gunakan layanan pengantaran.

        </p>

    </div>

</div>


{{-- ===================================== --}}
{{-- INFORMASI PROFIL PELANGGAN           --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <div class="toolbar">

        <div>

            <h3>Informasi Akun Saya</h3>

            <p class="muted">

                Pastikan informasi kontak kamu
                selalu diperbarui.

            </p>

        </div>

        <a href="{{ route(
            'pelanggan.profil.edit'
        ) }}"
           class="btn btn-outline">

            Edit Profil

        </a>

    </div>

    <div class="detail-grid">

        <div>

            <p class="muted">

                Nama Lengkap

            </p>

            <strong>

                {{ $user->name }}

            </strong>

        </div>

        <div>

            <p class="muted">

                Email

            </p>

            <strong>

                {{ $user->email }}

            </strong>

        </div>

        <div>

            <p class="muted">

                Nomor HP

            </p>

            <strong>

                {{ $pelanggan->no_hp ?? '-' }}

            </strong>

        </div>

        <div>

            <p class="muted">

                Alamat

            </p>

            <strong>

                {{ $pelanggan->alamat
                    ?? 'Belum diisi' }}

            </strong>

        </div>

    </div>

    <div class="action-group mt-24">

        <a href="{{ route(
            'pelanggan.profil.index'
        ) }}"
           class="btn btn-primary">

            Lihat Profil

        </a>

        <a href="{{ route(
            'pelanggan.profil.password'
        ) }}"
           class="btn btn-outline">

            Ganti Password

        </a>

    </div>

</div>

@endsection
