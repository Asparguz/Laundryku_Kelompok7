<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Laporan LaundryKu</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

</head>

<body class="report-print-body">

    <main class="report-print-container">


        {{-- ================================= --}}
        {{-- TOMBOL CETAK DAN KEMBALI           --}}
        {{-- ================================= --}}

        <div class="action-group no-print">

            <button type="button"
                    class="btn btn-primary"
                    onclick="window.print()">

                Cetak / Simpan PDF

            </button>

            <a href="{{ route('admin.laporan.index', [
                'tanggal_awal' => $tanggalAwal,
                'tanggal_akhir' => $tanggalAkhir,
                'status' => $status,
                'metode' => $metode
            ]) }}"
               class="btn btn-outline">

                Kembali ke Laporan

            </a>

        </div>


        {{-- ================================= --}}
        {{-- HEADER DOKUMEN LAPORAN             --}}
        {{-- ================================= --}}

        <div class="report-print-header mt-24">

            <div>

                <h1 class="invoice-logo">

                    LaundryKu.

                </h1>

                <p class="muted">

                    Sistem Informasi Manajemen Laundry

                </p>

            </div>

            <div class="report-print-document">

                <h2>

                    LAPORAN TRANSAKSI

                </h2>

                <p>

                    Dicetak:

                    {{ now()->format('d/m/Y H:i') }}

                </p>

            </div>

        </div>


        {{-- ================================= --}}
        {{-- INFORMASI LAPORAN                  --}}
        {{-- ================================= --}}

        <div class="detail-grid mt-24">

            <div>

                <p class="muted">

                    Periode Laporan

                </p>

                <strong>

                    {{ \Carbon\Carbon::parse(
                        $tanggalAwal
                    )->format('d/m/Y') }}

                    -

                    {{ \Carbon\Carbon::parse(
                        $tanggalAkhir
                    )->format('d/m/Y') }}

                </strong>

            </div>

            <div>

                <p class="muted">

                    Dicetak Oleh

                </p>

                <strong>

                    {{ auth()->user()->name }}

                </strong>

            </div>

            <div>

                <p class="muted">

                    Filter Status Pesanan

                </p>

                <strong>

                    {{ $status
                        ? ucwords(str_replace(
                            '_',
                            ' ',
                            $status
                        ))
                        : 'Semua Status' }}

                </strong>

            </div>

            <div>

                <p class="muted">

                    Metode Pembayaran

                </p>

                <strong>

                    {{ $metode
                        ? strtoupper($metode)
                        : 'Semua Metode' }}

                </strong>

            </div>

        </div>


        {{-- ================================= --}}
        {{-- KETERANGAN DASAR LAPORAN          --}}
        {{-- ================================= --}}

        <p class="muted mt-24">

            Laporan transaksi dan layanan menggunakan
            tanggal pemesanan, sedangkan pendapatan
            menggunakan tanggal pembayaran lunas.

        </p>


        {{-- ================================= --}}
        {{-- ISI LAPORAN                        --}}
        {{-- ================================= --}}

        @include('laporan.isi', [
            'modeCetak' => true
        ])


        {{-- ================================= --}}
        {{-- TANDA TANGAN ADMINISTRATOR         --}}
        {{-- ================================= --}}

        <div class="report-signature mt-24">

            <p>

                Tanggal:

                {{ now()->format('d/m/Y') }}

            </p>

            <p>

                Disusun oleh,

            </p>

            <div class="signature-space"></div>

            <strong>

                {{ auth()->user()->name }}

            </strong>

            <p class="muted">

                Administrator LaundryKu

            </p>

        </div>


        {{-- ================================= --}}
        {{-- FOOTER DOKUMEN                     --}}
        {{-- ================================= --}}

        <div class="report-print-footer mt-24">

            Laporan dihasilkan oleh
            Sistem Informasi LaundryKu.

        </div>

    </main>

</body>

</html>
