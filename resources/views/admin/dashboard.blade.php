
@extends('layout.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman dashboard admin')
@section('content')

    <div class="row g-4">

        <!-- Total Makanan -->
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">

                <div class="card-body d-flex align-items-center justify-content-between">

                    <div>
                        <h6 class="card-title">Total Makanan</h6>
                        <h3 class="card-value">{{ $totalMakanan }}</h3>
                    </div>

                    <i class="bi bi-egg-fried card-icon text-primary"></i>

                </div>

            </div>
        </div>


        <!-- Makanan Tersedia -->
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">

                <div class="card-body d-flex align-items-center justify-content-between">

                    <div>
                        <h6 class="card-title">Makanan Tersedia</h6>
                        <h3 class="card-value">{{ $makananTersedia }}</h3>
                    </div>

                    <i class="bi bi-check-circle card-icon text-success"></i>

                </div>

            </div>
        </div>


        <!-- Makanan Habis -->
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">

                <div class="card-body d-flex align-items-center justify-content-between">

                    <div>
                        <h6 class="card-title">Makanan Habis</h6>
                        <h3 class="card-value">{{ $makananHabis }}</h3>
                    </div>

                    <i class="bi bi-x-circle card-icon text-danger"></i>

                </div>

            </div>
        </div>


        <!-- Transaksi Hari Ini -->
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">

                <div class="card-body d-flex align-items-center justify-content-between">

                    <div>
                        <h6 class="card-title">Transaksi Hari Ini</h6>
                        <h3 class="card-value">{{ $transaksiHariIni }}</h3>
                    </div>

                    <i class="bi bi-receipt card-icon text-warning"></i>

                </div>

            </div>
        </div>

    </div>

@endsection
