@extends('layout.admin')

@section('title', 'Data Kategori')
@section('subtitle', 'Kelola kategori makanan Waroeng Nyempil Ngemil')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-1">Daftar Kategori</h5>
        <small class="text-muted">Data kategori makanan yang tersedia</small>
    </div>

    <a href="{{ route('admin.kategori.create') }}" class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Menu</th>
                        <th width="22%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $item->nama_kategori }}</strong>
                            </td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $item->menu_count }} Menu
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.kategori.edit', $item) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.kategori.destroy', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini? Semua menu yang menggunakan kategori ini juga dapat terhapus.');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
