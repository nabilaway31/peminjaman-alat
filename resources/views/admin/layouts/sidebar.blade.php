<aside class="left-sidebar">
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between" style="padding: 20px 24px;">
            <a href="#" class="text-nowrap logo-img">
                <img src="{{ asset('template-admin/src/assets/images/logos/logo-pena.png') }}" width="150" alt="Logo" />
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>

        {{-- INFO PROFIL USER --}}
        <div class="px-4 mb-4">
            <div class="d-flex align-items-center p-3 rounded-4 shadow-sm" 
                 style="background-color: var(--secondary-role-color); border: 1px solid rgba(0,0,0,0.05);">
                <div class="hide-menu">
                    <h6 class="mb-0 fw-bolder" style="color: var(--primary-role-color); font-size: 14px; letter-spacing: -0.3px;">
                        {{ Auth::user()->name }}
                    </h6>
                    <span class="badge mt-1" style="background-color: var(--primary-role-color); font-size: 10px; padding: 2px 8px;">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>
            </div>
        </div>
        
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav" class="mb-5">
                {{-- TAMPILAN MENU UNTUK ADMIN & PETUGAS --}}
                @if (Auth::user()->role != 'peminjam')
                    <li class="sidebar-item {{ Request::is('dashboard') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <span class="hide-menu">Dashboard</span>
                        </a>
                    </li>
                @endif
                
                {{-- MENU KHUSUS ADMIN --}}
                @if (Auth::user()->role == 'admin')
                    <li class="sidebar-item {{ Request::is('admin/users*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <span class="hide-menu">Data Users</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('admin/alats*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/alats*') ? 'active' : '' }}" href="{{ route('alats.index') }}">
                            <span class="hide-menu">Data Alat</span>
                        </a>
                    </li>
                   
                    
                    <li class="sidebar-item {{ Request::is('admin/peminjamans*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/peminjamans*') ? 'active' : '' }}" href="{{ route('peminjamans.index') }}">
                            <span class="hide-menu">Data Peminjaman</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('admin/pengembalians*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/pengembalians*') ? 'active' : '' }}" href="{{ route('pengembalians.index') }}">
                            <span class="hide-menu">Data Pengembalian</span>
                        </a>
                    </li>

                {{-- MENU KHUSUS PETUGAS --}}
                @elseif (Auth::user()->role == 'petugas')
                    
                    <li class="sidebar-item {{ Request::is('admin/alats*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/alats*') ? 'active' : '' }}" href="{{ route('alats.index') }}">
                            <span class="hide-menu">Data Alat</span>
                        </a>
                    </li>
                    
                    
                    <li class="sidebar-item {{ Request::is('admin/peminjamans*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/peminjamans*') ? 'active' : '' }}" href="{{ route('peminjamans.index') }}">
                            <span class="hide-menu">Data Peminjaman</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('admin/pengembalians*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('admin/pengembalians*') ? 'active' : '' }}" href="{{ route('pengembalians.index') }}">
                            <span class="hide-menu">Data Pengembalian</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('persetujuan*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('persetujuan*') ? 'active' : '' }}" href="{{ route('persetujuan.index') }}">
                            <span class="hide-menu">Persetujuan</span>
                        </a>
                    </li>
                    
                    <li class="sidebar-item {{ Request::is('petugas/laporan*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('petugas/laporan*') ? 'active' : '' }}" href="{{ route('persetujuan.laporan') }}">
                            <span class="hide-menu">Laporan</span>
                        </a>
                    </li>

                {{-- MENU KHUSUS PEMINJAM --}}
                @elseif (Auth::user()->role == 'peminjam')
                    
                    <li class="sidebar-item {{ Request::is('peminjam/alat*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('peminjam/alat*') ? 'active' : '' }}" href="{{ route('peminjam.alat.index') }}">
                            <span class="hide-menu">Daftar Alat</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('peminjam/peminjaman*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('peminjam/peminjaman*') ? 'active' : '' }}" href="{{ route('peminjam.peminjaman.index') }}">
                            <span class="hide-menu">Peminjaman Saya</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::is('peminjam/pengembalian*') ? 'selected' : '' }}">
                        <a class="sidebar-link {{ Request::is('peminjam/pengembalian*') ? 'active' : '' }}" href="{{ route('peminjam.pengembalian.index') }}">
                            <span class="hide-menu">Pengembalian Saya</span>
                        </a>
                    </li>
                @endif

                {{-- TOMBOL LOGOUT --}}
                <li class="nav-small-cap mt-4">
                    <span class="hide-menu text-uppercase fw-bold" style="font-size: 11px;">Logout</span>
                </li>
                <li class="sidebar-item mt-2 mb-4">
                    <form id="logout-sidebar" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <a class="sidebar-link bg-danger text-white mx-3 rounded-3 shadow-sm" href="javascript:void(0)" 
                       onclick="event.preventDefault(); document.getElementById('logout-sidebar').submit();"
                       style="background: linear-gradient(45deg, #ff4d4d, #f44336) !important; border: none; transition: 0.3s; justify-content: center;">
                        <span class="hide-menu fw-bold">Keluar Aplikasi</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>