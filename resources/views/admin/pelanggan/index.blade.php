@extends('layouts.admin')

@section('title', 'Data Pelanggan - LaundryKu')

@section('admin-content')

<div class="page-heading">

    <h1>Data Pelanggan</h1>

    <p class="muted">
        Kelola seluruh data pelanggan LaundryKu.
    </p>

</div>

<div class="card">

    <div class="toolbar">

        <form method="GET"
              action="{{ route('admin.pelanggan.index') }}"
              class="search-form">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari pelanggan...">

            <button class="btn btn-outline">
                Cari
            </button>

        </form>

        <a href="{{ route('admin.pelanggan.create') }}"
           class="btn btn-primary">
            + Tambah Pelanggan
        </a>

    </div>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pelanggan as $item)

                    <tr>

                        <td>
                            {{ $pelanggan->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->user->email }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->alamat ?? '-' }}</td>

                        <td>
                            <span class="status-badge">
                                {{ $item->user->aktif
                                    ? 'Aktif'
                                    : 'Nonaktif' }}
                            </span>
                        </td>

                        <td>

                            <div class="action-group">

                                <a href="{{ route('admin.pelanggan.show', $item->id) }}"
                                   class="btn btn-small btn-outline">
                                    Detail
                                </a>

                                <a href="{{ route('admin.pelanggan.edit', $item->id) }}"
                                   class="btn btn-small btn-edit">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.pelanggan.destroy', $item->id) }}"
                                      onsubmit="return confirm('Hapus pelanggan ini?')">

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
                        <td colspan="7" class="empty-state">
                            Data pelanggan tidak ditemukan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @include('partials.pagination', ['paginator' => $pelanggan])

</div>

@endsection
