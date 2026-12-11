
@extends('layout.user')

@section('title', 'Keranjang Belanja - Waroeng Nyempil Ngemil')

@section('content')

    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>Keranjang Belanja</h1>

                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li>
                            <a href="{{ route('user.katalog-makanan') }}">
                                Katalog Makanan
                            </a>
                        </li>
                        <li>Keranjang</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <!-- START KERANJANG -->
    <section class="section-padding">
        <div class="container">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (count($keranjang) > 0)

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Makanan</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($keranjang as $item)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item['nama_menu'] }}
                                    </td>

                                    <td>
                                        Rp{{ number_format($item['harga'], 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <form action="{{ route('user.keranjang.update', $item['menu_id']) }}"
                                              method="POST"
                                              class="d-flex align-items-center gap-2">

                                            @csrf
                                            @method('PATCH')

                                            <input type="number"
                                                   name="jumlah"
                                                   value="{{ $item['jumlah'] }}"
                                                   min="1"
                                                   class="form-control"
                                                   style="width: 75px;">

                                            <button type="submit" class="btn btn-warning btn-sm">
                                                Update
                                            </button>

                                        </form>
                                    </td>

                                    <td>
                                        Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <form action="{{ route('user.keranjang.destroy', $item['menu_id']) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus makanan ini dari keranjang?')">

                                                <i class="fa fa-trash"></i>
                                                Hapus

                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">
                                    Total Harga
                                </th>

                                <th colspan="2">
                                    Rp{{ number_format($totalHarga, 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>

                    </table>
                </div>

                <div class="d-flex justify-content-between flex-wrap gap-3 mt-4">

                    <a href="{{ route('user.katalog-makanan') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i>
                        Kembali ke Katalog
                    </a>

                    <a href="{{ route('user.checkout.index') }}" class="btn_one">
    <i class="fa fa-shopping-cart"></i>
    Lanjut Checkout
</a>
                </div>

            @else

                <div class="text-center py-5">

                    <i class="fa fa-shopping-cart fa-4x mb-3"></i>

                    <h3>Keranjang Masih Kosong</h3>

                    <p>
                        Yuk, pilih makanan favoritmu di katalog Waroeng Nyempil Ngemil.
                    </p>

                    <a href="{{ route('user.katalog-makanan') }}" class="btn_one">
                        Lihat Katalog Makanan
                    </a>

                </div>

            @endif

        </div>
    </section>
    <!-- END KERANJANG -->

@endsection
