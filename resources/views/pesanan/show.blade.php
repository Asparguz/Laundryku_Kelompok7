@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Detail Pesanan - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $admin = auth()->user()->isAdmin();
    $prefix = $admin ? 'admin' : 'pelanggan';

    $tagihan = $pesanan->tagihan;
    $antrean = $pesanan->antrean;
    $pembayaran = $tagihan?->pembayaran;

    $statusBayar = $pembayaran?->status
        ?? 'belum_bayar';
@endphp


{{-- ===================================== --}}
{{-- JUDUL HALAMAN                        --}}
{{-- ===================================== --}}

<div class="page-heading">

    <h1>Detail Pesanan</h1>

    <p class="muted">
        {{ $pesanan->kode_pesanan }}
    </p>

</div>


{{-- ===================================== --}}
{{-- T1 - INFORMASI PESANAN               --}}
{{-- ===================================== --}}

<div class="card">

    <div class="toolbar">

        <h2>Informasi Pesanan</h2>

        <span class="status-badge
            {{ $pesanan->status === 'selesai'
                ? 'badge-active' : '' }}
            {{ $pesanan->status === 'dibatalkan'
                ? 'badge-rejected' : '' }}">

            {{ ucwords(str_replace(
                '_', ' ', $pesanan->status
            )) }}

        </span>

    </div>

    <div class="detail-grid">

        <div>
            <p class="muted">Pelanggan</p>

            <strong>
                {{ $pesanan->pelanggan->user->name }}
            </strong>
        </div>

        <div>
            <p class="muted">Tanggal Pemesanan</p>

            <strong>
                {{ $pesanan->tanggal_pesanan
                    ->format('d/m/Y H:i') }}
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
            <p class="muted">Metode Pengembalian</p>

            <strong>
                {{ ucwords(str_replace(
                    '_',
                    ' ',
                    $pesanan->metode_pengembalian
                )) }}
            </strong>
        </div>

        <div>
            <p class="muted">Estimasi Selesai</p>

            <strong>
                {{ $pesanan->estimasi_selesai
                    ?->format('d/m/Y H:i')
                    ?? 'Belum ditentukan' }}
            </strong>
        </div>

        <div>
            <p class="muted">Catatan</p>

            <strong>
                {{ $pesanan->catatan ?? '-' }}
            </strong>
        </div>

    </div>

    @if($pesanan->status === 'menunggu_konfirmasi')

        <div class="action-group mt-24">

            @if($admin)

                <form method="POST"
                      action="{{ route(
                          'admin.pesanan.konfirmasi',
                          $pesanan->id
                      ) }}"
                      onsubmit="return confirm('Konfirmasi pesanan ini?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-primary">

                        {{ $pesanan->metode_penerimaan === 'jemput'
                            ? 'Konfirmasi Pesanan'
                            : 'Konfirmasi Pakaian Diterima' }}

                    </button>

                </form>

            @endif

            <form method="POST"
                  action="{{ route(
                      $prefix.'.pesanan.batal',
                      $pesanan->id
                  ) }}"
                  onsubmit="return confirm('Batalkan pesanan ini?')">

                @csrf
                @method('PATCH')

                <button type="submit"
                        class="btn btn-danger">

                    Batalkan Pesanan

                </button>

            </form>

        </div>

    @endif

</div>


