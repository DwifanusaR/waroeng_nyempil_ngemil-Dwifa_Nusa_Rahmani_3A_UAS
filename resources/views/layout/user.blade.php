<!DOCTYPE html>
<html lang="id">
<head>

    <!-- ==========================================
    START: META
    ========================================== -->

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="Waroeng Nyempil Ngemil - Aneka makanan dan camilan lezat">
    <meta name="keywords" content="makanan, camilan, katalog, waroeng, ngemil">

    <!-- SITE TITLE -->
    <title>@yield('title', 'Waroeng Nyempil Ngemil')</title>

    <!-- ==========================================
    START: CSS
    ========================================== -->

    <link rel="stylesheet" href="{{ asset('assetsUser/bootstrap/css/bootstrap.min.css') }}">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Jost:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assetsUser/fonts/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/fonts/themify-icons.css') }}">

    <!-- OWL CAROUSEL -->
    <link rel="stylesheet" href="{{ asset('assetsUser/owlcarousel/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsUser/owlcarousel/css/owl.theme.css') }}">

    <!-- MOBILE MENU -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/jquery-simple-mobilemenu.css') }}">

    <!-- MAGNIFIC CSS -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/magnific-popup.css') }}">

    <!-- ANIMATE CSS -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/animate.css') }}">

    <!-- ORIGINAL STYLE CSS -->
    <link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">

    <!-- ==========================================
    START: CUSTOM STYLE WAROENG NYEMPIL NGEMIL
    ========================================== -->

    <style>

        :root {
            --primary: #70432e;
            --primary-dark: #56311f;
            --secondary: #70432e;
            --dark: #38251c;
            --cream: #fffaf2;
            --light: #f6eadb;
            --text: #69564a;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            margin: 0;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Jost', sans-serif;
            color: var(--dark);
            font-weight: 700;
        }

        a {
            text-decoration: none;
            transition: .3s;
        }

        /* ==========================================
        START: NAVBAR
        ========================================== */

        #navigation {
            background: #fffaf2 !important;
            padding: 12px 0;
            box-shadow: 0 3px 18px rgba(80, 45, 20, .08);
            border-bottom: 1px solid #eee1d2;
        }

        #navigation .container-fluid {
            max-width: 1400px;
            padding: 0 30px;
        }

        .site-logo a {
            color: var(--primary-dark);
            font-family: 'Jost', sans-serif;
            font-size: 23px;
            font-weight: 800;
            white-space: nowrap;
        }

        .site-logo a:hover {
            color: #9b7256;
        }

        /* MERAPIKAN POSISI MENU DAN LOGO */
        #navigation .row > .col-20:first-child {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #navigation .menu-dots {
            margin-right: 0;
            flex-shrink: 0;
        }

        #navigation .menu-dots button {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            line-height: 1;
        }

        #navigation .site-logo {
            display: flex;
            align-items: center;
        }

        #navigation .site-logo a {
            line-height: 1.2;
        }

        #main-menu ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        #main-menu ul li {
            display: inline-block;
            margin: 0 16px;
        }

        #main-menu ul li a {
            color: var(--dark);
            font-size: 15px;
            font-weight: 700;
        }

        #main-menu ul li a:hover {
            color: #9b7256;
        }

        .header-btn {
            color: var(--secondary);
            font-weight: 700;
        }

        .header-btn:hover {
            color: #9b7256;
        }

         /* ==========================================
        START: THREE DOT MENU
        ========================================== */

        .menu-dots {
            position: relative;
            display: inline-block;
            margin-right: 10px;
        }

        .menu-dots button {
            background: transparent;
            border: none;
            color: var(--dark);
            font-size: 23px;
            padding: 8px 12px;
            cursor: pointer;
        }

        .menu-dots-content {
            display: none;
            position: absolute;
            top: 45px;
            left: 0;
            min-width: 180px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .12);
            z-index: 999;
        }

        .menu-dots-content a {
            display: block;
            padding: 12px 16px;
            color: var(--dark);
        }

        .menu-dots-content a:hover {
            background: var(--light);
        }

        .menu-dots-content.show {
            display: block;
        }

        /* ==========================================
        START: BUTTON
        ========================================== */

        .btn_one {
            display: inline-block;
            background: var(--primary);
            color: white !important;
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: 700;
            transition: .3s;
        }

        .btn_one:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }

        .btn,
        button {
            border-radius: 10px;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* ==========================================
        START: SECTION TITLE
        ========================================== */

        .section-top {
            background: linear-gradient(120deg, #56311f, #9b7256);
            padding: 75px 0;
            position: relative;
        }

        .section-top h1 {
            color: #fff;
            font-size: 42px;
            font-weight: 800;
        }

        .section-top ul {
            padding: 0;
            margin: 12px 0 0;
            list-style: none;
        }

        .section-top ul li {
            display: inline-block;
            color: #f6eadb;
        }

        .section-top ul li a {
            color: #fff;
        }

        /* ==========================================
        START: FOOD CARD
        ========================================== */

        .single_course {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(80, 45, 20, .08);
            padding: 15px;
            margin-bottom: 30px;
            transition: .3s;
        }

        .single_course:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(80, 45, 20, .14);
        }

        .single_c_img {
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .single_c_img img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .single_c_img span {
            background: var(--primary);
            color: #fff;
            border-radius: 20px;
            padding: 7px 14px;
            font-weight: 700;
        }

        .single_course h4 {
            margin-top: 15px;
            font-size: 21px;
        }

        .single_course h4 a {
            color: var(--dark);
        }

        .single_course h4 a:hover {
            color: #9b7256;
        }

        .single_course .fa-star {
            color: #d9a34d;
            margin-top: 12px;
        }

        .single_course .price {
            color: var(--primary);
            font-size: 17px;
            font-weight: 800;
            margin-top: 12px;
        }

        /* ==========================================
        START: SECTION PADDING
        ========================================== */

        .section-padding {
            padding: 65px 0;
        }

        /* ==========================================
        START: FOOTER
        ========================================== */

        .footer {
            background: #38251c;
            padding: 45px 0 25px;
        }

        .single_footer {
            margin-bottom: 20px;
        }

        .footer-brand {
            display: inline-block;
            color: #fffaf2;
            font-family: 'Jost', sans-serif;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .footer-brand:hover {
            color: #d9b99d;
        }

        .single_footer p {
            color: #e0cdbd;
            line-height: 1.8;
            font-size: 14px;
        }

        .social_profile ul {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .social_profile ul li a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #593a2a;
            color: white;
        }

        .social_profile ul li a:hover {
            background: #9b7256;
        }

        /* ==========================================
        START: COPYRIGHT
        ========================================== */

        .foot_copy {
            background: #291a13;
            padding: 20px 0;
            text-align: center;
        }

        .footer_copyright p {
            color: #d8c4b5;
            margin: 0;
            font-size: 13px;
        }

        /* ==========================================
        START: RESPONSIVE
        ========================================== */

        @media (max-width: 991px) {

            #navigation .container-fluid {
                padding: 0 20px;
            }

            .site-logo a {
                font-size: 19px;
            }

            #main-menu ul li {
                margin: 0 8px;
            }

            .section-top {
                padding: 55px 0;
            }

            .section-top h1 {
                font-size: 32px;
            }

        }

        @media (max-width: 767px) {

            #navigation .container-fluid {
                padding: 0 15px;
            }

            #main-menu ul li {
                margin: 0 5px;
            }

            #main-menu ul li a {
                font-size: 12px;
            }

            .header-btn {
                font-size: 13px;
            }

            .section-padding {
                padding: 45px 0;
            }

            .single_c_img img {
                height: 210px;
            }

            .section-top h1 {
                font-size: 28px;
            }

            .social_profile ul {
                justify-content: flex-start;
            }

        }

        /* END RESPONSIVE */

        /* EFEK TOMBOL MASUK DAN DAFTAR */
