@extends('layouts.admin')

@section('title', 'Data Layanan - LaundryKu')

@section('admin-content')

<div class="page-heading">

    <h1>Master Layanan</h1>

    <p class="muted">
        Kelola jenis layanan, tarif, dan estimasi pengerjaan.
    </p>

</div>

<div class="card">

    <div class="toolbar">

        <form method="GET"
              action="{{ route('admin.layanan.index') }}"
              class="search-form">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari layanan..."
                   class="form-control">

            <button class="btn btn-outline">
                Cari
            </button>

        </form>

        <a href="{{ route('admin.layanan.create') }}"
           class="btn btn-primary">
            + Tambah Layanan
        </a>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>

                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Tarif</th>
                    <th>Satuan</th>
                    <th>Estimasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($layanan as $item)

                    <tr>

                        <td>
                            {{ $layanan->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $item->nama }}</strong>
                        </td>

                        <td>{{ $item->kategori->nama_kategori }}</td>

                        <td>
                            Rp{{ number_format($item->tarif, 2, ',', '.') }}
                        </td>

                        <td>{{ $item->satuan }}</td>

                        <td>{{ $item->estimasi_jam }} jam</td>

                        <td>

                            <span class="status-badge {{ $item->aktif ? 'badge-active' : 'badge-inactive' }}">

                                {{ $item->aktif
                                    ? 'Aktif'
                                    : 'Nonaktif' }}

                            </span>

                        </td>

                        <td>

                            <div class="action-group">

                                <a href="{{ route('admin.layanan.edit', $item->id) }}"
                                   class="btn btn-small btn-edit">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.layanan.destroy', $item->id) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-small btn-danger">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty-state">
                            Data layanan tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @include('partials.pagination', ['paginator' => $layanan])

</div>

@endsection
