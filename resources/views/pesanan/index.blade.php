@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Pesanan Laundry - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $prefix = auth()->user()->isAdmin()
        ? 'admin'
        : 'pelanggan';
@endphp

<div class="page-heading">
    <h1>Pesanan Laundry</h1>
    <p class="muted">
        Kelola dan pantau seluruh pesanan.
    </p>
</div>

<div class="card">

    <div class="toolbar">

        <form method="GET" class="search-form">

            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ request('search') }}"
                   placeholder="Cari kode pesanan...">

            <select name="status" class="form-control">

                <option value="">Semua Status</option>

                @foreach([
                    'menunggu_konfirmasi',
                    'menunggu_penjemputan',
                    'menunggu_penimbangan',
                    'menunggu_persetujuan',
                    'dalam_antrean',
                    'diproses',
                    'siap_diserahkan',
                    'selesai',
                    'dibatalkan'
                ] as $status)

                    <option value="{{ $status }}"
                        @selected(request('status') === $status)>

                        {{ ucwords(str_replace('_', ' ', $status)) }}

                    </option>

                @endforeach

            </select>

            <button class="btn btn-outline">Cari</button>

        </form>

        <a href="{{ route($prefix.'.pesanan.create') }}"
           class="btn btn-primary">
            + Pesanan Baru
        </a>

    </div>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Antrean</th>
                    <th>Tagihan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pesanan as $item)

                    <tr>

                        <td>{{ $item->kode_pesanan }}</td>

                        <td>{{ $item->pelanggan->user->name }}</td>

                        <td>
                            {{ $item->tanggal_pesanan->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ ucwords(str_replace(
                                '_', ' ', $item->metode_penerimaan
                            )) }}
                        </td>

                        <td>
                            {{ $item->antrean?->nomor_antrean ?? '-' }}
                        </td>

                        <td>
                            @if($item->tagihan)
                                Rp{{ number_format(
                                    $item->tagihan->total_tagihan,
                                    2, ',', '.'
                                ) }}
                            @else
                                Belum ditimbang
                            @endif
                        </td>

                        <td>
                            <span class="status-badge">
                                {{ ucwords(str_replace(
                                    '_', ' ', $item->status
                                )) }}
                            </span>
                        </td>

                        <td>
                            <a class="btn btn-small btn-edit"
                               href="{{ route(
                                    $prefix.'.pesanan.show',
                                    $item->id
                               ) }}">
                                Detail
                            </a>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            Belum ada pesanan laundry.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>

    @include('partials.pagination', [
        'paginator' => $pesanan
    ])

</div>

@endsection
