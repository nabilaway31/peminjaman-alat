<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Pena Ilmu</title>

    <link rel="shortcut icon" type="image/png" href="{{ asset('template-admin/src/assets/images/logos/looo.png') }}" />
    <link rel="stylesheet" href="{{ asset('template-admin/src/assets/css/styles.min.css') }}" />
    
    <style>
        /* CSS Tambahan untuk merampingkan card */
        .card {
            max-width: 400px; /* Batas lebar maksimal card */
            margin: auto;
        }
        .logo-img img {
            max-height: 100px; /* Memperkecil logo agar proporsional */
            width: auto;
        }
    </style>
</head>

<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <div class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-5 col-xl-3">
                        <div class="card mb-0 shadow-lg border-0 rounded-4">
                            <div class="card-body p-4">
                                <a href="#" class="text-nowrap logo-img text-center d-block py-3 w-100">
                                    <img src="{{ asset('template-admin/src/assets/images/logos/looo.png') }}" alt="Logo Aplikasi">
                                </a>

                                <p class="text-center text-muted small fw-bold mb-4">Sistem Peminjaman Alat</p>

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-semibold" style="font-size: 13px;">Email Address</label>
                                        <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror"
                                            id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4">
                                        <label for="password" class="form-label fw-semibold" style="font-size: 13px;">Password</label>
                                        <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" 
                                            id="password" name="password" required placeholder="••••••••">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                                            <label class="form-check-label text-dark small" for="remember_me">
                                                Ingat perangkat ini
                                            </label>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn w-100 py-2 fs-4 mb-2 rounded-2 text-white fw-bold" 
                                            style="background-color: #1e3a8a; border-color: #1e3a8a;">
                                        Sign In
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div> 