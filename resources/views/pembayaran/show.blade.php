@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Detail Pembayaran - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $admin = auth()->user()->isAdmin();
    $prefix = $admin ? 'admin' : 'pelanggan';

    $tagihan = $pesanan->tagihan;
    $pembayaran = $tagihan->pembayaran;

    $status = $pembayaran?->status ?? 'belum_bayar';

    $bolehBayar = in_array($pesanan->status, [
        'dalam_antrean',
        'diproses',
        'siap_diserahkan'
    ]) && in_array($status, [
        'belum_bayar',
        'ditolak'
    ]);

    $totalRupiah = 'Rp'.number_format(
        $tagihan->total_tagihan,
        2, ',', '.'
    );

    $namaMetode = [
        'transfer' => 'Transfer Bank',
        'qris' => 'QRIS',
        'tunai' => 'Tunai'
    ];
@endphp


{{-- ===================================== --}}
{{-- INFORMASI PEMBAYARAN                  --}}
{{-- ===================================== --}}

<div class="page-heading">
    <h1>Detail Pembayaran</h1>
    <p class="muted">{{ $tagihan->kode_tagihan }}</p>
</div>

<div class="card payment-summary">

    <div class="toolbar">

        <h3>Informasi Pembayaran</h3>

        <span class="status-badge
            {{ $status === 'lunas' ? 'badge-active' : '' }}
            {{ $status === 'ditolak' ? 'badge-rejected' : '' }}
            {{ $status === 'menunggu_verifikasi' ? 'badge-pending' : '' }}">

            {{ ucwords(str_replace('_', ' ', $status)) }}

        </span>

    </div>

    <p class="muted">Total Tagihan</p>

    <div class="payment-total">
        {{ $totalRupiah }}
    </div>

    <div class="detail-grid mt-24">

        <div>
            <p class="muted">Nama Pelanggan</p>
            <strong>{{ $pesanan->pelanggan->user->name }}</strong>
        </div>

        <div>
            <p class="muted">Kode Pesanan</p>
            <strong>{{ $pesanan->kode_pesanan }}</strong>
        </div>

        <div>
            <p class="muted">Kode Pembayaran</p>
            <strong>{{ $pembayaran?->kode_pembayaran ?? '-' }}</strong>
        </div>

        <div>
            <p class="muted">Metode Pembayaran</p>

            <strong>
                {{ $pembayaran
                    ? ($namaMetode[$pembayaran->metode_pembayaran]
                        ?? strtoupper($pembayaran->metode_pembayaran))
                    : 'Belum dipilih' }}
            </strong>
        </div>

        <div>
            <p class="muted">Tanggal Pembayaran</p>

            <strong>
                {{ $pembayaran?->tanggal_pembayaran
                    ?->format('d/m/Y H:i') ?? '-' }}
            </strong>
        </div>

        <div>
            <p class="muted">Tanggal Verifikasi</p>

            <strong>
                {{ $pembayaran?->tanggal_konfirmasi
                    ?->format('d/m/Y H:i') ?? '-' }}
            </strong>
        </div>

    </div>

    @if($pembayaran?->catatan)

        <div class="notice-box mt-24">

            <strong>
                {{ $status === 'ditolak'
                    ? 'Alasan Penolakan'
                    : 'Catatan Pembayaran' }}
            </strong>

            <p>{{ $pembayaran->catatan }}</p>

        </div>

    @endif

    @if($pembayaran?->bukti_pembayaran)

        <div class="mt-24">

            <a href="{{ route(
                $prefix.'.pembayaran.bukti',
                $pembayaran->id
            ) }}"
               class="btn btn-outline">

                Unduh Bukti Pembayaran

            </a>

        </div>

    @endif

</div>


{{-- ===================================== --}}
{{-- FORM PEMBAYARAN PELANGGAN             --}}
{{-- ===================================== --}}

