@extends('layouts.admin')

@section('title', 'Kategori Layanan - LaundryKu')

@section('admin-content')

<div class="page-heading">

    <h1>Kategori Layanan</h1>

    <p class="muted">
        Kelola pengelompokan layanan laundry.
    </p>

</div>

<div class="card">

    <div class="toolbar">

        <form method="GET"
              action="{{ route('admin.kategori.index') }}"
              class="search-form">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari kategori...">

            <button class="btn btn-outline">
                Cari
            </button>

        </form>

        <a href="{{ route('admin.kategori.create') }}"
           class="btn btn-primary">
            + Tambah Kategori
        </a>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Layanan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($kategori as $item)

                    <tr>

                        <td>
                            {{ $kategori->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <strong>{{ $item->nama_kategori }}</strong>
                        </td>

                        <td>{{ $item->deskripsi ?? '-' }}</td>

                        <td>{{ $item->layanan_count }}</td>

                        <td>

                            <span class="status-badge {{ $item->aktif ? 'badge-active' : 'badge-inactive' }}">

                                {{ $item->aktif
                                    ? 'Aktif'
                                    : 'Nonaktif' }}

                            </span>

                        </td>

                        <td>

                            <div class="action-group">

                                <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                   class="btn btn-small btn-edit">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.kategori.destroy', $item->id) }}"
                                      onsubmit="return confirm('Hapus kategori ini?')">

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

                        <td colspan="6" class="empty-state">
                            Data kategori tidak ditemukan.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @include('partials.pagination', ['paginator' => $kategori])

</div>

@endsection