{{-- ===================================== --}}
{{-- DETAIL LAYANAN                       --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <h3>Detail Layanan</h3>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>Layanan</th>
                    <th>Tarif</th>
                    <th>Jumlah Aktual</th>
                    <th>Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pesanan->detailPesanan as $item)

                    <tr>

                        <td>
                            {{ $item->nama_layanan }}
                        </td>

                        <td>

                            Rp{{ number_format(
                                $item->tarif,
                                2, ',', '.'
                            ) }}/{{ $item->satuan }}

                        </td>

                        <td>

                            {{ $item->jumlah === null
                                ? 'Belum ditimbang'
                                : $item->jumlah.' '.$item->satuan }}

                        </td>

                        <td>

                            {{ $item->subtotal === null
                                ? '-'
                                : 'Rp'.number_format(
                                    $item->subtotal,
                                    2, ',', '.'
                                ) }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="empty-state">

                            Belum ada detail layanan.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>


{{-- ===================================== --}}
{{-- T2 - INFORMASI ANTAR JEMPUT          --}}
{{-- ===================================== --}}

@if($pesanan->antarJemput->isNotEmpty())

    <div class="card mt-24">

        <h3>Informasi Antar Jemput</h3>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>Jenis</th>
                        <th>Jadwal</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($pesanan->antarJemput as $item)

                        <tr>

                            <td>

                                {{ $item->jenis === 'jemput'
                                    ? 'Penjemputan'
                                    : 'Pengantaran' }}

                            </td>

                            <td>

                                {{ $item->jadwal
                                    ->format('d/m/Y H:i') }}

                            </td>

                            <td>

                                Rp{{ number_format(
                                    $item->biaya,
                                    2, ',', '.'
                                ) }}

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
                                    $prefix.'.antar-jemput.show',
                                    $item->id
                                ) }}"
                                   class="btn btn-small btn-edit">

                                    Detail

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- RINGKASAN TRANSAKSI                  --}}
{{-- ===================================== --}}

<div class="stats-grid mt-24">

    <div class="card">

        <p class="stat-label">
            Nomor Antrean
        </p>

        <div class="stat-value">

            {{ $antrean?->nomor_antrean ?? '-' }}

        </div>

        <p class="muted">

            Diterbitkan setelah tagihan disetujui.

        </p>

    </div>

    <div class="card">

        <p class="stat-label">
            Total Tagihan
        </p>

        <div class="stat-value">

            @if($tagihan)

                Rp{{ number_format(
                    $tagihan->total_tagihan,
                    2, ',', '.'
                ) }}

            @else

                -

            @endif

        </div>

        <p class="muted">

            {{ $tagihan
                ? ucwords(str_replace(
                    '_',
                    ' ',
                    $tagihan->status
                ))
                : 'Tagihan belum diterbitkan' }}

        </p>

    </div>

    <div class="card">

        <p class="stat-label">
            Pembayaran
        </p>

        <div class="stat-value">

            {{ ucwords(str_replace(
                '_', ' ', $statusBayar
            )) }}

        </div>

    </div>

</div>


{{-- ===================================== --}}
{{-- T3 - PENIMBANGAN LAUNDRY              --}}
{{-- ===================================== --}}

@if(
    $admin &&
    $pesanan->status === 'menunggu_penimbangan'
)

    <div class="card mt-24">

        <h3>Penimbangan Laundry</h3>

        <p class="muted">

            Pakaian sudah diterima dan siap
            dilakukan penimbangan.

        </p>

        @if($tagihan?->status === 'ditolak')

            <div class="alert alert-danger mt-24">

                <strong>Tagihan Ditolak Pelanggan</strong>

                <p>

                    Alasan:
                    {{ $tagihan->catatan ?? '-' }}

                </p>

            </div>

        @endif

        <div class="mt-24">

            <a href="{{ route(
                'admin.tagihan.timbang',
                $pesanan->id
            ) }}"
               class="btn btn-primary">

                {{ $tagihan
                    ? 'Timbang Ulang Pakaian'
                    : 'Timbang Pakaian' }}

            </a>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- T3 - DETAIL DAN PERSETUJUAN TAGIHAN   --}}
{{-- ===================================== --}}

@if($tagihan)

    <div class="card mt-24">

        <h3>Tagihan Laundry</h3>

        <p class="muted">

            {{ $tagihan->kode_tagihan }}

        </p>

        <div class="price">

            Rp{{ number_format(
                $tagihan->total_tagihan,
                2, ',', '.'
            ) }}

        </div>

        <span class="status-badge
            {{ $tagihan->status === 'disetujui'
                ? 'badge-active' : '' }}
            {{ $tagihan->status === 'ditolak'
                ? 'badge-rejected' : '' }}">

            {{ ucwords(str_replace(
                '_',
                ' ',
                $tagihan->status
            )) }}

        </span>

        @if(
            !$admin &&
            $tagihan->status === 'menunggu_persetujuan'
        )

            <div class="notice-box mt-24">

                Silakan periksa hasil penimbangan
                dan konfirmasi total tagihan.

            </div>

        @endif

        <div class="mt-24">

            <a href="{{ route(
                $prefix.'.tagihan.show',
                $pesanan->id
            ) }}"
               class="btn btn-primary">

                {{ !$admin &&
                    $tagihan->status === 'menunggu_persetujuan'
                    ? 'Konfirmasi Tagihan'
                    : 'Lihat Detail Tagihan' }}

            </a>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- T4 - ANTREAN DAN PROSES LAUNDRY       --}}
{{-- ===================================== --}}