.header-btn,
.btn_one {
    transform: none !important;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.header-btn:hover {
    color: #9b7256 !important;
    transform: none !important;
}

.btn_one:hover {
    background: #70432e !important;
    color: #FFF4E8 !important;
    transform: none !important;
    box-shadow: none !important;
}

.header-btn:active,
.btn_one:active {
    transform: none !important;
}

    </style>

    @stack('styles')

</head>

    <body data-spy="scroll" data-offset="80">

    <!-- ==========================================
    START: PRELOADER
    ========================================== -->


    <!-- END PRELOADER -->


    <!-- ==========================================
    START: NAVBAR
    ========================================== -->

    <div id="navigation" class="navbar-light bg-faded site-navigation">
        <div class="container-fluid">

            <div class="row">

                <!-- START BRAND -->
                <div class="col-20 align-self-center">

                    <div class="menu-dots">

                        <button type="button" id="menuDotsButton">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </button>

                        <div class="menu-dots-content" id="menuDotsContent">
                            <a href="#tentang-kami">Tentang Kami</a>
                            <a href="#media-sosial">Media Sosial</a>
                        </div>

                    </div>

                    <div class="site-logo">
                        <a href="{{ route('user.beranda') }}">
                            Waroeng Nyempil Ngemil
                        </a>
                    </div>

                </div>
                <!-- END COL -->


                <!-- START NAVIGATION -->
                <div class="col-60 d-flex text-center align-self-center justify-content-center">

                    <nav id="main-menu">
                        <ul>
                            <li>
                                <a href="{{ route('user.beranda') }}">Beranda</a>
                            </li>

                            <li>
                                <a href="{{ route('user.katalog-makanan') }}">Katalog Makanan</a>
                            </li>
                        </ul>
                    </nav>

                </div>
                <!-- END COL -->


                <!-- START LOGIN -->
                <!-- START LOGIN -->
<div class="col-20 d-none d-xl-block text-end align-self-center">

    @guest
        <a href="{{ route('login') }}" class="header-btn">
            <i class="fa-solid fa-user"></i> Masuk
        </a>


        <a href="{{ route('register') }}" class="btn_one"
           style="padding: 10px 18px;">
            Daftar
        </a>
    @endguest

    @auth
        @if (Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="header-btn">
                <i class="fa-solid fa-gauge"></i> Admin
            </a>
        @else
            <span class="header-btn">
                Halo, {{ Auth::user()->name }}
            </span>
        @endif

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn_one"
                    style="padding: 10px 18px;">
                Logout
                        </button>
                    </form>
                @endauth

            </div>

                <!-- END COL -->


                <!-- MOBILE MENU -->
                <ul class="mobile_menu">
    <li>
        <a href="{{ route('user.beranda') }}">Beranda</a>
    </li>

    <li>
        <a href="{{ route('user.katalog-makanan') }}">Katalog Makanan</a>
    </li>

    @guest
        <li><a href="{{ route('login') }}">Masuk</a></li>
        <li><a href="{{ route('register') }}">Daftar</a></li>
    @endguest

    @auth
        @if (Auth::user()->isAdmin())
            <li>
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            </li>
        @endif

        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        style="background: none; border: none; padding: 0; color: inherit;">
                    Logout
                </button>
            </form>
        </li>
    @endauth
</ul>

            </div>
            <!-- END ROW -->

        </div>
        <!-- END CONTAINER -->
    </div>

    <!-- END NAVBAR -->


    <!-- ==========================================
    START: MAIN CONTENT
    ========================================== -->

    @yield('content')

    <!-- END MAIN CONTENT -->

        <!-- ==========================================
    START: FOOTER
    ========================================== -->

    <div class="footer section-padding" id="tentang-kami">

        <div class="container">

            <div class="row">

                <div class="col-lg-3 col-sm-6 col-xs-12">
                    <div class="single_footer">

                        <a href="{{ route('user.beranda') }}" class="footer-brand">
                            Waroeng Nyempil Ngemil
                        </a>

                        <p>
                            Waroeng Nyempil Ngemil menyediakan berbagai pilihan makanan
                            dan camilan lezat dengan harga bersahabat.
                        </p>

                    </div>
                </div>
                <!-- END COL -->


                <div class="col-lg-3 col-sm-6 col-xs-12" id="media-sosial">

                    <div class="single_footer">

                        <div class="social_profile">
                            <ul>
                                <li>
                                    <a href="#">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>
                                </li>

                                <li>
                                    <a href="#">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                </li>

                                <li>
                                    <a href="#">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                    </div>

                </div>
                <!-- END COL -->

            </div>
            <!-- END ROW -->

        </div>
        <!-- END CONTAINER -->

    </div>

    <!-- END FOOTER -->


    <!-- ==========================================
    START: FOOTER COPYRIGHT
    ========================================== -->

    <div class="foot_copy">

        <div class="footer_copyright">
            <p>&copy; 2026 Waroeng Nyempil Ngemil. All Rights Reserved.</p>
        </div>

    </div>

    <!-- END COPYRIGHT -->

        <!-- ==========================================
    START: JAVASCRIPT
    ========================================== -->

    <!-- JQUERY -->
    <script src="{{ asset('assetsUser/js/jquery-1.12.4.min.js') }}"></script>

    <!-- BOOTSTRAP -->
    <script src="{{ asset('assetsUser/bootstrap/js/bootstrap.min.js') }}"></script>

    <!-- MODERNIZR -->
    <script src="{{ asset('assetsUser/js/modernizr-2.8.3.min.js') }}"></script>

    <!-- MOBILE MENU -->
    <script src="{{ asset('assetsUser/js/jquery-simple-mobilemenu.js') }}"></script>

    <!-- OWL CAROUSEL -->
    <script src="{{ asset('assetsUser/owlcarousel/js/owl.carousel.min.js') }}"></script>

    <!-- MAGNIFIC POPUP -->
    <script src="{{ asset('assetsUser/js/jquery.magnific-popup.min.js') }}"></script>

    <!-- COUNT TO -->
    <script src="{{ asset('assetsUser/js/jquery.inview.min.js') }}"></script>

    <!-- SCROLL TOP -->
    <script src="{{ asset('assetsUser/js/scrolltopcontrol.js') }}"></script>

    <!-- WOW -->
    <script src="{{ asset('assetsUser/js/wow.min.js') }}"></script>

    <!-- MAIN SCRIPTS -->
    <script src="{{ asset('assetsUser/js/scripts.js') }}"></script>


    <!-- ==========================================
    START: THREE DOT MENU SCRIPT
    ========================================== -->

    <script>

        const menuButton = document.getElementById('menuDotsButton');
        const menuContent = document.getElementById('menuDotsContent');

        menuButton.addEventListener('click', function () {
            menuContent.classList.toggle('show');
        });

        document.addEventListener('click', function (event) {

            if (!menuButton.contains(event.target) &&
                !menuContent.contains(event.target)) {

                menuContent.classList.remove('show');

            }

        });

    </script>

    <!-- END THREE DOT MENU SCRIPT -->


    @stack('scripts')

</body>
</html>