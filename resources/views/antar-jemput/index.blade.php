@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Antar Jemput - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $prefix = auth()->user()->isAdmin()
        ? 'admin'
        : 'pelanggan';
@endphp

<div class="page-heading">

    <h1>Antar & Jemput Pakaian</h1>

    <p class="muted">
        Kelola jadwal penjemputan dan pengantaran laundry.
    </p>

</div>

<div class="card">

    <div class="toolbar">

        <form method="GET" class="search-form">

            <select name="jenis" class="form-control">

                <option value="">Semua Jenis</option>

                <option value="jemput"
                    @selected(request('jenis') === 'jemput')>
                    Penjemputan
                </option>

                <option value="antar"
                    @selected(request('jenis') === 'antar')>
                    Pengantaran
                </option>

            </select>

            <select name="status" class="form-control">

                <option value="">Semua Status</option>

                @foreach([
                    'menunggu_konfirmasi',
                    'dikonfirmasi',
                    'dalam_perjalanan',
                    'selesai',
                    'dibatalkan'
                ] as $status)

                    <option value="{{ $status }}"
                        @selected(request('status') === $status)>

                        {{ ucwords(str_replace('_', ' ', $status)) }}

                    </option>

                @endforeach

            </select>

            <button class="btn btn-outline">
                Filter
            </button>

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
                    <th>Jenis</th>
                    <th>Alamat</th>
                    <th>Jadwal</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($antarJemput as $item)

                    <tr>

                        <td>
                            {{ $item->pesanan->kode_pesanan }}
                        </td>

                        <td>
                            {{ $item->pelanggan->user->name }}
                        </td>

                        <td>
                            {{ $item->jenis === 'jemput'
                                ? 'Penjemputan'
                                : 'Pengantaran' }}
                        </td>

                        <td>
                            {{ \Illuminate\Support\Str::limit(
                                $item->alamat, 35
                            ) }}
                        </td>

                        <td>
                            {{ $item->jadwal->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            Rp{{ number_format(
                                $item->biaya, 0, ',', '.'
                            ) }}
                        </td>

                        <td>

                            <span class="status-badge">

                                {{ ucwords(str_replace(
                                    '_', ' ', $item->status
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

                @empty

                    <tr>
                        <td colspan="8" class="empty-state">
                            Belum ada permintaan antar jemput.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @include('partials.pagination', [
        'paginator' => $antarJemput
    ])

</div>

@endsection
