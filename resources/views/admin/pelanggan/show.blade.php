@extends('layouts.admin')

@section('title', 'Detail Pelanggan - LaundryKu')

@section('admin-content')

<div class="page-heading">
    <h1>Detail Pelanggan</h1>
    <p class="muted">Informasi dan riwayat pelanggan.</p>
</div>

<div class="card">

    <h2>{{ $pelanggan->user->name }}</h2>

    <p class="muted">{{ $pelanggan->user->email }}</p>

    <div class="detail-grid mt-24">

        <div>
            <p class="muted">Nomor HP</p>
            <strong>{{ $pelanggan->no_hp }}</strong>
        </div>

        <div>
            <p class="muted">Alamat</p>
            <strong>{{ $pelanggan->alamat }}</strong>
        </div>

        <div>
            <p class="muted">Status Akun</p>
            <strong>
                {{ $pelanggan->user->aktif ? 'Aktif' : 'Nonaktif' }}
            </strong>
        </div>

        <div>
            <p class="muted">Tanggal Bergabung</p>
            <strong>
                {{ $pelanggan->created_at->format('d/m/Y') }}
            </strong>
        </div>

    </div>

    <div class="action-group mt-24">

        <a href="{{ route('admin.pelanggan.edit', $pelanggan->id) }}"
           class="btn btn-primary">
            Edit Pelanggan
        </a>

        <a href="{{ route('admin.pelanggan.index') }}"
           class="btn btn-outline">
            Kembali
        </a>

    </div>

</div>

<div class="card mt-24">

    <h3>Riwayat Pesanan</h3>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pesanan as $item)

                    <tr>

                        <td>{{ $item->kode_pesanan }}</td>

                        <td>
                            {{ $item->tanggal_pesanan->format('d/m/Y') }}
                        </td>

                        <td>
                            <span class="status-badge">
                                {{ ucwords(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="empty-state">
                            Belum memiliki riwayat pesanan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @include('partials.pagination', ['paginator' => $pesanan])

</div>

@endsection
