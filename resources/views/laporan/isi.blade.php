@php

    $rupiah = function ($nilai) {

        return 'Rp'.number_format(
            (float) $nilai,
            2,
            ',',
            '.'
        );

    };

    $pendapatanTertinggi = max(
        1,
        (float) $pendapatanHarian->max(
            'total_pendapatan'
        )
    );

    $pesananTertinggi = max(
        1,
        (int) $layananTerlaris->max(
            'jumlah_pesanan'
        )
    );

@endphp


{{-- ===================================== --}}
{{-- RINGKASAN STATISTIK TRANSAKSI        --}}
{{-- ===================================== --}}

<div class="report-section mt-24">

    <h2>Ringkasan Transaksi</h2>

    <div class="stats-grid mt-24">

        {{-- TOTAL PESANAN --}}

        <div class="card report-stat">

            <p class="stat-label">

                Total Pesanan

            </p>

            <div class="stat-value">

                {{ number_format($totalPesanan) }}

            </div>

            <p class="muted">

                Seluruh pesanan pada periode ini.

            </p>

        </div>


        {{-- PESANAN AKTIF --}}

        <div class="card report-stat">

            <p class="stat-label">

                Pesanan Aktif

            </p>

            <div class="stat-value">

                {{ number_format($pesananAktif) }}

            </div>

            <p class="muted">

                Pesanan masih berlangsung.

            </p>

        </div>


        {{-- PESANAN SELESAI --}}

        <div class="card report-stat">

            <p class="stat-label">

                Pesanan Selesai

            </p>

            <div class="stat-value text-success">

                {{ number_format($pesananSelesai) }}

            </div>

            <p class="muted">

                Pesanan telah diselesaikan.

            </p>

        </div>


        {{-- PESANAN DIBATALKAN --}}

        <div class="card report-stat">

            <p class="stat-label">

                Pesanan Dibatalkan

            </p>

            <div class="stat-value text-danger">

                {{ number_format($pesananBatal) }}

            </div>

            <p class="muted">

                Pesanan tidak dilanjutkan.

            </p>

        </div>

    </div>


    {{-- RINGKASAN PENDAPATAN DAN TAGIHAN --}}

    <div class="report-summary-grid">

        <div class="card report-revenue">

            <p>

                Total Pendapatan Lunas

            </p>

            <h2>

                {{ $rupiah($totalPendapatan) }}

            </h2>

            <p>

                {{ $jumlahPembayaran }}
                pembayaran terkonfirmasi.

            </p>

        </div>

        <div class="card">

            <p class="stat-label">

                Total Tagihan Disetujui

            </p>

            <div class="stat-value report-money">

                {{ $rupiah($totalTagihan) }}

            </div>

            <p class="muted">

                Nilai tagihan yang disetujui pelanggan
                dari pesanan pada periode ini,
                termasuk yang belum lunas.

            </p>

        </div>

    </div>

</div>


