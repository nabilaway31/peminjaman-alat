<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="./index.html" class="text-nowrap logo-img">
                <img src="{{ asset('template-admin/src/assets/images/logos/logo-pena.png') }}" width="180"
                    alt="Logo" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                {{-- TAMPILAN MENU UNTUK ADMIN --}}
                @if (Auth::user()->role != 'peminjam')
                    
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Home</span>
                    </li>
                    <li class="sidebar-item {{ Request::is('dashboard') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}" aria-expanded="false">
                            <span><i class="ti ti-layout-dashboard"></i></span>
                            <span class="hide-menu">Dashboard</span>
                        </a>
                    </li>
                @endif
                
                @if (Auth::user()->role == 'admin')

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Datamaster</span>
                    </li>

                    <li class="sidebar-item {{ Request::is('admin/users*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/users*') ? 'active' : '' }}"
                            href="{{ route('users.index') }}" aria-expanded="false">
                            <span><i class="ti ti-users"></i></span>
                            <span class="hide-menu">Data Users</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('admin/alats*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/alats*') ? 'active' : '' }}"
                            href="{{ route('alats.index') }}" aria-expanded="false">
                            <span><i class="ti ti-box"></i></span>
                            <span class="hide-menu">Data Alat</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Transaksi</span>
                    </li>

                    <li class="sidebar-item {{ Request::is('admin/peminjamans*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/peminjamans*') ? 'active' : '' }}"
                            href="{{ route('peminjamans.index') }}" aria-expanded="false">
                            <span><i class="ti ti-shopping-cart"></i></span>
                            <span class="hide-menu">Data Peminjaman</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ Request::is('admin/pengembalians*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/pengembalians*') ? 'active' : '' }}"
                            href="{{ route('pengembalians.index') }}" aria-expanded="false">
                            <span><i class="ti ti-arrow-back-up"></i></span>
                            <span class="hide-menu">Data Pengembalian</span>
                        </a>
                    </li>

                @elseif (Auth::user()->role == 'petugas')

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Datamaster</span>
                    </li>
                    
                    <li class="sidebar-item {{ Request::is('admin/alats*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/alats*') ? 'active' : '' }}"
                            href="{{ route('alats.index') }}" aria-expanded="false">
                            <span><i class="ti ti-box"></i></span>
                            <span class="hide-menu">Data Alat</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Transaksi</span>
                    </li>

                    <li class="sidebar-item {{ Request::is('admin/peminjamans*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/peminjamans*') ? 'active' : '' }}"
                            href="{{ route('peminjamans.index') }}" aria-expanded="false">
                            <span><i class="ti ti-shopping-cart"></i></span>
                            <span class="hide-menu">Data Peminjaman</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ Request::is('admin/pengembalians*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/pengembalians*') ? 'active' : '' }}"
                            href="{{ route('pengembalians.index') }}" aria-expanded="false">
                            <span><i class="ti ti-arrow-back-up"></i></span>
                            <span class="hide-menu">Data Pengembalian</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ Request::is('persetujuan*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('persetujuan*') ? 'active' : '' }}"
                            href="{{ route('persetujuan.index') }}" aria-expanded="false">
                            <span><i class="ti ti-checkbox"></i></span>
                            <span class="hide-menu">Persetujuan</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Report</span>
                    </li>

                    <li class="sidebar-item {{ Request::is('petugas/laporan*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('petugas/laporan*') ? 'active' : '' }}"
                            href="{{ route('persetujuan.laporan') }}" aria-expanded="false">
                            <span><i class="ti ti-report-money"></i></span>
                            <span class="hide-menu">Laporan</span>
                        </a>
                    </li>

                @elseif (Auth::user()->role == 'peminjam')

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Home</span>
                    </li>
                    
                    <li class="sidebar-item {{ Request::is('peminjam/alat*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('peminjam/alat*') ? 'active' : '' }}"
                            href="{{ route('peminjam.alat.index') }}" aria-expanded="false">
                            <span><i class="ti ti-box"></i></span>
                            <span class="hide-menu">Daftar Alat</span>
                        </a>
                    </li>

                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Transaksi</span>
                    </li>

                    <li class="sidebar-item {{ Request::is('peminjam/peminjaman*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('peminjam/peminjaman*') ? 'active' : '' }}"
                            href="{{ route('peminjam.peminjaman.index') }}" aria-expanded="false">
                            <span><i class="ti ti-shopping-cart"></i></span>
                            <span class="hide-menu">Peminjaman Saya</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ Request::is('peminjam/pengembalian*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('peminjam/pengembalian*') ? 'active' : '' }}"
                            href="{{ route('peminjam.pengembalian.index') }}" aria-expanded="false">
                            <span><i class="ti ti-arrow-back-up"></i></span>
                            <span class="hide-menu">Pengembalian Saya</span>
                        </a>
                    </li>

                @endif
            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>