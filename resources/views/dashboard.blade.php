
@extends('layout.admin')

@section('content')

<div class="container-fluid">

    <!-- START JUDUL DASHBOARD -->
    <div class="mb-4">
        <h3>Dashboard</h3>
        <p class="text-muted">
            Selamat datang di Dashboard Admin Waroeng Nyempil Ngemil.
        </p>
    </div>
    <!-- END JUDUL DASHBOARD -->


    <!-- START KARTU DASHBOARD -->
    <div class="row">

        <!-- TOTAL MAKANAN -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Total Makanan</p>
                            <h3 class="fw-bold mb-0">
                                {{ $totalMakanan }}
                            </h3>
                        </div>

                        <i class="fas fa-utensils fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- END TOTAL MAKANAN -->


        <!-- MAKANAN TERSEDIA -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Makanan Tersedia</p>
                            <h3 class="fw-bold mb-0">
                                {{ $makananTersedia }}
                            </h3>
                        </div>

                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- END MAKANAN TERSEDIA -->


        <!-- MAKANAN HABIS -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Makanan Habis</p>
                            <h3 class="fw-bold mb-0">
                                {{ $makananHabis }}
                            </h3>
                        </div>

                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- END MAKANAN HABIS -->


        <!-- TRANSAKSI HARI INI -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-2">Transaksi Hari Ini</p>
                            <h3 class="fw-bold mb-0">
                                {{ $transaksiHariIni }}
                            </h3>
                        </div>

                        <i class="fas fa-shopping-cart fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- END TRANSAKSI HARI INI -->

    </div>
    <!-- END KARTU DASHBOARD -->

</div>

@endsection
