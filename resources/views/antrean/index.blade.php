@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Antrean Laundry - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $admin = auth()->user()->isAdmin();
    $prefix = $admin ? 'admin' : 'pelanggan';
@endphp

<div class="page-heading">

    <h1>Antrean Laundry</h1>

    <p class="muted">
        {{ $admin
            ? 'Kelola antrean dan proses pengerjaan laundry.'
            : 'Pantau antrean dan pengerjaan laundry kamu.' }}
    </p>

</div>

<div class="card">

    <div class="toolbar">

        <form method="GET" class="filter-form">

            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ request('search') }}"
                   placeholder="Cari nomor antrean...">

            <input type="date"
                   name="tanggal"
                   class="form-control"
                   value="{{ request('tanggal') }}">

            <select name="status"
                    class="form-control">

                <option value="">
                    Semua Status
                </option>

                @foreach([
                    'menunggu',
                    'diproses',
                    'selesai',
                    'dibatalkan'
                ] as $status)

                    <option value="{{ $status }}"
                        @selected(request('status') === $status)>

                        {{ ucfirst($status) }}

                    </option>

                @endforeach

            </select>

            <button class="btn btn-primary">
                Filter
            </button>

            <a href="{{ route($prefix.'.antrean.index') }}"
               class="btn btn-outline">
                Reset
            </a>

        </form>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Nomor Antrean</th>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Waktu Masuk</th>
                    <th>Petugas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($antrean as $item)

                    <tr>

                        <td>

                            <strong class="queue-table-number">
                                {{ $item->nomor_antrean }}
                            </strong>

                        </td>

                        <td>
                            {{ $item->pesanan->kode_pesanan }}
                        </td>

                        <td>
                            {{ $item->pesanan->pelanggan->user->name }}
                        </td>

                        <td>
                            {{ $item->tanggal_antrean->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $item->waktu_masuk->format('H:i') }}
                        </td>

                        <td>
                            {{ $item->petugas?->name ?? '-' }}
                        </td>

                        <td>

                            <span class="status-badge
                                {{ $item->status === 'selesai'
                                    ? 'badge-active' : '' }}
                                {{ $item->status === 'diproses'
                                    ? 'badge-processing' : '' }}
                                {{ $item->status === 'dibatalkan'
                                    ? 'badge-rejected' : '' }}">

                                {{ ucfirst($item->status) }}

                            </span>

                        </td>

                        <td>

                            <a href="{{ route(
                                $prefix.'.antrean.show',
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
                            Belum ada antrean laundry.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @include('partials.pagination', [
        'paginator' => $antrean
    ])

</div>

@endsection
