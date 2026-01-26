@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Form Pengajuan Peminjaman Alat</h5>
        <p class="text-muted small">Lengkapi data di bawah ini untuk mengajukan peminjaman. Petugas akan memverifikasi pengajuan Anda.</p>
        
        <form action="{{ route('peminjam.peminjaman.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Rencana Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control @error('tanggal_pinjam') is-invalid @enderror" 
                        value="{{ date('Y-m-d') }}" required>
                    @error('tanggal_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Rencana Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                        value="{{ old('tanggal_kembali') }}" required>
                    @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp / HP Aktif</label>
                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" 
                    placeholder="Contoh: 08123456789" value="{{ old('no_hp') }}" required>
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Lengkap (Untuk Pengiriman/Kontak)</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" 
                    rows="3" placeholder="Masukkan alamat lengkap Anda..." required>{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr class="my-4">
            <h6 class="fw-bold mb-3">Daftar Alat yang Ingin Dipinjam</h6>
            
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th width="60%">Pilih Alat</th>
                            <th width="25%">Jumlah</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="alat-container">
                        <tr class="alat-row">
                            <td>
                                <select name="alat_id[]" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih Alat --</option>
                                    @foreach($alats as $alat)
                                        <option value="{{ $alat->id_alat }}">
                                            {{ $alat->nama_alat }} (Tersedia: {{ $alat->jumlah_tersedia }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="jumlah[]" class="form-control" value="1" min="1" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger remove-row"><i class="ti ti-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <button type="button" class="btn btn-success btn-sm mb-4" id="addAlat">
                <i class="ti ti-plus"></i> Tambah Alat Lain
            </button>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-warning">Batal</a>
                <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    // Logika Tambah Baris Alat
    document.getElementById('addAlat').addEventListener('click', function() {
        let container = document.getElementById('alat-container');
        let rows = document.querySelectorAll('.alat-row');
        let newRow = rows[0].cloneNode(true);
        
        // Reset pilihan dan jumlah pada baris baru
        newRow.querySelector('select').value = "";
        newRow.querySelector('input[type="number"]').value = 1;
        
        container.appendChild(newRow);
    });

    // Logika Hapus Baris Alat
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            let rows = document.querySelectorAll('.alat-row');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert('Minimal Anda harus meminjam 1 jenis alat.');
            }
        }
    });
</script>
@endsection