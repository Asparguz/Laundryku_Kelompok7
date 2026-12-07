@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Detail Tagihan - LaundryKu')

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

    <h1>Detail Tagihan</h1>

    <p class="muted">
        {{ $tagihan->kode_tagihan }}
    </p>

</div>


{{-- ===================================== --}}
{{-- INFORMASI TAGIHAN                    --}}
{{-- ===================================== --}}

<div class="card">

    <div class="invoice-header">

        <div>

            <h2 class="invoice-logo">
                LaundryKu.
            </h2>

            <p class="muted">
                Tagihan Layanan Laundry
            </p>

        </div>

        <div class="invoice-number">

            <h3>INVOICE</h3>

            <p>
                {{ $tagihan->kode_tagihan }}
            </p>

            <span class="status-badge
                {{ $tagihan->status === 'disetujui'
                    ? 'badge-active' : '' }}
                {{ $tagihan->status === 'ditolak'
                    ? 'badge-rejected' : '' }}
                {{ $tagihan->status === 'menunggu_persetujuan'
                    ? 'badge-pending' : '' }}">

                {{ ucwords(str_replace(
                    '_', ' ', $tagihan->status
                )) }}

            </span>

        </div>

    </div>

    <div class="detail-grid mt-24">

        <div>

            <p class="muted">
                Nama Pelanggan
            </p>

            <strong>
                {{ $pesanan->pelanggan->user->name }}
            </strong>

        </div>

        <div>

            <p class="muted">
                Tanggal Tagihan
            </p>

            <strong>
                {{ $tagihan->tanggal_tagihan
                    ->format('d/m/Y H:i') }}
            </strong>

        </div>

        <div>

            <p class="muted">
                Kode Pesanan
            </p>

            <strong>
                {{ $pesanan->kode_pesanan }}
            </strong>

        </div>

        <div>

            <p class="muted">
                Status Pembayaran
            </p>

            <strong>

                {{ ucwords(str_replace(
                    '_', ' ', $statusBayar
                )) }}

            </strong>

        </div>

        <div>

            <p class="muted">
                Metode Penerimaan
            </p>

            <strong>

                {{ ucwords(str_replace(
                    '_',
                    ' ',
                    $pesanan->metode_penerimaan
                )) }}

            </strong>

        </div>

        <div>

            <p class="muted">
                Metode Pengembalian
            </p>

            <strong>

                {{ ucwords(str_replace(
                    '_',
                    ' ',
                    $pesanan->metode_pengembalian
                )) }}

            </strong>

        </div>

    </div>


    {{-- DETAIL HASIL PENIMBANGAN --}}

    <div class="table-wrapper mt-24">

        <table>

            <thead>

                <tr>
                    <th>No</th>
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
                            {{ $loop->iteration }}
                        </td>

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

                            {{ $item->jumlah }}
                            {{ $item->satuan }}

                        </td>

                        <td>

                            Rp{{ number_format(
                                $item->subtotal ?? 0,
                                2, ',', '.'
                            ) }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="empty-state">

                            Belum ada detail layanan.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- RINGKASAN PERHITUNGAN TAGIHAN --}}

    <div class="invoice-summary mt-24">

        <div class="summary-row">

            <span>Subtotal Layanan</span>

            <strong>

                Rp{{ number_format(
                    $tagihan->subtotal_layanan,
                    2, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="summary-row">

            <span>Biaya Penjemputan</span>

            <strong>

                Rp{{ number_format(
                    $tagihan->biaya_jemput,
                    2, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="summary-row">

            <span>Biaya Pengantaran</span>

            <strong>

                Rp{{ number_format(
                    $tagihan->biaya_antar,
                    2, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="summary-row summary-total">

            <strong>Total Tagihan</strong>

            <strong>

                Rp{{ number_format(
                    $tagihan->total_tagihan,
                    2, ',', '.'
                ) }}

            </strong>

        </div>

    </div>

    @if($tagihan->catatan)

        <div class="notice-box mt-24">

            <strong>

                {{ $tagihan->status === 'ditolak'
                    ? 'Alasan Penolakan'
                    : 'Catatan Tagihan' }}

            </strong>

            <p>
                {{ $tagihan->catatan }}
            </p>

        </div>

    @endif

</div>


{{-- ===================================== --}}
{{-- PERSETUJUAN TAGIHAN PELANGGAN        --}}
{{-- ===================================== --}}

@if(
    !$admin &&
    $tagihan->status === 'menunggu_persetujuan' &&
    $pesanan->status === 'menunggu_persetujuan'
)

    <div class="card mt-24">

        <h3>Konfirmasi Tagihan</h3>

        <p class="muted">

            Pastikan hasil penimbangan dan
            total biaya sudah sesuai sebelum
            menyetujui tagihan.

        </p>

        <div class="notice-box mt-24">

            Setelah tagihan disetujui,
            sistem akan menerbitkan nomor
            antrean laundry secara otomatis.

        </div>

        <form method="POST"
              action="{{ route(
                  'pelanggan.tagihan.konfirmasi',
                  $pesanan->id
              ) }}"
              class="mt-24"
              onsubmit="return confirm('Setujui tagihan dan masuk antrean?')">

            @csrf
            @method('PATCH')

            <input type="hidden"
                   name="aksi"
                   value="setuju">

            <button type="submit"
                    class="btn btn-success">

                Setujui Tagihan

            </button>

        </form>


        {{-- FORM PENOLAKAN TAGIHAN --}}

        <details class="mt-24">

            <summary class="reject-link">

                Tolak Tagihan

            </summary>

            <form method="POST"
                  action="{{ route(
                      'pelanggan.tagihan.konfirmasi',
                      $pesanan->id
                  ) }}"
                  onsubmit="return confirm('Tolak tagihan ini?')">

                @csrf
                @method('PATCH')

                <input type="hidden"
                       name="aksi"
                       value="tolak">

                <div class="form-group">

                    <label>
                        Alasan Penolakan
                    </label>

                    <textarea name="alasan"
                              class="form-control"
                              rows="4"
                              maxlength="1000"
                              placeholder="Jelaskan alasan penolakan tagihan."
                              required>{{ old('alasan') }}</textarea>

                    @error('alasan')

                        <p class="error-text">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                <div class="form-submit">

                    <button type="submit"
                            class="btn btn-danger">

                        Kirim Penolakan

                    </button>

                </div>

            </form>

        </details>

    </div>

@endif


{{-- ===================================== --}}
{{-- ADMIN MENUNGGU PERSETUJUAN           --}}
{{-- ===================================== --}}

@if(
    $admin &&
    $tagihan->status === 'menunggu_persetujuan'
)

    <div class="card mt-24">

        <h3>Menunggu Persetujuan Pelanggan</h3>

        <div class="notice-box mt-24">

            Tagihan telah diterbitkan.

            Pelanggan harus menyetujui tagihan
            sebelum laundry masuk ke antrean
            pengerjaan.

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- TAGIHAN DITOLAK                      --}}
{{-- ===================================== --}}

@if($tagihan->status === 'ditolak')

    <div class="card mt-24">

        <h3>Tagihan Ditolak</h3>

        <div class="alert alert-danger mt-24">

            <strong>
                Tagihan membutuhkan pemeriksaan ulang.
            </strong>

            <p>

                Alasan:
                {{ $tagihan->catatan ?? '-' }}

            </p>

        </div>

        @if(
            $admin &&
            $pesanan->status === 'menunggu_penimbangan'
        )

            <div class="mt-24">

                <a href="{{ route(
                    'admin.tagihan.timbang',
                    $pesanan->id
                ) }}"
                   class="btn btn-primary">

                    Perbaiki Penimbangan

                </a>

            </div>

        @else

            <p class="muted mt-24">

                Admin akan melakukan pemeriksaan
                dan menerbitkan kembali tagihan.

            </p>

        @endif

    </div>

