@extends('admin.layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Ubah Pengajuan Peminjaman</h5>
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('peminjam.peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    {{-- Tanggal pinjam biasanya tidak diubah setelah diajukan --}}
                    <input type="date" class="form-control" value="{{ $peminjaman->tanggal_pinjam }}" disabled>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Rencana Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                        value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}" required>
                    @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp / HP Aktif</label>
                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" 
                    value="{{ old('no_hp', $peminjaman->no_hp) }}" required>
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Pengiriman/Kontak</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" 
                    rows="3" required>{{ old('alamat', $peminjaman->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr class="my-4">
            <h6 class="fw-bold mb-3">Daftar Alat yang Dipinjam</h6>

            @if($peminjaman->status == 'diajukan')
                {{-- Mode Edit Aktif: User masih bisa menambah/menghapus alat --}}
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
                            @foreach($peminjaman->detailPeminjamans as $detail)
                            <tr class="alat-row">
                                <td>
                                    <select name="alat_id[]" class="form-select" required>
                                        @foreach($alats as $alat)
                                            <option value="{{ $alat->id_alat }}" {{ $detail->alat_id == $alat->id_alat ? 'selected' : '' }}>
                                                {{ $alat->nama_alat }} (Tersedia: {{ $alat->jumlah_tersedia }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="jumlah[]" class="form-control" value="{{ $detail->jumlah }}" min="1" required>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger remove-row"><i class="ti ti-trash"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-success btn-sm mb-4" id="addAlat">
                    <i class="ti ti-plus"></i> Tambah Alat Lain
                </button>
            @else
                {{-- Mode Terkunci: Status sudah 'dipinjam' atau lainnya --}}
                <div class="alert alert-warning border-start border-4 border-warning">
                    Status saat ini: <b>{{ ucfirst($peminjaman->status) }}</b>. 
                    Daftar alat sudah dikunci dan tidak dapat diubah kembali.
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered bg-light">
                        <thead>
                            <tr>
                                <th>Nama Alat</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman->detailPeminjamans as $detail)
                                <tr>
                                    <td>{{ $detail->alat->nama_alat }}</td>
                                    <td>{{ $detail->jumlah }} Unit</td>
                                </tr>
                                {{-- Hidden input agar data tetap terkirim ke controller --}}
                                <input type="hidden" name="alat_id[]" value="{{ $detail->alat_id }}">
                                <input type="hidden" name="jumlah[]" value="{{ $detail->jumlah }}">
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('peminjam.peminjaman.index') }}" class="btn btn-warning">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
@if($peminjaman->status == 'diajukan')
<script>
    // Script hanya aktif jika status masih diajukan
    document.getElementById('addAlat').addEventListener('click', function() {
        let container = document.getElementById('alat-container');
        let rows = document.querySelectorAll('.alat-row');
        let newRow = rows[0].cloneNode(true);
        
        // Reset input pada baris baru
        newRow.querySelector('input').value = 1;
        container.appendChild(newRow);
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            let rows = document.querySelectorAll('.alat-row');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 jenis alat yang dipinjam.');
            }
        }
    });
</script>
@endif
@endsection