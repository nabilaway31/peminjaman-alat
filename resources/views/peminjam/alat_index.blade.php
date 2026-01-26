@extends('admin.layouts.app')

@section('css')
<style>
    .alat-card {
        transition: transform .2s ease-in-out, box-shadow .2s ease-in-out;
        border-radius: 12px;
        overflow: hidden;
    }
    .alat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,.12), 0 4px 8px rgba(0,0,0,.06);
    }
    .alat-card .card-img-top {
        height: 180px;
        object-fit: cover;
        background-color: #f8f9fa;
    }
    .alat-card .card-body {
        padding: 1.25rem;
    }
    .alat-card .badge {
        font-size: 0.8rem;
        padding: 0.5em 0.75em;
    }
    .alat-card .card-title {
        font-weight: 600;
        color: #343a40;
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-2">Daftar Alat Tersedia</h5>
        <p class="text-muted mb-4">Silakan pilih alat yang ingin Anda gunakan. Pastikan stok tersedia sebelum mengajukan peminjaman.</p>

        <div class="row">
            @forelse ($alats as $alat)
                <div class="col-md-4 mb-4">
                    <div class="card alat-card h-100">
                        {{-- <img src="https://via.placeholder.com/400x300.png/007bff/FFFFFF?text={{ urlencode($alat->nama_alat) }}" class="card-img-top" alt="{{ $alat->nama_alat }}"> --}}
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2">{{ $alat->nama_alat }}</h5>
                            <p class="card-text text-muted small mb-3 flex-grow-1">
                                <i class="ti ti-category me-1"></i>{{ $alat->kategori }}
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <small class="d-block text-muted">Stok:</small>
                                    <span class="badge {{ $alat->jumlah_tersedia > 0 ? 'bg-light-success text-success' : 'bg-light-danger text-danger' }} fw-semibold">
                                        {{ $alat->jumlah_tersedia }} Unit
                                    </span>
                                </div>
                                <div>
                                    <small class="d-block text-muted">Kondisi:</small>
                                    <span class="badge bg-light-info text-info fw-semibold">{{ ucfirst($alat->kondisi) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="ti ti-mood-empty" style="font-size: 3rem; color: #adb5bd;"></i>
                    <h5 class="mt-3">Tidak Ada Alat Tersedia</h5>
                    <p class="text-muted">Maaf, saat ini tidak ada alat yang tersedia untuk dipinjam.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection