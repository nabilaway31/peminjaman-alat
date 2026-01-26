@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Verifikasi Barang Kembali</h5>
        <p>Peminjam: <b>{{ $peminjaman->user->name }}</b></p>
        
        <form action="{{ route('persetujuan.prosesKembali', $peminjaman->id_peminjaman) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tanggal Dikembalikan</label>
                <input type="date" name="tanggal_dikembalikan" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kondisi Saat Kembali</label>
                    <select name="kondisi_kembali" class="form-select">
                        <option value="baik">Baik (Lengkap)</option>
                        <option value="rusak">Rusak / Hilang</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Denda (Isi 0 jika tidak ada)</label>
                    <input type="number" name="denda" class="form-control" value="0" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan Kondisi</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Lecet sedikit di bagian body"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Konfirmasi Selesai</button>
            <a href="{{ route('persetujuan.index') }}" class="btn btn-warning">Kembali</a>
        </form>
    </div>
</div>
@endsection