@if(!$admin && $bolehBayar)

    <div class="card mt-24 form-card">

        <h3>
            {{ $status === 'ditolak'
                ? 'Ajukan Ulang Pembayaran'
                : 'Lakukan Pembayaran' }}
        </h3>

        <p class="muted">
            Pilih metode pembayaran yang kamu inginkan.
        </p>

        <div class="demo-notice">

            SIMULASI UAS — QRIS dan rekening bank
            hanya contoh. Jangan melakukan transfer
            atau pembayaran nyata.

        </div>

        <form method="POST"
              id="formPembayaran"
              action="{{ route(
                  'pelanggan.pembayaran.store',
                  $pesanan->id
              ) }}"
              enctype="multipart/form-data">

            @csrf

            {{-- PILIHAN METODE --}}

            <div class="form-group">

                <label>Pilih Metode Pembayaran</label>

                <div class="payment-option-grid">

                    <label class="payment-option">

                        <input type="radio"
                               name="metode_pembayaran"
                               value="transfer"
                               @checked(old('metode_pembayaran') === 'transfer')
                               required>

                        <div>
                            <strong>Transfer Bank</strong>
                            <p class="muted">
                                Transfer melalui rekening bank.
                            </p>
                        </div>

                    </label>

                    <label class="payment-option">

                        <input type="radio"
                               name="metode_pembayaran"
                               value="qris"
                               @checked(old('metode_pembayaran') === 'qris')
                               required>

                        <div>
                            <strong>QRIS</strong>
                            <p class="muted">
                                Pembayaran melalui QR Code.
                            </p>
                        </div>

                    </label>

                    <label class="payment-option">

                        <input type="radio"
                               name="metode_pembayaran"
                               value="tunai"
                               @checked(old('metode_pembayaran') === 'tunai')
                               required>

                        <div>
                            <strong>Tunai</strong>
                            <p class="muted">
                                Bayar langsung kepada petugas.
                            </p>
                        </div>

                    </label>

                </div>

                @error('metode_pembayaran')
                    <p class="error-text">{{ $message }}</p>
                @enderror

            </div>


            {{-- ================================= --}}
            {{-- TRANSFER BANK                     --}}
            {{-- ================================= --}}

            <div id="infoTransfer"
                 class="payment-method-card"
                 hidden>

                <div class="payment-bank-header">

                    <h2>BCA</h2>

                    <span>Transfer Bank — Demo</span>

                </div>

                <div class="payment-bank-body">

                    <p class="muted">
                        Nomor Rekening Simulasi
                    </p>

                    <div class="rekening-number">
                        0000000000
                    </div>

                    <button type="button"
                            id="salinRekening"
                            class="btn btn-small btn-outline">

                        Salin Nomor Rekening

                    </button>

                    <div class="mt-24">

                        <p class="muted">Atas Nama</p>

                        <strong>
                            LAUNDRYKU — DEMO
                        </strong>

                    </div>

                    <div class="mt-24">

                        <p class="muted">Total Transfer</p>

                        <div class="payment-total">
                            {{ $totalRupiah }}
                        </div>

                    </div>

                </div>

                <div class="payment-instructions">

                    <h4>Simulasi Cara Pembayaran</h4>

                    <ol>
                        <li>Pilih metode Transfer Bank.</li>
                        <li>Periksa nominal tagihan.</li>
                        <li>Siapkan bukti pembayaran simulasi.</li>
                        <li>Unggah bukti pembayaran.</li>
                        <li>Tunggu verifikasi Admin.</li>
                    </ol>

                    <p class="qris-disclaimer">
                        Nomor rekening ini hanya data dummy,
                        bukan rekening pembayaran asli.
                    </p>

                </div>

            </div>


            {{-- ================================= --}}
            {{-- PEMBAYARAN QRIS                   --}}
            {{-- ================================= --}}

            <div id="infoQris"
                 class="payment-method-card"
                 hidden>

                <div class="qris-header">

                    <h2>QRIS</h2>

                    <p>Pembayaran Digital — Simulasi</p>

                </div>

                <div class="qris-body">

                    <h2 class="qris-merchant">
                        LaundryKu.
                    </h2>

                    <p class="muted">
                        Merchant Simulasi
                    </p>

                    <div class="qris-image">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 240 240"
                             width="220"
                             height="220"
                             role="img"
                             aria-label="Ilustrasi QRIS demo, bukan kode pembayaran">

                            <defs>

                                <pattern id="polaQrisDemo"
                                         width="28"
                                         height="28"
                                         patternUnits="userSpaceOnUse">

                                    <rect width="28"
                                          height="28"
                                          fill="white"/>

                                    <rect width="14"
                                          height="14"
                                          fill="black"/>

                                    <rect x="14"
                                          y="14"
                                          width="7"
                                          height="14"
                                          fill="black"/>

                                    <rect x="21"
                                          y="7"
                                          width="7"
                                          height="7"
                                          fill="black"/>

                                </pattern>

                            </defs>

                            <rect width="240"
                                  height="240"
                                  fill="white"/>

                            <rect x="15"
                                  y="15"
                                  width="210"
                                  height="210"
                                  fill="url(#polaQrisDemo)"/>

                            <g fill="black"
                               stroke="white"
                               stroke-width="6">

                                <rect x="15" y="15"
                                      width="65" height="65"/>

                                <rect x="160" y="15"
                                      width="65" height="65"/>

                                <rect x="15" y="160"
                                      width="65" height="65"/>

                            </g>

                            <g fill="white">

                                <rect x="29" y="29"
                                      width="37" height="37"/>

                                <rect x="174" y="29"
                                      width="37" height="37"/>

                                <rect x="29" y="174"
                                      width="37" height="37"/>

                            </g>

                            <g fill="black">

                                <rect x="39" y="39"
                                      width="17" height="17"/>

                                <rect x="184" y="39"
                                      width="17" height="17"/>

                                <rect x="39" y="184"
                                      width="17" height="17"/>

                            </g>

                            <rect x="20"
                                  y="96"
                                  width="200"
                                  height="48"
                                  fill="white"
                                  stroke="black"/>

                            <text x="120"
                                  y="116"
                                  text-anchor="middle"
                                  font-size="19"
                                  font-weight="bold"
                                  fill="black">

                                DEMO QRIS

                            </text>

                            <text x="120"
                                  y="134"
                                  text-anchor="middle"
                                  font-size="10"
                                  fill="black">

                                BUKAN KODE PEMBAYARAN

                            </text>

                        </svg>

                    </div>

                    <p class="muted">
                        Total Pembayaran
                    </p>

                    <div class="payment-total">
                        {{ $totalRupiah }}
                    </div>

                    <div class="qris-disclaimer">

                        Kode QR ini hanya ilustrasi UAS
                        dan tidak dapat digunakan untuk
                        pembayaran nyata.

                    </div>

                </div>

                <div class="payment-instructions">

                    <h4>Simulasi Cara Pembayaran</h4>

                    <ol>
                        <li>Pilih metode QRIS.</li>
                        <li>Periksa nominal pembayaran.</li>
                        <li>Siapkan bukti pembayaran simulasi.</li>
                        <li>Unggah bukti pembayaran.</li>
                        <li>Tunggu verifikasi Admin.</li>
                    </ol>

                </div>

            </div>


            {{-- ================================= --}}
            {{-- PEMBAYARAN TUNAI PELANGGAN         --}}
            {{-- ================================= --}}

            <div id="infoTunai"
                 class="cash-instruction mt-24"
                 hidden>

                <h3>Pembayaran Tunai</h3>

                <p>
                    Kamu dapat melakukan pembayaran
                    langsung kepada Admin atau
                    petugas LaundryKu.
                </p>

                <div class="mt-24">

                    <p class="muted">
                        Total yang Harus Dibayar
                    </p>

                    <div class="payment-total">
                        {{ $totalRupiah }}
                    </div>

                </div>

                <ul>
                    <li>Bayar langsung kepada petugas laundry.</li>
                    <li>Tidak perlu mengunggah bukti pembayaran.</li>
                    <li>Admin akan mencatat uang yang diterima.</li>
                    <li>Status berubah menjadi lunas setelah dikonfirmasi.</li>
                </ul>

                <span class="status-badge badge-active">
                    Pembayaran Langsung
                </span>

                <div class="mt-24">

                    <a href="{{ route(
                        'pelanggan.pembayaran.index'
                    ) }}"
                       class="btn btn-outline btn-block">

                        Kembali ke Daftar Pembayaran

                    </a>

                </div>

            </div>


            {{-- ================================= --}}
            {{-- FORM BUKTI PEMBAYARAN              --}}
            {{-- ================================= --}}

            <div id="formNontunai" hidden>

                <div class="form-group">

                    <label>Bukti Pembayaran</label>

                    <div class="upload-box">

                        <input type="file"
                               name="bukti_pembayaran"
                               id="buktiPembayaran"
                               accept="image/jpeg,image/png"
                               class="form-control"
                               disabled>

                        <p class="muted mt-12">
                            Format JPG, JPEG, atau PNG.
                            Maksimal 2 MB.
                        </p>

                        <img id="previewBukti"
                             class="proof-preview"
                             alt="Preview bukti pembayaran"
                             hidden>

                    </div>

                    @error('bukti_pembayaran')
                        <p class="error-text">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-group">

                    <label>Catatan (Opsional)</label>

                    <textarea name="catatan"
                              id="catatanPembayaran"
                              class="form-control"
                              rows="3"
                              placeholder="Contoh: pembayaran simulasi atas nama Budi."
                              disabled>{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <p class="error-text">{{ $message }}</p>
                    @enderror

                </div>

                <div class="form-submit">

                    <button type="submit"
                            id="tombolBayar"
                            class="btn btn-primary btn-block"
                            disabled>

                        Kirim Bukti Pembayaran

                    </button>

                </div>

            </div>

        </form>

    </div>


    {{-- JAVASCRIPT PEMBAYARAN PELANGGAN --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const pilihanMetode = document.querySelectorAll(
                '#formPembayaran input[name="metode_pembayaran"]'
            );

            const infoTransfer = document.getElementById('infoTransfer');
            const infoQris = document.getElementById('infoQris');
            const infoTunai = document.getElementById('infoTunai');

            const formNontunai = document.getElementById('formNontunai');
            const inputBukti = document.getElementById('buktiPembayaran');
            const catatan = document.getElementById('catatanPembayaran');
            const tombolBayar = document.getElementById('tombolBayar');

            const formPembayaran = document.getElementById('formPembayaran');

            function ambilMetode() {

                const dipilih = document.querySelector(
                    '#formPembayaran input[name="metode_pembayaran"]:checked'
                );

                return dipilih ? dipilih.value : '';
            }

            function tampilkanMetode() {

                const metode = ambilMetode();

                infoTransfer.hidden = metode !== 'transfer';
                infoQris.hidden = metode !== 'qris';
                infoTunai.hidden = metode !== 'tunai';

                const nontunai =
                    metode === 'transfer' || metode === 'qris';

                formNontunai.hidden = !nontunai;

                inputBukti.disabled = !nontunai;
                inputBukti.required = nontunai;

                catatan.disabled = !nontunai;
                tombolBayar.disabled = !nontunai;

                tombolBayar.textContent = metode === 'qris'
                    ? 'Kirim Bukti Pembayaran QRIS'
                    : 'Kirim Bukti Transfer';

            }

            pilihanMetode.forEach(function (input) {

                input.addEventListener(
                    'change',
                    tampilkanMetode
                );

            });

            tampilkanMetode();


            // Mencegah pengiriman pembayaran tunai
            // melalui form pembayaran nontunai.

            formPembayaran.addEventListener(
                'submit',
                function (event) {

                    const metode = ambilMetode();

                    if (!['transfer', 'qris'].includes(metode)) {

                        event.preventDefault();

                        alert(
                            'Pembayaran tunai dicatat langsung oleh Admin.'
                        );

                    }

                }
            );


            // SALIN NOMOR REKENING

            const tombolSalin = document.getElementById(
                'salinRekening'
            );

            tombolSalin.addEventListener(
                'click',
                async function () {

                    try {

                        await navigator.clipboard.writeText(
                            '0000000000'
                        );

                        tombolSalin.textContent = 'Berhasil Disalin';

                        setTimeout(function () {

                            tombolSalin.textContent =
                                'Salin Nomor Rekening';

                        }, 2000);

                    } catch (error) {

                        alert(
                            'Nomor rekening simulasi: 0000000000'
                        );

                    }

                }
            );


            // PREVIEW BUKTI PEMBAYARAN

            const preview = document.getElementById('previewBukti');

            let previewUrl = null;

            inputBukti.addEventListener('change', function () {

                if (previewUrl) {

                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;

                }

                preview.hidden = true;
                preview.removeAttribute('src');

                const file = this.files[0];

                if (!file) {
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {

                    alert('Ukuran file maksimal 2 MB.');

                    this.value = '';

                    return;
                }

                if (!['image/jpeg', 'image/png'].includes(file.type)) {

                    alert('Format file harus JPG, JPEG, atau PNG.');

                    this.value = '';

                    return;
                }

                previewUrl = URL.createObjectURL(file);

                preview.src = previewUrl;
                preview.hidden = false;

            });

        });

    </script>

@endif


{{-- ===================================== --}}
{{-- PEMBAYARAN TUNAI ADMIN                --}}
{{-- ===================================== --}}

@if($admin && $bolehBayar)

    <div class="card mt-24 form-card">

        <div class="toolbar">

            <div>

                <h3>Terima Pembayaran Tunai</h3>

                <p class="muted">
                    Kasir LaundryKu
                </p>

            </div>

            <span class="status-badge badge-processing">
                Tunai
            </span>

        </div>

        <p class="muted">
            Masukkan jumlah uang yang diterima
            secara langsung dari pelanggan.
        </p>

        <div class="cash-instruction mt-24">

            <p class="muted">Total Tagihan</p>

            <div class="payment-total">
                {{ $totalRupiah }}
            </div>

        </div>

        <form method="POST"
              action="{{ route(
                  'admin.pembayaran.tunai',
                  $pesanan->id
              ) }}"
              onsubmit="return confirm('Pastikan uang sudah diterima. Lanjutkan pembayaran?')">

            @csrf

            <div class="form-group">

                <label>Uang Diterima (Rp)</label>

                <input type="number"
                       name="uang_diterima"
                       id="uangDiterima"
                       class="form-control"
                       min="{{ $tagihan->total_tagihan }}"
                       step="0.01"
                       data-total="{{ $tagihan->total_tagihan }}"
                       value="{{ old('uang_diterima') }}"
                       placeholder="Contoh: 50000"
                       required>

                @error('uang_diterima')
                    <p class="error-text">{{ $message }}</p>
                @enderror

            </div>

            <div class="mt-12">

                <p class="muted">
                    Pilih nominal cepat:
                </p>

                <div class="cash-quick-buttons mt-12">

                    <button type="button"
                            class="btn btn-small btn-outline nominal-cepat"
                            data-nominal="{{ $tagihan->total_tagihan }}">

                        Uang Pas

                    </button>

                    @foreach([20000, 50000, 100000, 200000] as $nominal)

                        @if($nominal >= $tagihan->total_tagihan)

                            <button type="button"
                                    class="btn btn-small btn-outline nominal-cepat"
                                    data-nominal="{{ $nominal }}">

                                Rp{{ number_format(
                                    $nominal,
                                    0, ',', '.'
                                ) }}

                            </button>

                        @endif

                    @endforeach

                </div>

            </div>

            <div class="cash-change-box mt-24">

                <p class="muted">Uang Kembalian</p>

                <div class="payment-total"
                     id="uangKembalian">

                    Rp0

                </div>

                <p id="infoKembalian"
                   class="muted">

                    Masukkan nominal uang diterima.

                </p>

            </div>

            <div class="form-group">

                <label>Catatan (Opsional)</label>

                <textarea name="catatan"
                          class="form-control"
                          rows="3"
                          placeholder="Contoh: pembayaran diterima di outlet.">{{ old('catatan') }}</textarea>

                @error('catatan')
                    <p class="error-text">{{ $message }}</p>
                @enderror

            </div>

            <div class="form-submit">

                <button type="submit"
                        class="btn btn-success btn-block"
                        id="tombolTunai"
                        disabled>

                    Konfirmasi Pembayaran Tunai

                </button>

            </div>

        </form>

    </div>


    {{-- JAVASCRIPT KASIR --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const inputUang = document.getElementById('uangDiterima');

            const tombolTunai = document.getElementById('tombolTunai');

            const uangKembalian = document.getElementById('uangKembalian');

            const infoKembalian = document.getElementById('infoKembalian');

            const tombolNominal = document.querySelectorAll('.nominal-cepat');

            const formatRupiah = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            });

            function hitungKembalian() {

                const total = Math.round(
                    Number(inputUang.dataset.total) * 100
                );

                const uang = Math.round(
                    Number(inputUang.value || 0) * 100
                );

                const kembalian = uang - total;

                uangKembalian.textContent = formatRupiah.format(
                    Math.max(0, kembalian) / 100
                );

                if (!inputUang.value) {

                    infoKembalian.textContent =
                        'Masukkan nominal uang diterima.';

                    infoKembalian.className = 'muted';

                    tombolTunai.disabled = true;

                    return;

                }

                if (kembalian < 0) {

                    infoKembalian.textContent =
                        'Kekurangan pembayaran: ' +
                        formatRupiah.format(Math.abs(kembalian) / 100);

                    infoKembalian.className = 'text-danger';

                } else {

                    infoKembalian.textContent =
                        'Nominal pembayaran mencukupi.';

                    infoKembalian.className = 'text-success';

                }

                tombolTunai.disabled =
                    kembalian < 0 || !inputUang.checkValidity();

            }

            inputUang.addEventListener(
                'input',
                hitungKembalian
            );

            tombolNominal.forEach(function (tombol) {

                tombol.addEventListener('click', function () {

                    inputUang.value = tombol.dataset.nominal;

                    hitungKembalian();

                });

            });

            hitungKembalian();

        });

    </script>

