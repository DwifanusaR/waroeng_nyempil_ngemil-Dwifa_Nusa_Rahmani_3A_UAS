
<!-- ==========================================
     START: Sidebar Component
========================================== -->

<div class="sidebar-wrapper" id="sidebar">

    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-shop"></i>
        <span>Waroeng Nyempil Ngemil</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">

        <div class="sidebar-menu-section">

            <div class="sidebar-menu-title">MENU UTAMA</div>

            <!-- Dashboard -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>

                    </a>
                </li>

                <!-- Data Makanan -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.data-makanan.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.data-makanan.*') ? 'active' : '' }}">

                        <i class="bi bi-egg-fried"></i>
                        <span>Data Makanan</span>

                    </a>
                </li>

                <!-- Data Kategori -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.kategori.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">

                        <i class="bi bi-tags"></i>
                        <span>Data Kategori</span>

                    </a>
                </li>

                <!-- Transaksi -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.transaksi.index') }}"
                    class="sidebar-menu-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">

                        <i class="bi bi-receipt"></i>
                        <span>Transaksi</span>

                    </a>
                </li>

                <!-- Pengguna -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.pengguna.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">

                        <i class="bi bi-people"></i>
                        <span>Pengguna</span>

                    </a>
                </li>

            </ul>

            <div class="sidebar-menu-title mt-4">PENGATURAN</div>

            <ul class="sidebar-menu-list">

                <!-- Profil -->
                <li class="sidebar-menu-item">
                    <a href="{{ route('profile.edit') }}"
                       class="sidebar-menu-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">

                        <i class="bi bi-person-circle"></i>
                        <span>Profil</span>

                    </a>
                </li>

            </ul>

        </div>

    </div>

    <!-- Sidebar Profile -->
    <div class="sidebar-profile">

        <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
             alt="Administrator"
             class="sidebar-profile-img">

        <div class="sidebar-profile-info">

            <div class="sidebar-profile-name">
                {{ Auth::user()->name }}
            </div>

            <div class="sidebar-profile-email">
                {{ Auth::user()->email }}
            </div>

        </div>

    </div>

</div>

<!-- ==========================================
     END: Sidebar Component
========================================== -->
