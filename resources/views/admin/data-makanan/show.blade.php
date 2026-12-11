@extends('layout.admin')

@section('title', 'Detail Makanan')
@section('subtitle', 'Informasi lengkap makanan')

@section('content')

    <div class="table-card-custom p-4">

        <div class="row">

            <div class="col-md-4 mb-3">
                <img src="{{ $menu->gambar_url }}"
                     alt="{{ $menu->nama_menu }}"
                     class="img-fluid rounded"
                     style="max-height: 250px; object-fit: cover;">
            </div>

            <div class="col-md-8">

                <h4>{{ $menu->nama_menu }}</h4>

                <hr>

                <p>
                    <strong>Kategori:</strong>
                    {{ $menu->kategori->nama_kategori ?? '-' }}
                </p>

                <p>
                    <strong>Harga:</strong>
                    Rp{{ number_format($menu->harga, 0, ',', '.') }}
                </p>

                <p>
                    <strong>Stok:</strong>
                    {{ $menu->stok }}
                </p>

                <p>
                    <strong>Status:</strong>

                    @if ($menu->stok > 0)
                        <span class="badge-table success">Tersedia</span>
                    @else
                        <span class="badge-table danger">Habis</span>
                    @endif
                </p>

                <a href="{{ route('admin.data-makanan.index') }}"
                   class="btn btn-secondary mt-3">
                    Kembali
                </a>

            </div>

        </div>

    </div>

@endsection
