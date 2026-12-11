
@extends('layout.user')

@section('title', 'Checkout - Waroeng Nyempil Ngemil')

@section('content')

    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title">
                    <h1>Checkout Pesanan</h1>

                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li><a href="{{ route('user.katalog-makanan') }}">Katalog Makanan</a></li>
                        <li>Checkout</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <!-- START CHECKOUT -->
    <section class="section-padding">
        <div class="container">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">

                <div class="col-lg-7">

                    <h4 class="mb-3">Ringkasan Pesanan</h4>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Makanan</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($keranjang as $item)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item['nama_menu'] }}</td>
                                        <td>
                                            Rp{{ number_format($item['harga'], 0, ',', '.') }}
                                        </td>
                                        <td>{{ $item['jumlah'] }}</td>
                                        <td>
                                            Rp{{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">
                                        Total Pembayaran
                                    </th>
                                    <th>
                                        Rp{{ number_format($totalHarga, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="card p-4">

                        <h4 class="mb-3">Konfirmasi Pesanan</h4>

                        <p>
                            Pastikan makanan dan jumlah pesanan sudah benar
                            sebelum menyelesaikan checkout.
                        </p>

                        <form action="{{ route('user.checkout.store') }}" method="POST">

                            @csrf

                            <div class="mb-3">
                                <label for="catatan" class="form-label">
                                    Catatan Pesanan (Opsional)
                                </label>

                                <textarea name="catatan"
                                          id="catatan"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Contoh: Tidak pedas, sambal dipisah">{{ old('catatan') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <strong>Total Pembayaran:</strong>

                                <h4 class="mt-2">
                                    Rp{{ number_format($totalHarga, 0, ',', '.') }}
                                </h4>
                            </div>

                            <button type="submit"
                                    class="btn_one w-100"
                                    onclick="return confirm('Apakah kamu yakin ingin menyelesaikan pesanan?')">

                                <i class="fa fa-check-circle"></i>
                                Konfirmasi Pesanan

                            </button>

                        </form>

                        <a href="{{ route('user.keranjang.index') }}"
                           class="btn btn-secondary w-100 mt-3">

                            <i class="fa fa-arrow-left"></i>
                            Kembali ke Keranjang

                        </a>

                    </div>

                </div>

            </div>

        </div>
    </section>
    <!-- END CHECKOUT -->

@endsection