@endif


{{-- ===================================== --}}
{{-- T4 - NOMOR ANTREAN LAUNDRY           --}}
{{-- ===================================== --}}

@if(
    $tagihan->status === 'disetujui' &&
    $antrean
)

    <div class="card mt-24 queue-ticket">

        <span class="status-badge badge-active">

            Tagihan Disetujui

        </span>

        <p class="muted mt-24">

            Nomor Antrean Laundry

        </p>

        <div class="queue-number">

            A-{{ str_pad(
                $antrean->urutan,
                3,
                '0',
                STR_PAD_LEFT
            ) }}

        </div>

        <p>
            {{ $antrean->nomor_antrean }}
        </p>

        <p class="muted">

            Tanggal Antrean:

            {{ $antrean->tanggal_antrean
                ->format('d/m/Y') }}

        </p>

        <div class="mt-24">

            <strong>Status Antrean</strong>

            <p>

                <span class="status-badge
                    {{ $antrean->status === 'selesai'
                        ? 'badge-active' : '' }}
                    {{ $antrean->status === 'diproses'
                        ? 'badge-processing' : '' }}">

                    {{ ucwords(str_replace(
                        '_',
                        ' ',
                        $antrean->status
                    )) }}

                </span>

            </p>

        </div>

        <div class="mt-24">

            <strong>Estimasi Selesai</strong>

            <p>

                {{ $pesanan->estimasi_selesai
                    ?->format('d/m/Y H:i')
                    ?? 'Belum ditentukan' }}

            </p>

        </div>

        <div class="action-group mt-24"
             style="justify-content:center">

            <a href="{{ route(
                $prefix.'.antrean.show',
                $antrean->id
            ) }}"
               class="btn btn-primary">

                {{ $admin
                    ? 'Kelola Antrean'
                    : 'Lihat Antrean Saya' }}

            </a>

            <a href="{{ route(
                $prefix.'.pesanan.show',
                $pesanan->id
            ) }}"
               class="btn btn-outline">

                Lihat Tracking

            </a>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- T5 - INTEGRASI PEMBAYARAN            --}}
{{-- TAHAP 40 NOMOR 20                    --}}
{{-- ===================================== --}}

