@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Edit {{ $title }}</h5>
        <form action="{{ route('pengembalians.update', $pengembalian->id_pengembalian) }}" method="POST">
            @csrf @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Peminjam</label>
                <input type="text" class="form-control" value="{{ $pengembalian->peminjaman->user->name }}" disabled>
            </div>

            <div class="mb-3">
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
                                <tbody>
                                    @foreach($pengembalian->peminjaman->detailPeminjamans as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $detail->alat->nama_alat }}</td>
                                        <td>{{ $detail->alat->kategori }}</td>
                                        <td>{{ $detail->jumlah }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kondisi Alat</label>
                    <select name="kondisi_kembali" class="form-select">
                        <option value="baik" {{ $pengembalian->kondisi_kembali == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak" {{ $pengembalian->kondisi_kembali == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Denda (Rp)</label>
                    <input type="number" name="denda" class="form-control" value="{{ $pengembalian->denda }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ $pengembalian->keterangan }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="{{ route('pengembalians.index') }}" class="btn btn-warning">Kembali</a>
        </form>
    </div>
</div>
@endsection