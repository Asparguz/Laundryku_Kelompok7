@extends('layouts.app')

@section('content')

<div class="dashboard-layout">

    {{-- ================================= --}}
    {{-- SIDEBAR ADMIN                     --}}
    {{-- ================================= --}}

    <aside class="sidebar">

        <a href="{{ route('admin.dashboard') }}"
           class="logo">

            LaundryKu.

        </a>

        <p class="sidebar-caption">

            Administration Panel

        </p>


        {{-- DASHBOARD --}}

        <a href="{{ route('admin.dashboard') }}"
           class="menu-item
               {{ request()->routeIs('admin.dashboard')
                   ? 'active' : '' }}">

            Dashboard

        </a>


        {{-- ================================= --}}
        {{-- MASTER DATA                       --}}
        {{-- ================================= --}}

        <p class="menu-label">

            Master Data

        </p>


        {{-- M1 - MASTER PELANGGAN --}}

        <a href="{{ route('admin.pelanggan.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.pelanggan.*')
                   ? 'active' : '' }}">

            Data Pelanggan

        </a>


        {{-- M2 - MASTER LAYANAN --}}

        <a href="{{ route('admin.layanan.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.layanan.*')
                   ? 'active' : '' }}">

            Data Layanan

        </a>


        {{-- M3 - MASTER KATEGORI --}}

        <a href="{{ route('admin.kategori.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.kategori.*')
                   ? 'active' : '' }}">

            Kategori Layanan

        </a>


        {{-- ================================= --}}
        {{-- TRANSAKSI                         --}}
        {{-- ================================= --}}

        <p class="menu-label">

            Transaksi

        </p>


        {{-- T1 - PEMESANAN --}}

        <a href="{{ route('admin.pesanan.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.pesanan.*')
                   ? 'active' : '' }}">

            Pesanan Laundry

        </a>


        {{-- T2 - ANTAR JEMPUT --}}

        <a href="{{ route('admin.antar-jemput.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.antar-jemput.*')
                   ? 'active' : '' }}">

            Antar & Jemput

        </a>


        {{-- T3 - PENIMBANGAN & TAGIHAN --}}

        <a href="{{ route('admin.tagihan.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.tagihan.*')
                   ? 'active' : '' }}">

            Penimbangan & Tagihan

        </a>


        {{-- T4 - ANTREAN --}}

        <a href="{{ route('admin.antrean.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.antrean.*')
                   ? 'active' : '' }}">

            Antrean Laundry

        </a>


        {{-- T5 - PEMBAYARAN --}}

        <a href="{{ route('admin.pembayaran.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.pembayaran.*')
                   ? 'active' : '' }}">

            Pembayaran

        </a>


        {{-- ================================= --}}
        {{-- LAPORAN                           --}}
        {{-- ================================= --}}

        <p class="menu-label">

            Laporan

        </p>

        <a href="{{ route('admin.laporan.index') }}"
           class="menu-item
               {{ request()->routeIs('admin.laporan.*')
                   ? 'active' : '' }}">

            Laporan Transaksi

        </a>


        {{-- ================================= --}}
        {{-- AKUN ADMIN                        --}}
        {{-- ================================= --}}

        <p class="menu-label">

            Akun

        </p>

        <form method="POST"
              action="{{ route('logout') }}"
              onsubmit="return confirm('Apakah Anda yakin ingin logout?')">

            @csrf

            <button type="submit"
                    class="menu-item sidebar-logout">

                Logout

            </button>

        </form>

    </aside>


    {{-- ================================= --}}
    {{-- HALAMAN UTAMA ADMIN               --}}
    {{-- ================================= --}}

    <div class="dashboard-main">


        {{-- TOPBAR ADMIN --}}

        <header class="topbar">

            <div>

                <strong>

                    {{ auth()->user()->name }}

                </strong>

                <p class="muted">

                    Administrator

                </p>

            </div>

            <div class="admin-topbar-right">

                <span class="admin-avatar">

                    {{ \Illuminate\Support\Str::upper(
                        \Illuminate\Support\Str::substr(
                            auth()->user()->name,
                            0,
                            1
                        )
                    ) }}

                </span>

                <form method="POST"
                      action="{{ route('logout') }}"
                      onsubmit="return confirm('Apakah Anda yakin ingin logout?')">

                    @csrf

                    <button type="submit"
                            class="btn btn-outline">

                        Logout

                    </button>

                </form>

            </div>

        </header>


        {{-- ================================= --}}
        {{-- KONTEN HALAMAN ADMIN              --}}
        {{-- ================================= --}}

        <main class="main-content">


            {{-- NOTIFIKASI SUKSES --}}

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif


            {{-- NOTIFIKASI ERROR --}}

            @if(session('error'))

                <div class="alert alert-danger">

                    {{ session('error') }}

                </div>

            @endif


            {{-- NOTIFIKASI VALIDASI --}}

            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>

                        Mohon periksa kembali data:

                    </strong>

                    <ul style="padding-left: 20px;">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- ISI HALAMAN ADMIN --}}

            @yield('admin-content')

        </main>

    </div>

</div>

@endsection
