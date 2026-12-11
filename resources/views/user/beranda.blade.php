@extends('layout.user')

@section('title', 'Beranda - Waroeng Nyempil Ngemil')

@section('content')

    <!-- START HOME -->
    <section class="home-hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <div class="home-hero-content">

                        <span class="home-label">
                            Selamat Datang di Waroeng Nyempil Ngemil
                        </span>

                        <h1>
                            Ngemil Enak,
                            <span>Harga Bersahabat.</span>
                        </h1>

                        <p>
                            Temukan berbagai pilihan makanan dan camilan favorit
                            dengan rasa lezat dan harga yang ramah di kantong.
                        </p>

                        <form action="{{ route('user.katalog-makanan') }}"
                              method="GET"
                              class="home-search">

                            <input type="text"
                                   name="search"
                                   placeholder="Cari makanan favoritmu..."
                                   required>

                            <button type="submit">
                                Cari <i class="fa fa-search"></i>
                            </button>

                        </form>

                        <a href="{{ route('user.katalog-makanan') }}"
                           class="home-link">
                            Lihat Semua Menu
                            <i class="fa fa-arrow-right"></i>
                        </a>

                    </div>
                </div>
                <!-- END COL -->


                <!-- START HERO IMAGE -->
                <div class="col-lg-6">
                    <div class="home-hero-image">

                     <img src="{{ asset('gambar_makanan/Logo Beranda.png') }}"
                      alt="Logo Waroeng Nyempil Ngemil">

                        <div class="home-image-caption">
                            <span>Waktunya Ngemil!</span>
                            <h3>Enak, Praktis, Bersahabat</h3>
                        </div>

                    </div>
                </div>
                <!-- END HERO IMAGE -->

            </div>
            <!-- END ROW -->
        </div>
        <!-- END CONTAINER -->
    </section>
    <!-- END HOME -->


    <!-- START REKOMENDASI -->
    <section class="home-recommend">
        <div class="container">

            <div class="home-section-heading">
                <span>Menu Pilihan</span>
                <h2>Rekomendasi untuk Kamu</h2>
                <p>Yuk, temukan camilan dan minuman favoritmu!</p>
            </div>

            <div class="row">

                @forelse ($rekomendasi as $item)

                    <div class="col-lg-3 col-sm-6 mb-4">
                        <div class="home-menu-card">

                            <div class="home-menu-image">
                                <img src="{{ $item->gambar_url }}"
                                     alt="{{ $item->nama_menu }}">
                            </div>

                            <div class="home-menu-info">

                                <h4>{{ $item->nama_menu }}</h4>

                                <p>
                                    {{ $item->kategori->nama_kategori ?? 'Menu Makanan' }}
                                </p>

                                <div class="home-menu-bottom">
                                    <strong>
                                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                                    </strong>
                                </div>

                                <a href="{{ route('user.katalog-makanan') }}"
                                   class="home-menu-button">
                                    Lihat Menu
                                    <i class="fa fa-arrow-right"></i>
                                </a>

                            </div>

                        </div>
                    </div>
                    <!-- END COL -->

                @empty

                    <div class="col-12 text-center">
                        <p>Belum ada menu yang tersedia.</p>
                    </div>

                @endforelse

            </div>
            <!-- END ROW -->

            <div class="text-center mt-3">
                <a href="{{ route('user.katalog-makanan') }}"
                   class="home-all-menu">
                    Lihat Semua Makanan
                </a>
            </div>

        </div>
        <!-- END CONTAINER -->
    </section>
    <!-- END REKOMENDASI -->


    <!-- START COUNTER -->
    <section class="home-counter">
        <div class="container">
            <div class="row">

                <div class="col-6 col-lg-3">
                    <div class="home-counter-item">
                        <i class="fa fa-cutlery"></i>
                        <h3>15+</h3>
                        <p>Pilihan Menu</p>
                    </div>
                </div>
                <!-- END COL -->

                <div class="col-6 col-lg-3">
                    <div class="home-counter-item">
                        <i class="fa fa-coffee"></i>
                        <h3>Lezat</h3>
                        <p>Makanan dan Minuman</p>
                    </div>
                </div>
                <!-- END COL -->

                <div class="col-6 col-lg-3">
                    <div class="home-counter-item">
                        <i class="fa fa-heart"></i>
                        <h3>100%</h3>
                        <p>Dibuat dengan Sepenuh Hati</p>
                    </div>
                </div>
                <!-- END COL -->

                <div class="col-6 col-lg-3">
                    <div class="home-counter-item">
                        <i class="fa fa-shopping-cart"></i>
                        <h3>1</h3>
                        <p>Tempat Ngemil Favorit</p>
                    </div>
                </div>
                <!-- END COL -->

            </div>
            <!-- END ROW -->
        </div>
        <!-- END CONTAINER -->
    </section>
    <!-- END COUNTER -->


    <!-- START AJAKAN -->
    <section class="home-invitation">
        <div class="container text-center">

            <h2>Sudah Tahu Mau Ngemil Apa?</h2>

            <p>
                Jelajahi pilihan menu kami dan temukan favoritmu.
            </p>

            <a href="{{ route('user.katalog-makanan') }}">
                Jelajahi Katalog
            </a>

        </div>
        <!-- END CONTAINER -->
    </section>
    <!-- END AJAKAN -->


    <!-- START STYLE -->
    <style>

        /* HOME */

        .home-hero {
            background: #FFF4E8;
            padding: 75px 0;
        }

        .home-hero-content {
            padding: 25px 0;
        }

        .home-label {
            display: inline-block;
            color: #3C2113;
            background: #FFF4E8;
            border: 1px solid #3C2113;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .home-hero-content h1 {
            color: #3C2113;
            font-size: 48px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .home-hero-content h1 span {
            color: #3C2113;
        }

        .home-hero-content p {
            color: #3C2113;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        /* SEARCH */

        .home-search {
            display: flex;
            background: #FFF4E8;
            padding: 6px;
            border-radius: 10px;
            border: 1px solid #3C2113;
            margin-bottom: 20px;
        }

        .home-search input {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            padding: 12px;
            background: #FFF4E8;
            color: #3C2113;
        }

        .home-search input::placeholder {
            color: #3C2113;
            opacity: 0.7;
        }

        .home-search button {
            border: none;
            background: #3C2113;
            color: #FFF4E8;
            padding: 0 23px;
            border-radius: 7px;
        }

        .home-link {
            color: #3C2113;
            font-weight: 600;
        }

         /* HERO IMAGE */

        .home-hero-image {
            position: relative;
            height: auto;
            border-radius: 0;
            overflow: visible;
            background: transparent;
            border: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .home-hero-image img {
            display: block;
            width: 100%;
            max-width: 420px;
            height: 330px;
            object-fit: contain;
            padding: 0;
            margin: 0 auto;
        }

        .home-image-caption {
            position: static;
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            background: #3C2113;
            color: #FFF4E8;
            padding: 13px 18px;
            border-radius: 12px;
            text-align: center;
        }

        .home-image-caption span {
            display: block;
            font-size: 13px;
            color: #E8C9A8;
            margin-bottom: 4px;
        }

        .home-image-caption h3 {
            color: #FFF4E8;
            font-size: 19px;
            font-weight: 800;
            margin: 0;
        }

        /* REKOMENDASI */

       .home-recommend {
        background: #FFF4E8;
        padding: 20px 0 70px;
        margin-top: -45px;
    }

        .home-section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .home-section-heading span {
            color: #3C2113;
            font-weight: 600;
            font-size: 14px;
        }

        .home-section-heading h2 {
            color: #3C2113;
            font-weight: 800;
            margin: 8px 0;
        }

        .home-section-heading p {
            color: #3C2113;
        }

        .home-menu-card {
            height: 100%;
            background: #FFF4E8;
            border: 1px solid #3C2113;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(60, 33, 19, 0.10);
            transition: 0.3s;
        }

        .home-menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(60, 33, 19, 0.16);
        }

        .home-menu-image {
            height: 175px;
            overflow: hidden;
        }

        .home-menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .home-menu-info {
            padding: 18px;
        }

        .home-menu-info h4 {
            color: #3C2113;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .home-menu-info p {
            color: #3C2113;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .home-menu-bottom {
            color: #3C2113;
            margin-bottom: 15px;
        }

        .home-menu-button {
            display: block;
            text-align: center;
            background: #3C2113;
            color: #FFF4E8;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .home-menu-button:hover {
            background: #FFF4E8;
            color: #3C2113;
            border: 1px solid #3C2113;
        }

        .home-all-menu {
            display: inline-block;
            background: #3C2113;
            color: #FFF4E8;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 600;
        }

        .home-all-menu:hover {
            background: #FFF4E8;
            color: #3C2113;
            border: 1px solid #3C2113;
        }

        /* COUNTER */

        .home-counter {
            background: #FFF4E8;
            padding: 28px 0;
        }

        .home-counter-item {
            text-align: center;
            padding: 15px 5px;
        }

        .home-counter-item i {
            font-size: 25px;
            color: #3C2113;
            margin-bottom: 8px;
        }

        .home-counter-item h3 {
            font-size: 23px;
            font-weight: 800;
            color: #3C2113;
            margin-bottom: 3px;
        }

        .home-counter-item p {
            font-size: 13px;
            color: #3C2113;
            margin: 0;
        }

        /* AJAKAN */

        .home-invitation {
            background: #3C2113;
            padding: 55px 15px;
            color: #FFF4E8;
        }

        .home-invitation h2 {
            color: #FFF4E8;
            font-weight: 800;
        }

        .home-invitation p {
            color: #FFF4E8;
            margin: 12px 0 22px;
        }

        .home-invitation a {
            display: inline-block;
            background: #FFF4E8;
            color: #3C2113;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 700;
        }

        .home-invitation a:hover {
            background: #3C2113;
            color: #FFF4E8;
            border: 1px solid #FFF4E8;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {

            .home-hero {
                padding: 45px 0;
            }

            .home-hero-content h1 {
                font-size: 36px;
            }

            .home-hero-image {
                height: 300px;
                margin-top: 30px;
            }

        }

        @media (max-width: 576px) {

            .home-hero-content h1 {
                font-size: 31px;
            }

            .home-hero-image {
                height: 250px;
            }

            .home-recommend {
                padding: 45px 0;
            }

        }

    </style>
    <!-- END STYLE -->

    @push('styles')
            <style>

            /* MERAPIKAN AREA LOGO */
            .home-hero-image {
                border: none !important;
                background: transparent !important;
                box-shadow: none !important;
                padding: 0 !important;
                height: auto !important;
                overflow: visible !important;
            }

            /* LOGO TAMPIL UTUH */
            .home-hero-image img {
                display: block;
                width: 100%;
                height: 350px !important;
                object-fit: contain !important;
                object-position: center;
                border: none !important;
            }

            /* TULISAN DI BAWAH LOGO */
            .home-image-caption {
                position: static !important;
                width: 100%;
                margin-top: 15px;
                background: #3C2113 !important;
                border-radius: 12px;
                padding: 18px 20px;
            }

            /* WARNA TULISAN CAPTION */
            .home-image-caption span {
                color: #E8C9A8 !important;
            }

            .home-image-caption h3 {
                color: #FFF4E8 !important;
            }

            /* WARNA HERO LEBIH GELAP */
            .home-hero {
                background: #F3E2D0 !important;
            }

            /* WARNA REKOMENDASI */
            .home-recommend {
                background: #F3E2D0 !important;
            }

            </style>
            @endpush

@endsection