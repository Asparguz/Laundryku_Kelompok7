@extends('layouts.app')

@section('title', 'LaundryKu - Laundry Lebih Praktis')

@section('content')

<nav class="navbar">

    <div class="container navbar-content">

        <a href="{{ route('home') }}"
           class="logo">
            LaundryKu.
        </a>

        <div class="nav-links">

            <a href="{{ route('home') }}">
                Beranda
            </a>

            <a href="#layanan">
                Layanan
            </a>

            @guest

                <a href="{{ route('login') }}">
                    Masuk
                </a>

                <a href="{{ route('register') }}"
                   class="btn btn-primary">
                    Daftar
                </a>

            @else

                <a href="{{ route('dashboard') }}"
                   class="btn btn-primary">
                    Dashboard
                </a>

            @endguest

        </div>

    </div>

</nav>

<section class="hero">

    <div class="container">

        <div class="hero-content">

            <h1>
                Laundry Bersih,
                Tanpa Ribet.
            </h1>

            <p>
                Nikmati layanan laundry praktis
                dengan pemesanan online, antar jemput
                pakaian, dan tracking pesanan
                dalam satu website.
            </p>

            <a href="{{ auth()->check()
                        ? route('dashboard')
                        : route('register') }}"
               class="btn">
                Mulai Sekarang
            </a>

        </div>

    </div>

</section>

<section class="section" id="layanan">

    <div class="container">

        <h2 class="section-title">
            Layanan Kami
        </h2>

        <p class="section-subtitle">
            Pilih layanan sesuai kebutuhan kamu.
        </p>

        <div class="service-grid">

            @forelse($layanan as $item)

                <div class="card service-card">

                    <span class="service-category">
                        {{ $item->kategori->nama_kategori }}
                    </span>

                    <h3>
                        {{ $item->nama }}
                    </h3>

                    <p class="muted">
                        {{ $item->deskripsi
                            ?? 'Layanan laundry profesional.' }}
                    </p>

                    <div class="price">

                        Rp{{ number_format(
                            $item->tarif, 0, ',', '.'
                        ) }}

                        <small>
                            /{{ $item->satuan }}
                        </small>

                    </div>

                    <p class="muted">
                        Estimasi {{ $item->estimasi_jam }} jam
                    </p>

                </div>

            @empty

                <p>Belum ada layanan tersedia.</p>

            @endforelse

        </div>

    </div>

</section>

<section class="section">

    <div class="container">

        <h2 class="section-title">
            Kenapa LaundryKu?
        </h2>

        <div class="service-grid mt-24">

            <div class="card">
                <h3>Pemesanan Online</h3>
                <p class="muted">
                    Pesan laundry tanpa antre di outlet.
                </p>
            </div>

            <div class="card">
                <h3>Antar & Jemput</h3>
                <p class="muted">
                    Pakaian dapat dijemput dari rumah.
                </p>
            </div>

            <div class="card">
                <h3>Tracking Laundry</h3>
                <p class="muted">
                    Pantau perkembangan pesanan kamu.
                </p>
            </div>

        </div>

    </div>

</section>

<footer>
    &copy; {{ date('Y') }} LaundryKu.
    Project UAS Pemrograman Web.
</footer>

@endsection
