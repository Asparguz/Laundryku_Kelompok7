@extends('layouts.admin')

@section('title', 'Dashboard Admin - LaundryKu')

@section('admin-content')

<div class="page-heading">
    <h1>Dashboard Admin</h1>
    <p class="muted">
        Ringkasan operasional LaundryKu.
    </p>
</div>

<div class="welcome-banner">
    <h1>Selamat Datang, {{ $user->name }}!</h1>

    <p>
        Kelola data pelanggan, layanan, dan
        seluruh transaksi laundry.
    </p>

    <div class="action-group mt-24">
        <a href="{{ route('admin.pesanan.create') }}"
           class="btn btn-outline">
            Buat Pesanan
        </a>

        <a href="{{ route('admin.laporan.index') }}"
           class="btn btn-outline">
            Lihat Laporan
        </a>
    </div>
</div>

{{-- STATISTIK DASHBOARD --}}

<div class="stats-grid">

    <div class="card">
        <p class="stat-label">Total Pelanggan</p>
        <div class="stat-value">
            {{ $totalPelanggan }}
        </div>
    </div>

    <div class="card">
        <p class="stat-label">Total Kategori</p>
        <div class="stat-value">
            {{ $totalKategori }}
        </div>
    </div>

    <div class="card">
        <p class="stat-label">Layanan Aktif</p>
        <div class="stat-value">
            {{ $totalLayananAktif }}
        </div>
    </div>

    <div class="card">
        <p class="stat-label">Total Pesanan</p>
        <div class="stat-value">
            {{ $totalPesanan }}
        </div>
    </div>

    <div class="card">
        <p class="stat-label">Pesanan Aktif</p>
        <div class="stat-value">
            {{ $pesananAktif }}
        </div>
    </div>

    <div class="card">
        <p class="stat-label">Pesanan Selesai</p>
        <div class="stat-value text-success">
            {{ $pesananSelesai }}
        </div>
    </div>

    <div class="card">
        <p class="stat-label">Pesanan Dibatalkan</p>
        <div class="stat-value text-danger">
            {{ $pesananBatal }}
        </div>
    </div>

    <div class="card">
        <p class="stat-label">Antrean Aktif</p>
        <div class="stat-value">
            {{ $antreanAktif }}
        </div>
    </div>

</div>

{{-- PENDAPATAN --}}

<div class="card report-revenue">

    <p>Total Pendapatan Laundry</p>

    <h2>
        Rp{{ number_format($totalPendapatan, 2, ',', '.') }}
    </h2>

    <p>
        Total pembayaran yang sudah lunas.
    </p>

</div>

{{-- MASTER DATA --}}

<div class="page-heading mt-24">
    <h2>Master Data</h2>
</div>

<div class="service-grid">

    <div class="card service-card">
        <h3>Data Pelanggan</h3>
        <p class="muted">
            Kelola data pelanggan LaundryKu.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.pelanggan.index') }}"
               class="btn btn-primary btn-block">
                Kelola Pelanggan
            </a>
        </div>
    </div>

    <div class="card service-card">
        <h3>Data Layanan</h3>
        <p class="muted">
            Kelola layanan dan tarif laundry.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.layanan.index') }}"
               class="btn btn-primary btn-block">
                Kelola Layanan
            </a>
        </div>
    </div>

    <div class="card service-card">
        <h3>Kategori Layanan</h3>
        <p class="muted">
            Kelola kategori layanan laundry.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.kategori.index') }}"
               class="btn btn-primary btn-block">
                Kelola Kategori
            </a>
        </div>
    </div>

</div>

{{-- MENU TRANSAKSI --}}

<div class="page-heading mt-24">
    <h2>Transaksi Laundry</h2>
</div>

<div class="service-grid">

    <div class="card service-card">
        <h3>Pemesanan Laundry</h3>
        <p class="muted">
            Kelola dan konfirmasi pesanan pelanggan.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.pesanan.index') }}"
               class="btn btn-primary btn-block">
                Kelola Pesanan
            </a>
        </div>
    </div>

    <div class="card service-card">
        <h3>Antar & Jemput</h3>
        <p class="muted">
            Kelola jadwal penjemputan dan pengantaran.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.antar-jemput.index') }}"
               class="btn btn-primary btn-block">
                Kelola Antar Jemput
            </a>
        </div>
    </div>

    <div class="card service-card">
        <h3>Penimbangan & Tagihan</h3>
        <p class="muted">
            Masukkan hasil penimbangan dan buat tagihan.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.tagihan.index') }}"
               class="btn btn-primary btn-block">
                Kelola Tagihan
            </a>
        </div>
    </div>

    <div class="card service-card">
        <h3>Antrean Laundry</h3>
        <p class="muted">
            Kelola antrean dan proses pengerjaan.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.antrean.index') }}"
               class="btn btn-primary btn-block">
                Kelola Antrean
            </a>
        </div>
    </div>

    <div class="card service-card">
        <h3>Pembayaran</h3>
        <p class="muted">
            Kelola dan verifikasi pembayaran pelanggan.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.pembayaran.index') }}"
               class="btn btn-primary btn-block">
                Kelola Pembayaran
            </a>
        </div>
    </div>

    <div class="card service-card">
        <h3>Laporan Transaksi</h3>
        <p class="muted">
            Lihat rekap transaksi dan pendapatan.
        </p>

        <div class="mt-24">
            <a href="{{ route('admin.laporan.index') }}"
               class="btn btn-primary btn-block">
                Lihat Laporan
            </a>
        </div>
    </div>

</div>

{{-- PESANAN TERBARU --}}

<div class="card mt-24">

    <div class="toolbar">
        <div>
            <h3>Pesanan Terbaru</h3>
            <p class="muted">
                Lima pesanan laundry terakhir.
            </p>
        </div>

        <a href="{{ route('admin.pesanan.index') }}"
           class="btn btn-outline">
            Semua Pesanan
        </a>
    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pesananTerbaru as $item)

                    <tr>

                        <td>
                            {{ $item->kode_pesanan }}
                        </td>

                        <td>
                            {{ $item->pelanggan->user->name }}
                        </td>

                        <td>
                            {{ $item->tanggal_pesanan->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            @if($item->tagihan)
                                Rp{{ number_format(
                                    $item->tagihan->total_tagihan,
                                    2,
                                    ',',
                                    '.'
                                ) }}
                            @else
                                Belum ditimbang
                            @endif
                        </td>

                        <td>
                            <span class="status-badge
                                {{ $item->status === 'selesai'
                                    ? 'badge-active' : '' }}
                                {{ $item->status === 'dibatalkan'
                                    ? 'badge-rejected' : '' }}">

                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $item->status
                                )) }}

                            </span>
                        </td>

                        <td>
                            <a href="{{ route(
                                'admin.pesanan.show',
                                $item->id
                            ) }}"
                               class="btn btn-small btn-edit">
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada pesanan laundry.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
