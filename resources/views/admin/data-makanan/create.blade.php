@extends('layout.admin')

@section('title', 'Tambah Makanan')
@section('subtitle', 'Isi formulir berikut untuk menambahkan makanan baru')

@section('content')

    <div class="text-start">
        <div class="table-card-custom">

           <form action="{{ route('admin.data-makanan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.data-makanan._form')

            </form>

        </div>
    </div>

@endsection
