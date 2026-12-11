@extends('layout.admin')

@section('title', 'Ubah Kategori')
@section('subtitle', 'Perbarui informasi kategori makanan')

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.kategori._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>

                <a href="{{ route('admin.kategori.index') }}" class="btn-custom btn-custom-secondary">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection
