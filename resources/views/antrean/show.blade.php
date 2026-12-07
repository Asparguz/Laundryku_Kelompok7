@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Detail Antrean - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $admin = auth()->user()->isAdmin();
    $prefix = $admin ? 'admin' : 'pelanggan';
    $pesanan = $antrean->pesanan;
@endphp

<div class="page-heading">

    <h1>Detail Antrean</h1>

    <p class="muted">
        {{ $pesanan->kode_pesanan }}
    </p>

</div>

<div class="card queue-ticket">

    <p class="muted">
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

    <p>{{ $antrean->nomor_antrean }}</p>

    <p class="muted">
        {{ $antrean->tanggal_antrean->format('d/m/Y') }}
    </p>

    <div class="mt-24">

        <span class="status-badge
            {{ $antrean->status === 'selesai'
                ? 'badge-active' : '' }}
            {{ $antrean->status === 'diproses'
                ? 'badge-processing' : '' }}">

            {{ ucfirst($antrean->status) }}

        </span>

    </div>

</div>

<div class="card mt-24">

    <h3>Progres Pengerjaan</h3>

    @php
        $langkah = [
            [
                'nama' => 'Masuk Antrean',
                'aktif' => in_array($antrean->status, [
                    'menunggu',
                    'diproses',
                    'selesai'
                ]),
            ],
            [
                'nama' => 'Sedang Dikerjakan',
                'aktif' => in_array($antrean->status, [
                    'diproses',
                    'selesai'
                ]),
            ],
            [
                'nama' => 'Siap Diserahkan',
                'aktif' => $antrean->status === 'selesai',
            ],
        ];
    @endphp

    <div class="process-steps mt-24">

        @foreach($langkah as $item)

            <div class="process-step
                {{ $item['aktif'] ? 'completed' : '' }}">

                <div class="step-circle">

                    {{ $loop->iteration }}

                </div>

                <strong>{{ $item['nama'] }}</strong>

            </div>

        @endforeach

    </div>

</div>

<div class="card mt-24">

    <h3>Informasi Pengerjaan</h3>

    <div class="detail-grid mt-24">

        <div>
            <p class="muted">Nama Pelanggan</p>
            <strong>
                {{ $pesanan->pelanggan->user->name }}
            </strong>
        </div>

        <div>
            <p class="muted">Petugas</p>
            <strong>
                {{ $antrean->petugas?->name
                    ?? 'Belum ditentukan' }}
            </strong>
        </div>

        <div>
            <p class="muted">Waktu Masuk</p>
            <strong>
                {{ $antrean->waktu_masuk->format('d/m/Y H:i') }}
            </strong>
        </div>

        <div>
            <p class="muted">Waktu Mulai</p>
            <strong>
                {{ $antrean->waktu_mulai
                    ?->format('d/m/Y H:i') ?? '-' }}
            </strong>
        </div>

        <div>
            <p class="muted">Waktu Selesai</p>
            <strong>
                {{ $antrean->waktu_selesai
                    ?->format('d/m/Y H:i') ?? '-' }}
            </strong>
        </div>

        <div>
            <p class="muted">Estimasi Selesai</p>
            <strong>
                {{ $pesanan->estimasi_selesai
                    ?->format('d/m/Y H:i') ?? '-' }}
            </strong>
        </div>

    </div>

    @if($admin)

        <div class="action-group mt-24">

            @if(
                $antrean->status === 'menunggu' &&
                $pesanan->status === 'dalam_antrean'
            )

                <form method="POST"
                      action="{{ route(
                          'admin.antrean.status',
                          $antrean->id
                      ) }}"
                      onsubmit="return confirm('Mulai pengerjaan laundry?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="aksi"
                           value="mulai">

                    <button class="btn btn-primary">

                        Mulai Pengerjaan

                    </button>

                </form>

            @elseif(
                $antrean->status === 'diproses' &&
                $pesanan->status === 'diproses'
            )

                <form method="POST"
                      action="{{ route(
                          'admin.antrean.status',
                          $antrean->id
                      ) }}"
                      onsubmit="return confirm('Laundry sudah selesai dikerjakan?')">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="aksi"
                           value="selesai">

                    <button class="btn btn-success">

                        Selesaikan Pengerjaan

                    </button>

                </form>

            @endif

        </div>

    @endif

    @if($antrean->status === 'selesai')

        <div class="notice-box mt-24">

            <strong>Laundry selesai dikerjakan.</strong>

            <p>
                Lanjutkan proses pembayaran
                dan penyerahan pakaian.
            </p>

        </div>

    @endif

</div>

<div class="card mt-24">

    <h3>Layanan yang Dikerjakan</h3>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Nama Layanan</th>
                    <th>Jumlah</th>
                    <th>Tarif</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pesanan->detailPesanan as $item)

                    <tr>

                        <td>
                            {{ $item->nama_layanan }}
                        </td>

                        <td>
                            {{ $item->jumlah }}
                            {{ $item->satuan }}
                        </td>

                        <td>

                            Rp{{ number_format(
                                $item->tarif,
                                2, ',', '.'
                            ) }}

                        </td>

                        <td>

                            Rp{{ number_format(
                                $item->subtotal,
                                2, ',', '.'
                            ) }}

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<div class="action-group mt-24">

    <a href="{{ route($prefix.'.antrean.index') }}"
       class="btn btn-outline">
        Kembali
    </a>

    <a href="{{ route(
        $prefix.'.pesanan.show',
        $pesanan->id
    ) }}"
       class="btn btn-outline">
        Lihat Tracking
    </a>

    <a href="{{ route(
        $prefix.'.pembayaran.show',
        $pesanan->id
    ) }}"
       class="btn btn-primary">
        Lihat Pembayaran
    </a>

</div>

@endsection
