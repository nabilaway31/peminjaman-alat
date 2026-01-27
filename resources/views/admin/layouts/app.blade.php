<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pena Ilmu - {{ $title ?? 'Dashboard' }}</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('template-admin/src/assets/images/logos/looo.png') }}" />
    <link rel="stylesheet" href="{{ asset('template-admin/src/assets/css/styles.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
    
    <style>
        @php
            $role = Auth::user()->role; // Sesuaikan dengan nama field di database kamu
            $primary = '#5d87ff'; // Default Blue (Admin)
            $secondary = '#ecf2ff';

            if ($role == 'petugas') {
                $primary = '#13deb9'; // Emerald/Green
                $secondary = '#e6fffa';
            } elseif ($role == 'peminjam') {
                $primary = '#763ead'; // Purple/Violet
                $secondary = '#f2edfa';
            }
        @endphp

        :root {
            --primary-role-color: {{ $primary }};
            --secondary-role-color: {{ $secondary }};
        }

        /* Override warna template agar mengikuti variabel di atas */
        .left-sidebar, .sidebar-nav ul .sidebar-item.selected>.sidebar-link {
            border-right: 3px solid var(--primary-role-color) !important;
        }
        .sidebar-nav ul .sidebar-item.selected>.sidebar-link, 
        .sidebar-nav ul .sidebar-item .sidebar-link:hover {
            background-color: var(--primary-role-color) !important;
            color: white !important;
        }
        .btn-primary {
            background-color: var(--primary-role-color) !important;
            border-color: var(--primary-role-color) !important;
        }
    </style>
    
    @yield('css')
</head>

<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        
        @include('admin.layouts.sidebar')
        <div class="body-wrapper">
            @include('admin.layouts.header')
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>
    
    <script src="{{ asset('template-admin/src/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/js/app.min.js') }}"></script>
    <script src="{{ asset('template-admin/src/assets/libs/simplebar/dist/simplebar.js') }}"></script>
    @yield('js')
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        @if (session('status'))
            swal({
                title: '{{ session('title') }}',
                text: '{{ session('message') }}',
                icon: '{{ session('status') }}',
            });
        @endif
    </script>
</body>
</html>