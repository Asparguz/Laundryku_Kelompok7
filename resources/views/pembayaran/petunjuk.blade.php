@php
    $nominalDemo = $tagihan->total_tagihan ?? null;
@endphp

<div id="petunjukPembayaran" class="payment-guide">

    <h3>Petunjuk Pembayaran</h3>

    <p class="muted">
        Pilih metode pembayaran sesuai kebutuhan kamu.
    </p>

    <div class="demo-notice">
        SIMULASI UAS — Tidak menerima pembayaran nyata.
    </div>

    {{-- PEMBAYARAN TRANSFER BANK --}}

    <div id="petunjukTransfer"
         class="payment-method-card"
         hidden>

        <div class="payment-bank-header">
            <h2>BCA</h2>
            <span>Transfer Bank</span>
        </div>

        <div class="payment-bank-body">

            <p class="muted">
                Nomor Rekening Simulasi
            </p>

            <h2 class="rekening-number">
                0000000000
            </h2>

            <button type="button"
                    id="salinRekening"
                    class="btn btn-small btn-outline">
                Salin Nomor Rekening
            </button>

            <div class="mt-24">

                <p class="muted">Atas Nama</p>

                <strong>LAUNDRYKU — DEMO</strong>

            </div>

            @if($nominalDemo !== null)

                <div class="mt-24">

                    <p class="muted">Total Transfer</p>

                    <div class="payment-total">
                        Rp{{ number_format(
                            $nominalDemo, 2, ',', '.'
                        ) }}
                    </div>

                </div>

            @endif

        </div>

        <div class="payment-instructions">

            <h4>Simulasi Cara Pembayaran</h4>

            <ol>
                <li>Pilih transfer bank.</li>
                <li>Periksa nominal tagihan.</li>
                <li>Siapkan gambar bukti pembayaran simulasi.</li>
                <li>Unggah bukti pembayaran.</li>
                <li>Tunggu verifikasi Admin.</li>
            </ol>

        </div>

    </div>


    {{-- PEMBAYARAN QRIS --}}

    <div id="petunjukQris"
         class="payment-method-card"
         hidden>

        <div class="qris-header">

            <h2>QRIS</h2>

            <p>Quick Response Code</p>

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
                     aria-label="Ilustrasi QR demo, bukan kode pembayaran">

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

            @if($nominalDemo !== null)

                <p class="muted">
                    Total Pembayaran
                </p>

                <div class="payment-total">
                    Rp{{ number_format(
                        $nominalDemo, 2, ',', '.'
                    ) }}
                </div>

            @endif

            <p class="qris-disclaimer">
                QR ini hanya ilustrasi untuk demonstrasi UAS
                dan tidak dapat digunakan untuk pembayaran.
            </p>

        </div>

        <div class="payment-instructions">

            <h4>Simulasi Cara Pembayaran</h4>

            <ol>
                <li>Pilih metode QRIS.</li>
                <li>Periksa nominal pembayaran.</li>
                <li>Unggah gambar bukti pembayaran simulasi.</li>
                <li>Tunggu verifikasi pembayaran oleh Admin.</li>
            </ol>

        </div>

    </div>


    {{-- PEMBAYARAN TUNAI --}}

    <div class="cash-instruction mt-24">

        <h3>Bayar Tunai</h3>

        <p>
            Kamu juga dapat membayar secara langsung
            kepada Admin atau petugas LaundryKu.
        </p>

        @if($nominalDemo !== null)

            <div class="mt-12">

                <p class="muted">Total yang Harus Dibayar</p>

                <div class="payment-total">
                    Rp{{ number_format(
                        $nominalDemo, 2, ',', '.'
                    ) }}
                </div>

            </div>

        @endif

        <ul>
            <li>Tidak perlu mengunggah bukti pembayaran.</li>
            <li>Pembayaran dicatat langsung oleh Admin.</li>
            <li>Status menjadi lunas setelah dikonfirmasi.</li>
        </ul>

        <span class="status-badge badge-processing">
            Pembayaran Langsung
        </span>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const metode = document.querySelectorAll(
        '[name="metode_pembayaran"]'
    );

    const transfer = document.getElementById(
        'petunjukTransfer'
    );

    const qris = document.getElementById(
        'petunjukQris'
    );

    function tampilkanPetunjuk() {

        let pilihan = '';

        metode.forEach(function (input) {

            if (input.tagName === 'SELECT') {
                pilihan = input.value;
            }

            if (input.type === 'radio' && input.checked) {
                pilihan = input.value;
            }

        });

        transfer.hidden = pilihan !== 'transfer';
        qris.hidden = pilihan !== 'qris';

    }

    metode.forEach(function (input) {

        input.addEventListener(
            'change',
            tampilkanPetunjuk
        );

    });

    tampilkanPetunjuk();

    const tombolSalin = document.getElementById(
        'salinRekening'
    );

    tombolSalin.addEventListener('click', async function () {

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

    });

});
</script>
