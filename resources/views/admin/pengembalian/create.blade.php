@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Proses {{ $title }} Alat</h5>
        <form action="{{ route('pengembalians.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pilih Kode Peminjaman</label>
                <select name="peminjaman_id" class="form-select @error('peminjaman_id') is-invalid @enderror" id="peminjamanSelect">
                    <option value="">-- Pilih Transaksi --</option>
                    @foreach($peminjamans as $pinjam)
                        <option value="{{ $pinjam->id_peminjaman }}" 
                                data-alat='@json($pinjam->detailPeminjamans->map(function($detail) {
                                    return [
                                        'nama' => $detail->alat->nama_alat ?? 'N/A',
                                        'jumlah' => $detail->jumlah,
                                        'kategori' => $detail->alat->kategori ?? 'N/A'
                                    ];
                                }))'
                                {{ old('peminjaman_id') == $pinjam->id_peminjaman ? 'selected' : '' }}>
                            ID: {{ $pinjam->id_peminjaman }} | {{ $pinjam->user->name }} (Kembali: {{ $pinjam->tanggal_kembali }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="alatListContainer" class="mb-3" style="display: none;">
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title">Daftar Alat yang Dipinjam:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Alat</th>
                                        <th>Kategori</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="alatListBody">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Dikembalikan</label>
                    <input type="date" name="tanggal_dikembalikan" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kondisi Alat Saat Kembali</label>
                    <select name="kondisi_kembali" class="form-select">
                        <option value="baik">Baik</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Denda (Rp)</label>
                <input type="number" name="denda" class="form-control" value="0" placeholder="0">
                <small class="text-muted">* Isi jika ada keterlambatan atau kerusakan.</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan Tambahan</label>
                <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Alat kembali bersih / Denda karena pecah"></textarea>
            </div>

            <button type="submit" class="btn btn-success">Simpan Pengembalian</button>
            <a href="{{ route('pengembalians.index') }}" class="btn btn-warning">Batal</a>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const peminjamanSelect = document.getElementById('peminjamanSelect');
    const alatListContainer = document.getElementById('alatListContainer');
    const alatListBody = document.getElementById('alatListBody');

    function updateAlatList() {
        const selectedOption = peminjamanSelect.options[peminjamanSelect.selectedIndex];
        const alatData = selectedOption?.dataset?.alat;

        if (alatData && peminjamanSelect.value) {
            const alats = JSON.parse(alatData);
            
            if (alats.length > 0) {
                alatListBody.innerHTML = '';
                alats.forEach((alat, index) => {
                    const row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${alat.nama}</td>
                            <td>${alat.kategori}</td>
                            <td>${alat.jumlah}</td>
                        </tr>
                    `;
                    alatListBody.innerHTML += row;
                });
                alatListContainer.style.display = 'block';
            } else {
                alatListContainer.style.display = 'none';
            }
        } else {
            alatListContainer.style.display = 'none';
        }
    }

    peminjamanSelect.addEventListener('change', updateAlatList);
    
    // Trigger on load if there's a pre-selected value (old input)
    if (peminjamanSelect.value) {
        updateAlatList();
    }
});
</script>
@endsection