@if($tagihan->status === 'disetujui')

    <div class="card mt-24">

        <h3>Pembayaran Tagihan</h3>

        <p class="muted">

            Tagihan telah disetujui dan
            dapat dilanjutkan ke pembayaran.

        </p>

        <div class="payment-total">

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
                '_', ' ', $statusBayar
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
                            ?->format('d/m/Y H:i')
                            ?? '-' }}

                    </strong>

                </div>

            </div>

        @endif

        @if($statusBayar === 'lunas')

            <div class="alert alert-success mt-24">

                Pembayaran telah dikonfirmasi
                dan dinyatakan lunas.

            </div>

        @elseif($statusBayar === 'menunggu_verifikasi')

            <div class="notice-box mt-24">

                Bukti pembayaran sedang
                diperiksa oleh Admin.

            </div>

        @elseif($statusBayar === 'ditolak')

            <div class="alert alert-danger mt-24">

                Pembayaran ditolak.

                Silakan periksa detail pembayaran.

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

                @elseif(
                    in_array($statusBayar, [
                        'belum_bayar',
                        'ditolak'
                    ]) &&
                    in_array($pesanan->status, [
                        'dalam_antrean',
                        'diproses',
                        'siap_diserahkan'
                    ])
                )

                    Bayar Sekarang

                @else

                    Lihat Pembayaran

                @endif

            </a>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- TOMBOL CETAK DAN NAVIGASI            --}}
{{-- ===================================== --}}

<div class="action-group mt-24 no-print">

    <a href="{{ route(
        $prefix.'.tagihan.index'
    ) }}"
       class="btn btn-outline">

        Kembali

    </a>

    <a href="{{ route(
        $prefix.'.pesanan.show',
        $pesanan->id
    ) }}"
       class="btn btn-outline">

        Lihat Pesanan

    </a>

    <button type="button"
            class="btn btn-primary"
            onclick="window.print()">

        Cetak Tagihan

    </button>

</div>

@endsection
