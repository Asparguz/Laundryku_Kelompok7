@extends('layouts.pelanggan')

@section('title', 'Profil Saya - LaundryKu')

@section('pelanggan-content')

{{-- ===================================== --}}
{{-- JUDUL HALAMAN                        --}}
{{-- ===================================== --}}

<div class="page-heading">

    <h1>Profil Saya</h1>

    <p class="muted">

        Kelola informasi akun LaundryKu kamu.

    </p>

</div>


{{-- ===================================== --}}
{{-- INFORMASI PROFIL                     --}}
{{-- ===================================== --}}

<div class="profile-layout">

    {{-- KARTU PROFIL --}}

    <div class="card profile-card">

        <div class="profile-avatar">

            {{ \Illuminate\Support\Str::upper(
                \Illuminate\Support\Str::substr(
                    $user->name, 0, 1
                )
            ) }}

        </div>

        <h2>{{ $user->name }}</h2>

        <p class="muted">

            {{ $user->email }}

        </p>

        <div class="mt-12">

            <span class="status-badge badge-active">

                Akun Aktif

            </span>

        </div>

        <div class="mt-24">

            <p class="muted">

                Bergabung sejak

            </p>

            <strong>

                {{ $user->created_at->format('d/m/Y') }}

            </strong>

        </div>

        <div class="profile-actions mt-24">

            <a href="{{ route(
                'pelanggan.profil.edit'
            ) }}"
               class="btn btn-primary btn-block">

                Edit Profil

            </a>

            <a href="{{ route(
                'pelanggan.profil.password'
            ) }}"
               class="btn btn-outline btn-block">

                Ganti Password

            </a>

        </div>

    </div>


    {{-- INFORMASI PRIBADI --}}

    <div class="card">

        <h3>Informasi Pribadi</h3>

        <div class="detail-grid mt-24">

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

                    Jenis Akun

                </p>

                <strong>

                    Pelanggan

                </strong>

            </div>

            <div class="profile-address">

                <p class="muted">

                    Alamat Lengkap

                </p>

                <strong>

                    {{ $pelanggan->alamat
                        ?? 'Belum diisi' }}

                </strong>

            </div>

        </div>

        <div class="notice-box mt-24">

            <strong>

                Informasi Antar Jemput

            </strong>

            <p>

                Pastikan alamat dan nomor HP
                pada profil ini sudah benar
                untuk memudahkan proses
                penjemputan dan pengantaran laundry.

            </p>

        </div>

    </div>

</div>


{{-- ===================================== --}}
{{-- STATISTIK PESANAN PELANGGAN          --}}
{{-- ===================================== --}}

<div class="stats-grid mt-24">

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

    <div class="card">

        <p class="stat-label">

            Pesanan Aktif

        </p>

        <div class="stat-value">

            {{ $pesananAktif }}

        </div>

        <p class="muted">

            Pesanan yang masih berlangsung.

        </p>

    </div>

    <div class="card">

        <p class="stat-label">

            Pesanan Selesai

        </p>

        <div class="stat-value">

            {{ $pesananSelesai }}

        </div>

        <p class="muted">

            Pesanan yang telah diselesaikan.

        </p>

    </div>

</div>


{{-- ===================================== --}}
{{-- TOMBOL NAVIGASI                      --}}
{{-- ===================================== --}}

<div class="action-group mt-24">

    <a href="{{ route(
        'pelanggan.pesanan.index'
    ) }}"
       class="btn btn-primary">

        Lihat Riwayat Pesanan

    </a>

    <a href="{{ route(
        'pelanggan.dashboard'
    ) }}"
       class="btn btn-outline">

        Kembali ke Dashboard

    </a>

</div>

@endsection
