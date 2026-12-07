@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Pembayaran Laundry - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $admin = auth()->user()->isAdmin();
    $prefix = $admin ? 'admin' : 'pelanggan';
@endphp

<div class="page-heading">

    <h1>
        {{ $admin
            ? 'Pembayaran Laundry'
            : 'Pembayaran Saya' }}
    </h1>

    <p class="muted">
        {{ $admin
            ? 'Kelola dan verifikasi pembayaran pelanggan.'
            : 'Lakukan pembayaran dan lihat status pembayaran.' }}
    </p>

</div>

<div class="card">

    <div class="toolbar">

        <form method="GET" class="filter-form">

            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ request('search') }}"
                   placeholder="Cari kode transaksi...">

            <select name="status"
                    class="form-control">

                <option value="">
                    Semua Status
                </option>

                @foreach([
                    'belum_bayar',
                    'menunggu_verifikasi',
                    'lunas',
                    'ditolak'
                ] as $status)

                    <option value="{{ $status }}"
                        @selected(request('status') === $status)>

                        {{ ucwords(str_replace(
                            '_', ' ', $status
                        )) }}

                    </option>

                @endforeach

            </select>

            <button class="btn btn-primary">
                Filter
            </button>

            <a href="{{ route(
                $prefix.'.pembayaran.index'
            ) }}"
               class="btn btn-outline">
                Reset
            </a>

        </form>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Kode Tagihan</th>
                    <th>Pelanggan</th>
                    <th>Kode Pembayaran</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($tagihan as $item)

                    @php
                        $status = $item->pembayaran?->status
                            ?? 'belum_bayar';
                    @endphp

                    <tr>

                        <td>
                            {{ $item->kode_tagihan }}
                        </td>

                        <td>
                            {{ $item->pesanan->pelanggan->user->name }}
                        </td>

                        <td>
                            {{ $item->pembayaran
                                ?->kode_pembayaran ?? '-' }}
                        </td>

                        <td>

                            Rp{{ number_format(
                                $item->total_tagihan,
                                2, ',', '.'
                            ) }}

                        </td>

                        <td>

                            {{ $item->pembayaran
                                ? strtoupper(
                                    $item->pembayaran->metode_pembayaran
                                )
                                : '-' }}

                        </td>

                        <td>

                            <span class="status-badge
                                {{ $status === 'lunas'
                                    ? 'badge-active' : '' }}
                                {{ $status === 'ditolak'
                                    ? 'badge-rejected' : '' }}
                                {{ $status === 'menunggu_verifikasi'
                                    ? 'badge-pending' : '' }}">

                                {{ ucwords(str_replace(
                                    '_', ' ', $status
                                )) }}

                            </span>

                        </td>

                        <td>

                            <a href="{{ route(
                                $prefix.'.pembayaran.show',
                                $item->pesanan_id
                            ) }}"
                               class="btn btn-small btn-primary">

                                Detail

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada data pembayaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @include('partials.pagination', [
        'paginator' => $tagihan
    ])

</div>

@endsection