{{-- ===================================== --}}
{{-- PENDAPATAN BERDASARKAN METODE        --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <h3>

        Pendapatan Berdasarkan Metode Pembayaran

    </h3>

    <p class="muted">

        Hanya pembayaran berstatus lunas.

    </p>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>Metode Pembayaran</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Pendapatan</th>
                    <th>Persentase</th>

                </tr>

            </thead>

            <tbody>

                @forelse($pendapatanMetode as $item)

                    @php

                        $persentase =
                            (float) $totalPendapatan > 0
                            ? (
                                $item->total_pendapatan /
                                $totalPendapatan
                            ) * 100
                            : 0;

                    @endphp

                    <tr>

                        <td>

                            <strong>

                                {{ strtoupper(
                                    $item->metode_pembayaran
                                ) }}

                            </strong>

                        </td>

                        <td>

                            {{ $item->jumlah_transaksi }}

                        </td>

                        <td>

                            {{ $rupiah(
                                $item->total_pendapatan
                            ) }}

                        </td>

                        <td>

                            {{ number_format(
                                $persentase,
                                1,
                                ',',
                                '.'
                            ) }}%

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="empty-state">

                            Belum ada pembayaran lunas
                            pada periode ini.

                        </td>

                    </tr>

                @endforelse

            </tbody>

            <tfoot>

                <tr class="report-table-total">

                    <td>

                        Total

                    </td>

                    <td>

                        {{ $jumlahPembayaran }}

                    </td>

                    <td>

                        {{ $rupiah($totalPendapatan) }}

                    </td>

                    <td>

                        {{ (float) $totalPendapatan > 0
                            ? '100%'
                            : '0%' }}

                    </td>

                </tr>

            </tfoot>

        </table>

    </div>

</div>


{{-- ===================================== --}}
{{-- GRAFIK PENDAPATAN HARIAN             --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <h3>Grafik Pendapatan Harian</h3>

    <p class="muted">

        Maksimal 14 tanggal pembayaran terakhir
        dalam periode yang dipilih.

    </p>

    <div class="report-chart mt-24">

        @forelse($pendapatanHarian->take(-14) as $item)

            @php

                $lebar = max(
                    0,
                    min(
                        100,
                        (
                            (float) $item->total_pendapatan /
                            $pendapatanTertinggi
                        ) * 100
                    )
                );

            @endphp

            <div class="report-chart-row">

                <div class="report-chart-label">

                    {{ \Carbon\Carbon::parse(
                        $item->tanggal
                    )->format('d/m/Y') }}

                </div>

                <div class="report-bar-track">

                    <div class="report-bar-fill"
                         style="width: {{ $lebar }}%">

                    </div>

                </div>

                <div class="report-chart-value">

                    {{ $rupiah(
                        $item->total_pendapatan
                    ) }}

                </div>

            </div>

        @empty

            <p class="empty-state">

                Belum ada data pendapatan.

            </p>

        @endforelse

    </div>

</div>


{{-- ===================================== --}}
{{-- TABEL PENDAPATAN HARIAN              --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <h3>Rincian Pendapatan Harian</h3>

    <p class="muted">

        Daftar pendapatan berdasarkan
        tanggal pembayaran lunas.

    </p>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>

                    <th>No</th>
                    <th>Tanggal Pembayaran</th>
                    <th>Jumlah Pembayaran</th>
                    <th>Total Pendapatan</th>

                </tr>

            </thead>

            <tbody>

                @forelse($pendapatanHarian as $item)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse(
                                $item->tanggal
                            )->format('d/m/Y') }}

                        </td>

                        <td>

                            {{ $item->jumlah_transaksi }}

                        </td>

                        <td>

                            {{ $rupiah(
                                $item->total_pendapatan
                            ) }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="empty-state">

                            Tidak ada pendapatan
                            pada periode ini.

                        </td>

                    </tr>

                @endforelse

            </tbody>

            <tfoot>

                <tr class="report-table-total">

                    <td colspan="2">

                        TOTAL PENDAPATAN

                    </td>

                    <td>

                        {{ $jumlahPembayaran }}

                    </td>

                    <td>

                        {{ $rupiah($totalPendapatan) }}

                    </td>

                </tr>

            </tfoot>

        </table>

    </div>

</div>


{{-- ===================================== --}}
{{-- LAPORAN LAYANAN TERLARIS             --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <h3>10 Layanan Terlaris</h3>

    <p class="muted">

        Diurutkan berdasarkan jumlah pesanan
        dengan tagihan yang telah disetujui.

    </p>


    {{-- GRAFIK LAYANAN TERLARIS --}}

    <div class="report-chart mt-24">

        @forelse($layananTerlaris as $item)

            @php

                $lebar = max(
                    0,
                    min(
                        100,
                        (
                            $item->jumlah_pesanan /
                            $pesananTertinggi
                        ) * 100
                    )
                );

            @endphp

            <div class="report-chart-row">

                <div class="report-chart-label">

                    {{ $item->nama_layanan }}

                </div>

                <div class="report-bar-track">

                    <div class="report-bar-fill
                                report-bar-green"
                         style="width: {{ $lebar }}%">

                    </div>

                </div>

                <div class="report-chart-value">

                    {{ $item->jumlah_pesanan }}
                    pesanan

                </div>

            </div>

        @empty

            <p class="empty-state">

                Belum ada layanan yang tercatat.

            </p>

        @endforelse

    </div>


    {{-- TABEL LAYANAN TERLARIS --}}

    <div class="table-wrapper mt-24">

        <table>

            <thead>

                <tr>

                    <th>Peringkat</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Jumlah Pesanan</th>
                    <th>Total Kuantitas</th>
                    <th>Nilai Layanan</th>

                </tr>

            </thead>

            <tbody>

                @forelse($layananTerlaris as $item)

                    <tr>

                        <td>

                            <span class="rank-number">

                                {{ $loop->iteration }}

                            </span>

                        </td>

                        <td>

                            <strong>

                                {{ $item->nama_layanan }}

                            </strong>

                        </td>

                        <td>

                            {{ $item->nama_kategori }}

                        </td>

                        <td>

                            {{ $item->jumlah_pesanan }}

                        </td>

                        <td>

                            {{ number_format(
                                $item->total_jumlah,
                                2,
                                ',',
                                '.'
                            ) }}

                            {{ $item->satuan }}

                        </td>

                        <td>

                            {{ $rupiah(
                                $item->nilai_layanan
                            ) }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="empty-state">

                            Tidak ada data layanan
                            pada periode ini.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <p class="muted mt-24">

        Nilai layanan merupakan subtotal jasa laundry
        tanpa biaya antar jemput dan bukan jumlah kas
        yang sudah diterima.

    </p>

</div>


{{-- ===================================== --}}
{{-- LAPORAN DETAIL TRANSAKSI             --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <h3>Detail Transaksi Laundry</h3>

    <p class="muted">

        Seluruh transaksi berdasarkan
        filter dan tanggal pemesanan.

    </p>

    <div class="table-wrapper">

        <table class="report-transaction-table">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Kode Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total Tagihan</th>
                    <th>Status Pesanan</th>
                    <th>Pembayaran</th>
                    <th>Metode</th>

                    @unless($modeCetak)

                        <th class="no-print">

                            Aksi

                        </th>

                    @endunless

                </tr>

            </thead>

            <tbody>

                @forelse($transaksi as $item)

                    <tr>

                        {{-- NOMOR URUT --}}

                        <td>

                            {{ $modeCetak
                                ? $loop->iteration
                                : $transaksi->firstItem()
                                    + $loop->index }}

                        </td>


                        {{-- KODE PESANAN --}}

                        <td>

                            {{ $item->kode_pesanan }}

                        </td>


                        {{-- TANGGAL PESANAN --}}

                        <td>

                            {{ \Carbon\Carbon::parse(
                                $item->tanggal_pesanan
                            )->format('d/m/Y') }}

                        </td>


                        {{-- PELANGGAN --}}

                        <td>

                            {{ $item->nama_pelanggan }}

                        </td>


                        {{-- TOTAL TAGIHAN --}}

                        <td>

                            {{ $item->total_tagihan === null
                                ? '-'
                                : $rupiah(
                                    $item->total_tagihan
                                ) }}

                            @if($item->status_tagihan)

                                <p class="muted">

                                    {{ ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $item->status_tagihan
                                    )) }}

                                </p>

                            @endif

                        </td>


                        {{-- STATUS PESANAN --}}

                        <td>

                            <span class="status-badge
                                {{ $item->status_pesanan === 'selesai'
                                    ? 'badge-active' : '' }}
                                {{ $item->status_pesanan === 'dibatalkan'
                                    ? 'badge-rejected' : '' }}
                                {{ $item->status_pesanan === 'diproses'
                                    ? 'badge-processing' : '' }}">

                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $item->status_pesanan
                                )) }}

                            </span>

                        </td>


                        {{-- STATUS PEMBAYARAN --}}

                        <td>

                            <span class="status-badge
                                {{ $item->status_pembayaran === 'lunas'
                                    ? 'badge-active' : '' }}
                                {{ $item->status_pembayaran === 'ditolak'
                                    ? 'badge-rejected' : '' }}
                                {{ $item->status_pembayaran === 'menunggu_verifikasi'
                                    ? 'badge-pending' : '' }}">

                                {{ ucwords(str_replace(
                                    '_',
                                    ' ',
                                    $item->status_pembayaran
                                        ?? 'belum_bayar'
                                )) }}

                            </span>

                        </td>


                        {{-- METODE PEMBAYARAN --}}

                        <td>

                            {{ strtoupper(
                                $item->metode_pembayaran ?? '-'
                            ) }}

                        </td>


                        {{-- TOMBOL DETAIL --}}

                        @unless($modeCetak)

                            <td class="no-print">

                                <a href="{{ route(
                                    'admin.pesanan.show',
                                    $item->id
                                ) }}"
                                   class="btn btn-small btn-edit">

                                    Detail

                                </a>

                            </td>

                        @endunless

                    </tr>

                @empty

                    <tr>

                        <td colspan="{{ $modeCetak ? 8 : 9 }}"
                            class="empty-state">

                            Tidak ada transaksi
                            sesuai filter laporan.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- PAGINATION HALAMAN WEBSITE --}}

    @unless($modeCetak)

        @include('partials.pagination', [
            'paginator' => $transaksi
        ])

    @endunless

</div>
