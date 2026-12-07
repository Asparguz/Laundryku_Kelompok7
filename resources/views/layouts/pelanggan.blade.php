@extends('layouts.app')

@section('content')

{{-- ===================================== --}}
{{-- NAVBAR PELANGGAN                     --}}
{{-- ===================================== --}}

<nav class="navbar">

    <div class="container navbar-content">

        <a href="{{ route('pelanggan.dashboard') }}"
           class="logo">

            LaundryKu.

        </a>

        <div class="nav-links">

            <a href="{{ route('pelanggan.dashboard') }}"
               class="{{ request()->routeIs('pelanggan.dashboard')
                   ? 'nav-active' : '' }}">

                Beranda

            </a>

            <a href="{{ route('pelanggan.dashboard') }}#katalog">

                Katalog

            </a>

            <a href="{{ route('pelanggan.pesanan.index') }}"
               class="{{ request()->routeIs('pelanggan.pesanan.*')
                   ? 'nav-active' : '' }}">

                Pesanan Saya

            </a>

            <a href="{{ route('pelanggan.antar-jemput.index') }}"
               class="{{ request()->routeIs('pelanggan.antar-jemput.*')
                   ? 'nav-active' : '' }}">

                Antar & Jemput

            </a>

            <a href="{{ route('pelanggan.tagihan.index') }}"
               class="{{ request()->routeIs('pelanggan.tagihan.*')
                   ? 'nav-active' : '' }}">

                Tagihan

            </a>

            <a href="{{ route('pelanggan.antrean.index') }}"
               class="{{ request()->routeIs('pelanggan.antrean.*')
                   ? 'nav-active' : '' }}">

                Antrean

            </a>

            <a href="{{ route('pelanggan.pembayaran.index') }}"
               class="{{ request()->routeIs('pelanggan.pembayaran.*')
                   ? 'nav-active' : '' }}">

                Pembayaran

            </a>

            <a href="{{ route('pelanggan.profil.index') }}"
               class="{{ request()->routeIs('pelanggan.profil.*')
                   ? 'nav-active' : '' }}">

                Profil Saya

            </a>

            <a href="{{ route('pelanggan.pesanan.create') }}"
               class="btn btn-primary">

                Pesan Laundry

            </a>

            <form method="POST"
                  action="{{ route('logout') }}"
                  onsubmit="return confirm('Apakah kamu yakin ingin logout?')">

                @csrf

                <button type="submit"
                        class="btn btn-outline">

                    Logout

                </button>

            </form>

        </div>

    </div>

</nav>


{{-- ===================================== --}}
{{-- KONTEN HALAMAN PELANGGAN             --}}
{{-- ===================================== --}}

<main class="container section">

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

                Mohon periksa kembali data berikut:

            </strong>

            <ul style="padding-left: 20px;">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- ISI HALAMAN --}}

    @yield('pelanggan-content')

</main>


{{-- ===================================== --}}
{{-- FOOTER                               --}}
{{-- ===================================== --}}

<footer>

    <div class="container">

        <p>

            &copy; {{ date('Y') }} LaundryKu.
            Semua hak dilindungi.

        </p>

        <p class="muted">

            Solusi Laundry Mudah, Praktis,
            dan Terpercaya.

        </p>

    </div>

</footer>

@endsection