@if($antrean)

    <div class="card mt-24">

        <h3>Antrean & Proses Laundry</h3>

        <p class="muted">

            Nomor Antrean

        </p>

        <div class="price">

            {{ $antrean->nomor_antrean }}

        </div>

        <span class="status-badge
            {{ $antrean->status === 'selesai'
                ? 'badge-active' : '' }}
            {{ $antrean->status === 'diproses'
                ? 'badge-processing' : '' }}
            {{ $antrean->status === 'dibatalkan'
                ? 'badge-rejected' : '' }}">

            {{ ucfirst($antrean->status) }}

        </span>

        <div class="detail-grid mt-24">

            <div>

                <p class="muted">

                    Waktu Masuk Antrean

                </p>

                <strong>

                    {{ $antrean->waktu_masuk
                        ?->format('d/m/Y H:i') ?? '-' }}

                </strong>

            </div>

            <div>

                <p class="muted">

                    Waktu Mulai Pengerjaan

                </p>

                <strong>

                    {{ $antrean->waktu_mulai
                        ?->format('d/m/Y H:i') ?? '-' }}

                </strong>

            </div>

            <div>

                <p class="muted">

                    Waktu Selesai Pengerjaan

                </p>

                <strong>

                    {{ $antrean->waktu_selesai
                        ?->format('d/m/Y H:i') ?? '-' }}

                </strong>

            </div>

        </div>

        <div class="mt-24">

            <a href="{{ route(
                $prefix.'.antrean.show',
                $antrean->id
            ) }}"
               class="btn btn-primary">

                {{ $admin
                    ? 'Kelola Pengerjaan'
                    : 'Lihat Progres Laundry' }}

            </a>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- T5 - PEMBAYARAN LAUNDRY               --}}
{{-- ===================================== --}}

@if($tagihan?->status === 'disetujui')

    <div class="card mt-24">

        <h3>Pembayaran Laundry</h3>

        <p class="muted">

            Total Pembayaran

        </p>

        <div class="price">

            Rp{{ number_format(
                $tagihan->total_tagihan,
                2, ',', '.'
            ) }}

        </div>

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

        @if($pembayaran)

            <div class="detail-grid mt-24">

                <div>

                    <p class="muted">

                        Kode Pembayaran

                    </p>

                    <strong>

                        {{ $pembayaran->kode_pembayaran }}

                    </strong>

                </div>

                <div>

                    <p class="muted">

                        Metode Pembayaran

                    </p>

                    <strong>

                        {{ strtoupper(
                            $pembayaran->metode_pembayaran
                        ) }}

                    </strong>

                </div>

                <div>

                    <p class="muted">

                        Tanggal Pembayaran

                    </p>

                    <strong>

                        {{ $pembayaran->tanggal_pembayaran
                            ?->format('d/m/Y H:i') ?? '-' }}

                    </strong>

                </div>

            </div>

        @endif

        <div class="mt-24">

            <a href="{{ route(
                $prefix.'.pembayaran.show',
                $pesanan->id
            ) }}"
               class="btn btn-primary">

                @if($admin)

                    Kelola Pembayaran

                @elseif(in_array($statusBayar, [
                    'belum_bayar',
                    'ditolak'
                ]) && in_array($pesanan->status, [
                    'dalam_antrean',
                    'diproses',
                    'siap_diserahkan'
                ]))

                    Bayar Sekarang

                @else

                    Lihat Pembayaran

                @endif

            </a>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- PENYELESAIAN DAN PENYERAHAN PESANAN   --}}
{{-- ===================================== --}}

