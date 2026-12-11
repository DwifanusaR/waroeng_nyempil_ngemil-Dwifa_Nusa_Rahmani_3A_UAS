
<!DOCTYPE html>
<html lang="id">

<head>

    <!-- ==========================================
         START: META
    ========================================== -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Admin Waroeng Nyempil Ngemil">
    <meta name="author" content="Admin Waroeng Nyempil Ngemil">

    <title>@yield('title', 'Dashboard') - Waroeng Nyempil Ngemil</title>
    <!-- END META -->


    <!-- ==========================================
         START: FAVICON
    ========================================== -->
    <link rel="icon" type="image/png"
        href="{{ asset('assetsAdmin/images/favicon.ico') }}">
    <!-- END FAVICON -->


    <!-- ==========================================
         START: CSS
    ========================================== -->
    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/css/main.css') }}">

    @stack('styles')
    <!-- END CSS -->

</head>

<body>

    <!-- ==========================================
         START: SIDEBAR
    ========================================== -->
    @include('layout.sidebar-admin')
    <!-- END SIDEBAR -->


    <!-- ==========================================
         START: MAIN CONTENT AREA
    ========================================== -->
    <div class="main-wrapper">


        <!-- ==========================================
             START: TOP NAVBAR
        ========================================== -->
        <header class="navbar-custom">

            <div class="navbar-left">

                <!-- Desktop sidebar toggle -->
                <button
                    class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                    id="desktop-sidebar-toggle"
                    aria-label="Minimize Sidebar">

                    <i class="bi bi-chevron-bar-left"></i>

                </button>


                <!-- Mobile sidebar toggle -->
                <button
                    class="sidebar-toggle-btn me-2"
                    id="sidebar-toggle"
                    aria-label="Toggle Navigation">

                    <i class="bi bi-list"></i>

                </button>


                <!-- Quick Actions -->
                <div class="dropdown ms-2">

                    <button
                        class="btn-quick-action dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="quick-actions-dropdown">

                        <i class="bi bi-plus-lg"></i>
                        <span>Create</span>

                    </button>


                    <ul
                        class="dropdown-menu dropdown-menu-quick-action"
                        aria-labelledby="quick-actions-dropdown">

                        <li class="dropdown-header">
                            Quick Action Shortcuts
                        </li>

                        <li>
                            <a class="dropdown-item"
                                href="{{ route('admin.data-makanan.create') }}">
                                <i class="bi bi-plus-circle"></i>
                                Tambah Makanan
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                                href="{{ route('admin.kategori.create') }}">
                                <i class="bi bi-tags"></i>
                                Tambah Kategori
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-receipt"></i>
                                Transaksi Baru
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item" href="#">
                                <i class="bi bi-gear"></i>
                                Pengaturan Sistem
                            </a>
                        </li>

                    </ul>

                </div>

            </div>


            <!-- Navbar Search -->
            <form
                action="{{ route('admin.data-makanan.index') }}"
                method="GET"
                class="navbar-search-wrapper">

                <input
                    type="text"
                    name="q"
                    class="navbar-search-input"
                    placeholder="Cari data makanan..."
                    id="main-search"
                    value="{{ request('q') }}">

                <button
                    type="submit"
                    class="navbar-search-btn"
                    aria-label="Search">

                    <i class="bi bi-search"></i>

                </button>

            </form>


            <!-- Navbar Actions -->
            <div class="navbar-actions">


                <!-- Fullscreen -->
                <button
                    class="navbar-action-btn me-1"
                    aria-label="Toggle Fullscreen"
                    id="btn-fullscreen">

                    <i class="bi bi-arrows-fullscreen"></i>

                </button>


                <!-- Notifications -->
                <div class="dropdown">

                    <button
                        class="navbar-action-btn dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="btn-notifications"
                        data-bs-auto-close="outside">

                        <i class="bi bi-bell"></i>
                        <span class="navbar-action-badge"></span>

                    </button>


                    <div
                        class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0"
                        aria-labelledby="btn-notifications">

                        <div class="notification-header">

                            <h6 class="notification-title">
                                Notifikasi
                            </h6>

                            <button
                                class="btn-clear-all"
                                type="button">

                                Tandai sudah dibaca

                            </button>

                        </div>


                        <div class="notification-list">

                            <a href="#" class="notification-item">

                                <div class="notification-icon bg-success text-white">
                                    <i class="bi bi-wallet2"></i>
                                </div>

                                <div class="notification-content">

                                    <p class="notification-text">
                                        Transaksi baru diterima
                                    </p>

                                    <span class="notification-time">
                                        Baru saja
                                    </span>

                                </div>

                                <span class="notification-unread-dot"></span>

                            </a>


                            <a href="#" class="notification-item">

                                <div class="notification-icon bg-primary text-white">
                                    <i class="bi bi-person-plus-fill"></i>
                                </div>

                                <div class="notification-content">

                                    <p class="notification-text">
                                        Pengguna baru terdaftar
                                    </p>

                                    <span class="notification-time">
                                        1 jam lalu
                                    </span>

                                </div>

                                <span class="notification-unread-dot"></span>

                            </a>


                            <a href="#" class="notification-item">

                                <div class="notification-icon bg-warning text-dark">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>

                                <div class="notification-content">

                                    <p class="notification-text">
                                        Stok makanan hampir habis
                                    </p>

                                    <span class="notification-time">
                                        3 jam lalu
                                    </span>

                                </div>

                            </a>

                        </div>


                        <a href="#" class="notification-footer">
                            Lihat Semua Notifikasi
                        </a>

                    </div>

                </div>


                <!-- Profile -->
                <div class="dropdown ms-2">

                    <button
                        class="navbar-profile-btn dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="profile-dropdown">

                        <img
                            src="{{ asset('assetsAdmin/images/avatar.png') }}"
                            alt="Profile Image"
                            class="navbar-profile-img">

                        <span class="navbar-profile-name d-none d-md-inline">{{ Auth::user()->name }}</span>

                        <i class="bi bi-chevron-down navbar-profile-caret"></i>

                    </button>


                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
                        <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li>

                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i> Profil Saya
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('user.beranda') }}">
                                <i class="bi bi-house"></i> Lihat Website
                            </a>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
                            </form>
                        </li>
                    </ul>

                </div>

            </div>

        </header>
        <!-- END TOP NAVBAR -->


        <!-- ==========================================
             START: PAGE HEADER
        ========================================== -->
        <div class="page-header">

            <div>

                <h1 class="page-title">
                    @yield('title')
                </h1>

                <p class="page-subtitle">
                    @yield('subtitle')
                </p>

            </div>

        </div>
        <!-- END PAGE HEADER -->


        <!-- ==========================================
             START: PAGE CONTENT
        ========================================== -->
        <main class="page-content">

            @yield('content')

        </main>
        <!-- END PAGE CONTENT -->


        <!-- ==========================================
             START: FOOTER
        ========================================== -->
        <footer class="footer-custom">

            <div class="footer-left">

                <span class="footer-logo">
                    <i class="bi bi-shop"></i>
                    Waroeng Nyempil Ngemil
                </span>

                <span class="footer-separator">|</span>

                <span class="footer-copy">
                    &copy; 2026 Waroeng Nyempil Ngemil
                </span>

            </div>


            <div class="footer-right">

                <ul class="footer-links">

                    <li>
                        <a href="{{ route('user.beranda') }}"
                            class="footer-link">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.data-makanan.index') }}"
                            class="footer-link">
                            Data Makanan
                        </a>
                    </li>

                    <li>
                        <a href="#" class="footer-link">
                            Transaksi
                        </a>
                    </li>

                    <li>
                        <a href="#" class="footer-link">
                            Bantuan
                        </a>
                    </li>

                </ul>

            </div>

        </footer>
        <!-- END FOOTER -->


    </div>
    <!-- END MAIN CONTENT AREA -->


    <!-- ==========================================
         START: JAVASCRIPT
    ========================================== -->
    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.min.js') }}"></script>

    <script src="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>

    <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>

    @stack('scripts')
    <!-- END JAVASCRIPT -->

</body>

</html>
