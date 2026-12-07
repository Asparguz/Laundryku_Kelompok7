@extends(auth()->user()->isAdmin()
    ? 'layouts.admin'
    : 'layouts.pelanggan')

@section('title', 'Penimbangan & Tagihan - LaundryKu')

@section(auth()->user()->isAdmin()
    ? 'admin-content'
    : 'pelanggan-content')

@php
    $admin = auth()->user()->isAdmin();
    $prefix = $admin ? 'admin' : 'pelanggan';
@endphp

<div class="page-heading">

    <h1>
        {{ $admin ? 'Penimbangan & Tagihan' : 'Tagihan Saya' }}
    </h1>

    <p class="muted">
        {{ $admin
            ? 'Kelola hasil penimbangan dan tagihan laundry.'
            : 'Lihat dan konfirmasi tagihan laundry kamu.' }}
    </p>

</div>

<div class="card">

    <div class="toolbar">

        <form method="GET" class="search-form">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari pesanan atau tagihan...">

            <select name="status" class="form-control">

                <option value="">Semua Status</option>

                @if($admin)
                    <option value="belum_ditimbang"
                        @selected(request('status') === 'belum_ditimbang')>
                        Belum Ditimbang
                    </option>
                @endif

                <option value="menunggu_persetujuan"
                    @selected(request('status') === 'menunggu_persetujuan')>
                    Menunggu Persetujuan
                </option>

                <option value="disetujui"
                    @selected(request('status') === 'disetujui')>
                    Disetujui
                </option>

                <option value="ditolak"
                    @selected(request('status') === 'ditolak')>
                    Ditolak
                </option>

            </select>

            <button class="btn btn-outline">
                Filter
            </button>

        </form>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Kode Tagihan</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <th>Antrean</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pesanan as $item)

                    <tr>

                        <td>{{ $item->kode_pesanan }}</td>

                        <td>{{ $item->pelanggan->user->name }}</td>

                        <td>
                            {{ $item->tagihan?->kode_tagihan ?? '-' }}
                        </td>

                        <td>
                            @if($item->tagihan)

                                Rp{{ number_format(
                                    $item->tagihan->total_tagihan,
                                    2, ',', '.'
                                ) }}

                            @else
                                -
                            @endif
                        </td>

                        <td>

                            <span class="status-badge
                                {{ $item->tagihan?->status === 'disetujui'
                                    ? 'badge-active' : '' }}
                                {{ $item->tagihan?->status === 'ditolak'
                                    ? 'badge-rejected' : '' }}">

                                {{ $item->tagihan
                                    ? ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $item->tagihan->status
                                    ))
                                    : 'Belum Ditimbang' }}

                            </span>

                        </td>

                        <td>
                            {{ $item->antrean?->nomor_antrean ?? '-' }}
                        </td>

                        <td>

                            <div class="action-group">

                                @if(
                                    $admin &&
                                    $item->status === 'menunggu_penimbangan'
                                )

                                    <a href="{{ route(
                                        'admin.tagihan.timbang',
                                        $item->id
                                    ) }}"
                                       class="btn btn-small btn-primary">

                                        {{ $item->tagihan
                                            ? 'Timbang Ulang'
                                            : 'Timbang' }}

                                    </a>

                                @endif

                                @if($item->tagihan)

                                    <a href="{{ route(
                                        $prefix.'.tagihan.show',
                                        $item->id
                                    ) }}"
                                       class="btn btn-small btn-outline">
                                        Detail
                                    </a>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada data penimbangan atau tagihan.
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
