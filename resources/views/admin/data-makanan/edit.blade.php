@extends('layout.admin')

@section('title', 'Edit Makanan')
@section('subtitle', 'Ubah data makanan yang tersedia')

@section('content')

    <div class="text-start">
        <div class="table-card-custom">

            <form action="{{ route('admin.data-makanan.update', $menu->id_menu) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.data-makanan._form')

            </form>

        </div>
    </div>

@endsection
