@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Tambah {{ $title }}</h5>
        <form action="{{ route('peminjamans.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label">Pilih Peminjam</label>
                    <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" data-no_hp="{{ $user->no_hp }}" data-alamat="{{ $user->alamat }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- <div class="col-md-6 mb-3">
                    <label class="form-label">Alat yang Dipinjam</label>
                    <select name="alat_id" class="form-select @error('alat_id') is-invalid @enderror">
                        @foreach($alats as $alat)
                            <option value="{{ $alat->id_alat }}">{{ $alat->nama_alat }} (Tersedia: {{ $alat->jumlah_tersedia }})</option>
                        @endforeach
                    </select>
                </div> --}}
            </div>

            <div class="row">
                {{-- <div class="col-md-4 mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" value="1" min="1">
                </div> --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control" value="{{ old('tanggal_kembali') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">No HP Saat Ini</label>
                <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123xxx" value="{{ old('no_hp') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Pengiriman/Peminjam</label>
                <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
            </div>

            <hr>
                <h6>Daftar Alat yang Dipinjam</h6>
                <table class="table table-bordered" id="tableAlat">
                    <thead>
                        <tr>
                            <th>Pilih Alat</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="alat-container">
                        <tr class="alat-row">
                            <td>
                                <select name="alat_id[]" class="form-select" required>
                                    @foreach($alats as $alat)
                                        <option value="{{ $alat->id_alat }}">{{ $alat->nama_alat }} (Tersedia: {{ $alat->jumlah_tersedia }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="jumlah[]" class="form-control" value="1" min="1" required>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger remove-row">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" class="btn btn-success btn-sm mb-3" id="addAlat"> + Tambah Alat Lain</button>
            <hr>
            <br>

            <button type="submit" class="btn btn-primary">Proses Peminjaman</button>
            <a href="{{ route('peminjamans.index') }}" class="btn btn-warning">Batal</a>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    // Auto-fill no_hp & alamat ketika user dipilih
    document.addEventListener('DOMContentLoaded', function() {
        const userSelect = document.querySelector('select[name="user_id"]');
        const noHpInput = document.querySelector('input[name="no_hp"]');
        const alamatTextarea = document.querySelector('textarea[name="alamat"]');

        function applyUserData() {
            const opt = userSelect.options[userSelect.selectedIndex];
            const phone = opt?.dataset?.no_hp || '';
            const address = opt?.dataset?.alamat || '';
            noHpInput.value = phone ?? '';
            alamatTextarea.value = address ?? '';
        }

        userSelect.addEventListener('change', applyUserData);

        // Saat pertama kali load, jika field kosong, isi dari pilihan saat ini
        if (!noHpInput.value && !alamatTextarea.value) {
            applyUserData();
        }
    });

    // Script Tambah Baris
    document.getElementById('addAlat').addEventListener('click', function() {
        let container = document.getElementById('alat-container');
        let newRow = container.querySelector('.alat-row').cloneNode(true);
        
        // Reset nilai input di baris baru
        newRow.querySelector('input').value = 1;
        container.appendChild(newRow);
    });

    // Script Hapus Baris
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            let rows = document.querySelectorAll('.alat-row');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 alat yang dipinjam.');
            }
        }
    });
</script>
@endsection