@endif


{{-- ===================================== --}}
{{-- VERIFIKASI TRANSFER DAN QRIS          --}}
{{-- ===================================== --}}

@if($status === 'menunggu_verifikasi')

    <div class="card mt-24">

        <h3>Verifikasi Pembayaran</h3>

        @if($admin)

            <div class="demo-notice">
                Mode demonstrasi UAS.
                Periksa bukti pembayaran simulasi
                sebelum melakukan verifikasi.
            </div>

            <p class="muted">

                Metode pembayaran:
                {{ $namaMetode[$pembayaran->metode_pembayaran]
                    ?? strtoupper($pembayaran->metode_pembayaran) }}

            </p>

            <div class="mt-12">

                <p class="muted">
                    Nominal Pembayaran
                </p>

                <div class="payment-total">

                    Rp{{ number_format(
                        $pembayaran->nominal,
                        2, ',', '.'
                    ) }}

                </div>

            </div>

            @if($pembayaran->bukti_pembayaran)

                <div class="mt-24">

                    <a href="{{ route(
                        'admin.pembayaran.bukti',
                        $pembayaran->id
                    ) }}"
                       class="btn btn-outline">

                        Periksa Bukti Pembayaran

                    </a>

                </div>

            @endif

            <div class="action-group mt-24">

                <form method="POST"
                      action="{{ route(
                          'admin.pembayaran.verifikasi',
                          $pembayaran->id
                      ) }}"
                      onsubmit="return confirm('Bukti pembayaran sudah diperiksa dan sesuai?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="aksi"
                           value="terima">

                    <button type="submit"
                            class="btn btn-success">

                        Terima Pembayaran

                    </button>

                </form>

            </div>

            <details class="mt-24">

                <summary class="reject-link">
                    Tolak Pembayaran
                </summary>

                <form method="POST"
                      action="{{ route(
                          'admin.pembayaran.verifikasi',
                          $pembayaran->id
                      ) }}">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="aksi"
                           value="tolak">

                    <div class="form-group">

                        <label>Alasan Penolakan</label>

                        <textarea name="alasan"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Contoh: nominal pembayaran tidak sesuai."
                                  required>{{ old('alasan') }}</textarea>

                        @error('alasan')
                            <p class="error-text">{{ $message }}</p>
                        @enderror

                    </div>

                    <div class="form-submit">

                        <button type="submit"
                                class="btn btn-danger">

                            Konfirmasi Penolakan

                        </button>

                    </div>

                </form>

            </details>

        @else

            <div class="notice-box mt-24">

                <strong>
                    Menunggu Verifikasi Admin
                </strong>

                <p>
                    Bukti pembayaran telah diterima
                    oleh sistem. Admin akan memeriksa
                    pembayaran kamu.
                </p>

            </div>

        @endif

    </div>