@if($pesanan->status === 'siap_diserahkan')

    <div class="card mt-24">

        <h3>Laundry Siap Diserahkan</h3>

        @if($statusBayar !== 'lunas')

            <div class="notice-box mt-24">

                <strong>

                    Pembayaran Belum Lunas

                </strong>

                <p>

                    Pesanan hanya dapat diselesaikan
                    setelah pembayaran dikonfirmasi.

                </p>

            </div>

        @else

            <div class="alert alert-success mt-24">

                Pembayaran sudah lunas.

            </div>

        @endif

        {{-- PENGAMBILAN LANGSUNG --}}

        @if(
            $pesanan->metode_pengembalian ===
                'ambil_sendiri'
        )

            <p class="muted mt-24">

                Pakaian siap diambil di outlet
                LaundryKu.

            </p>

            @if(
                $admin &&
                $statusBayar === 'lunas'
            )

                <form method="POST"
                      action="{{ route(
                          'admin.pesanan.selesai',
                          $pesanan->id
                      ) }}"
                      class="mt-24"
                      onsubmit="return confirm('Pakaian sudah diserahkan kepada pelanggan?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn btn-success">

                        Selesaikan Pesanan

                    </button>

                </form>

            @endif

        {{-- PENGANTARAN KE RUMAH --}}

        @else

            <p class="muted mt-24">

                Pakaian akan dikembalikan melalui
                layanan pengantaran.

            </p>

            @if($pesanan->pengantaran)

                <a href="{{ route(
                    $prefix.'.antar-jemput.show',
                    $pesanan->pengantaran->id
                ) }}"
                   class="btn btn-primary mt-24">

                    {{ $admin
                        ? 'Kelola Pengantaran'
                        : 'Lihat Pengantaran' }}

                </a>

            @endif

        @endif

    </div>

@endif


{{-- ===================================== --}}
{{-- PESANAN BERHASIL DISELESAIKAN         --}}
{{-- ===================================== --}}

@if($pesanan->status === 'selesai')

    <div class="card mt-24 payment-success">

        <div class="success-symbol">

            &#10003;

        </div>

        <h2>Pesanan Selesai</h2>

        <p class="muted">

            Seluruh proses laundry telah selesai.

            Terima kasih telah menggunakan
            layanan LaundryKu.

        </p>

        <p class="mt-24">

            <strong>Tanggal Selesai:</strong>

            {{ $pesanan->tanggal_selesai
                ?->format('d/m/Y H:i') ?? '-' }}

        </p>

        @if($statusBayar === 'lunas')

            <div class="mt-24">

                <a href="{{ route(
                    $prefix.'.pembayaran.show',
                    $pesanan->id
                ) }}"
                   class="btn btn-outline">

                    Lihat Bukti Pembayaran

                </a>

            </div>

        @endif

    </div>

@endif


{{-- ===================================== --}}
{{-- PESANAN DIBATALKAN                   --}}
{{-- ===================================== --}}

@if($pesanan->status === 'dibatalkan')

    <div class="card mt-24">

        <div class="alert alert-danger">

            <h3>Pesanan Dibatalkan</h3>

            <p>

                Pesanan ini telah dibatalkan
                dan tidak dapat dilanjutkan.

            </p>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- TRACKING DAN RIWAYAT STATUS LAUNDRY   --}}
{{-- ===================================== --}}

<div class="card mt-24">

    <h3>Tracking Laundry</h3>

    <p class="muted">

        Riwayat perkembangan pesanan laundry.

    </p>

    <div class="timeline mt-24">

        @forelse($pesanan->riwayatStatus as $item)

            <div class="timeline-item">

                <div class="timeline-dot"></div>

                <div class="timeline-content">

                    <strong>

                        {{ ucwords(str_replace(
                            '_',
                            ' ',
                            $item->status_baru
                        )) }}

                    </strong>

                    <p class="muted">

                        {{ $item->waktu_perubahan
                            ->format('d/m/Y H:i') }}

                    </p>

                    <p>

                        {{ $item->catatan ?? '-' }}

                    </p>

                </div>

            </div>

        @empty

            <p class="muted">

                Belum ada riwayat status.

            </p>

        @endforelse

    </div>

</div>


{{-- ===================================== --}}
{{-- TOMBOL NAVIGASI                      --}}
{{-- ===================================== --}}

<div class="action-group mt-24">

    <a href="{{ route(
        $prefix.'.pesanan.index'
    ) }}"
       class="btn btn-outline">

        Kembali ke Daftar Pesanan

    </a>

    <a href="{{ route(
        $prefix.'.dashboard'
    ) }}"
       class="btn btn-outline">

        Kembali ke Dashboard

    </a>

</div>

@endsection
