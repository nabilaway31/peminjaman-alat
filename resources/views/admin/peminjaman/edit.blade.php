@extends('admin.layouts.app')

@section('css')
    {{-- CSS Tambahan --}}
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Ubah Data {{ $title }}</h5>
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('peminjamans.update', $peminjaman->id_peminjaman) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Peminjam</label>
                                <input type="text" class="form-control" value="{{ $peminjaman->user->name }}" disabled>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status Peminjaman</label>
                                <select class="form-select @error('status') is-invalid @enderror" name="status" id="status">
                                    <option value="diajukan" {{ old('status', $peminjaman->status) == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                                    <option value="dipinjam" {{ old('status', $peminjaman->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="ditolak" {{ old('status', $peminjaman->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    <option value="pengembalian" {{ old('status', $peminjaman->status) == 'pengembalian' ? 'selected' : '' }}>Pengembalian</option>
                                    <option value="dikembalikan" {{ old('status', $peminjaman->status) == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                    <option value="terlambat" {{ old('status', $peminjaman->status) == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                                <input type="date" class="form-control" value="{{ $peminjaman->tanggal_pinjam }}" disabled>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="tanggal_kembali" class="form-label">Tanggal Kembali (Estimasi)</label>
                                <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror" 
                                    name="tanggal_kembali" id="tanggal_kembali" 
                                    value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}">
                                @error('tanggal_kembali')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No HP</label>
                            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" name="no_hp"
                                id="no_hp" placeholder="No HP" value="{{ old('no_hp', $peminjaman->no_hp) }}">
                            @error('no_hp')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat" 
                                id="alamat" rows="3">{{ old('alamat', $peminjaman->alamat) }}</textarea>
                            @error('alamat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr>
                            <h6>Daftar Alat yang Dipinjam</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50%">Pilih Alat</th>
                                            <th width="30%">Jumlah</th>
                                            <th width="20%">Aksi</th>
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
                                                <button type="button" class="btn btn-danger remove-row"><i class="ti ti-trash"></i> Hapus</button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-success btn-sm mb-3" id="addAlat">+ Tambah Alat Lain</button>
                        <hr>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('peminjamans.index') }}" class="btn btn-warning">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
<script>
    document.getElementById('addAlat').addEventListener('click', function() {
        let container = document.getElementById('alat-container');
        let rows = document.querySelectorAll('.alat-row');
        let newRow = rows[0].cloneNode(true);
        
        // Reset input jumlah ke 1
        newRow.querySelector('input[type="number"]').value = 1;
        container.appendChild(newRow);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            let rows = document.querySelectorAll('.alat-row');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 alat!');
            }
        }
    });
</script>
@endsection