@endif


{{-- ===================================== --}}
{{-- PEMBAYARAN DITOLAK                    --}}
{{-- ===================================== --}}

@if($status === 'ditolak')

    <div class="alert alert-danger">

        <strong>Pembayaran Ditolak</strong>

        <p>{{ $pembayaran->catatan }}</p>

        <p>

            {{ $admin
                ? 'Menunggu pengajuan ulang atau pembayaran tunai.'
                : 'Silakan ajukan ulang bukti pembayaran yang benar.' }}

        </p>

    </div>

@endif


{{-- ===================================== --}}
{{-- PEMBAYARAN LUNAS                     --}}
{{-- ===================================== --}}

@if($status === 'lunas')

    <div class="card mt-24 payment-success">

        <div class="success-symbol">
            &#10003;
        </div>

        <h2>Pembayaran Lunas</h2>

        <p class="muted">

            Pembayaran laundry telah dikonfirmasi.

        </p>

        <div class="payment-total">

            Rp{{ number_format(
                $pembayaran->nominal,
                2, ',', '.'
            ) }}

        </div>

        <div class="detail-grid mt-24">

            <div>

                <p class="muted">Metode Pembayaran</p>

                <strong>

                    {{ $namaMetode[$pembayaran->metode_pembayaran]
                        ?? strtoupper($pembayaran->metode_pembayaran) }}

                </strong>

            </div>

            <div>

                <p class="muted">Kode Pembayaran</p>

                <strong>
                    {{ $pembayaran->kode_pembayaran }}
                </strong>

            </div>

            <div>

                <p class="muted">Tanggal Pembayaran</p>

                <strong>

                    {{ $pembayaran->tanggal_pembayaran
                        ?->format('d/m/Y H:i') ?? '-' }}

                </strong>

            </div>

            <div>

                <p class="muted">Status</p>

                <span class="status-badge badge-active">
                    Lunas
                </span>

            </div>

        </div>

        @if($pesanan->status === 'selesai')

            <div class="alert alert-success">

                Pesanan telah selesai dan pakaian
                sudah diterima pelanggan.

            </div>

        @elseif($pesanan->status === 'siap_diserahkan')

            @if($pesanan->metode_pengembalian === 'ambil_sendiri')

                @if($admin)

                    <form method="POST"
                          action="{{ route(
                              'admin.pesanan.selesai',
                              $pesanan->id
                          ) }}"
                          class="mt-24 no-print"
                          onsubmit="return confirm('Pakaian sudah diterima pelanggan?')">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn btn-success">

                            Serahkan Pakaian & Selesaikan

                        </button>

                    </form>

                @else

                    <p class="muted mt-24">

                        Silakan ambil pakaian kamu
                        di outlet LaundryKu.

                    </p>

                @endif

            @else

                <p class="muted mt-24">

                    Pesanan akan diselesaikan melalui
                    proses pengantaran pakaian.

                </p>

                <a href="{{ route(
                    $prefix.'.antar-jemput.index'
                ) }}"
                   class="btn btn-primary mt-24 no-print">

                    Lihat Pengantaran

                </a>

            @endif

        @else

            <p class="muted mt-24">

                Laundry masih dalam antrean
                atau proses pengerjaan.

            </p>

        @endif

        <div class="mt-24 no-print">

            <button type="button"
                    class="btn btn-outline"
                    onclick="window.print()">

                Cetak Bukti Pembayaran

            </button>

        </div>

    </div>

@endif


{{-- ===================================== --}}
{{-- NAVIGASI HALAMAN                      --}}
{{-- ===================================== --}}

<div class="action-group mt-24 no-print">

    <a href="{{ route(
        $prefix.'.pembayaran.index'
    ) }}"
       class="btn btn-outline">

        Kembali

    </a>

    <a href="{{ route(
        $prefix.'.tagihan.show',
        $pesanan->id
    ) }}"
       class="btn btn-outline">

        Lihat Tagihan

    </a>

    <a href="{{ route(
        $prefix.'.pesanan.show',
        $pesanan->id
    ) }}"
       class="btn btn-primary">

        Lihat Pesanan

    </a>

</div>

@endsection
