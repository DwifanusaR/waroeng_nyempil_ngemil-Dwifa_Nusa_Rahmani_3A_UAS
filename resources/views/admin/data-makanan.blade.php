@extends('layout.admin')

@section('title', 'Data Makanan')
@section('subtitle', 'Data-data makanan yang tersedia di Waroeng Nyempil Ngemil')

@section('content')
    <div class="table-card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Makanan</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($menu as $item)
                        <tr>
                            <td>{{ $menu->firstItem() + $loop->index }}</td>

                            <td class="table-product-name">
                                {{ $item->nama_menu }}
                            </td>

                            <td>
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </td>

                            <td>
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->stok }}</td>

                            <td>
                                @if ($item->stok > 0)
                                    <span class="badge-table success">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge-table danger">
                                        Habis
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.data-makanan.show', $item->id_menu) }}"
                                       class="btn-custom btn-custom-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>

                                    <a href="{{ route('admin.data-makanan.edit', $item->id_menu) }}"
                                       class="btn-custom btn-custom-warning btn-custom-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.data-makanan.destroy', $item->id_menu) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus makanan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-custom btn-custom-danger btn-custom-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data makanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $menu->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
