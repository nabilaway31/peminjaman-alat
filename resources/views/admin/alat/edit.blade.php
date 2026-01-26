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
                    <form action="{{ route('alats.update', $alat->id_alat) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_alat" class="form-label">Nama Alat</label>
                            <input type="text" class="form-control @error('nama_alat') is-invalid @enderror" name="nama_alat"
                                id="nama_alat" placeholder="Nama Alat" value="{{ old('nama_alat', $alat->nama_alat) }}">
                            @error('nama_alat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input type="text" class="form-control @error('kategori') is-invalid @enderror" name="kategori"
                                id="kategori" placeholder="Kategori" value="{{ old('kategori', $alat->kategori) }}">
                            @error('kategori')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_total" class="form-label">Jumlah Total</label>
                            <input type="number" class="form-control @error('jumlah_total') is-invalid @enderror" name="jumlah_total"
                                id="jumlah_total" placeholder="Jumlah Total" value="{{ old('jumlah_total', $alat->jumlah_total) }}">
                            @error('jumlah_total')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_tersedia" class="form-label">Jumlah Tersedia</label>
                            <input type="number" class="form-control @error('jumlah_tersedia') is-invalid @enderror" name="jumlah_tersedia"
                                id="jumlah_tersedia" placeholder="Jumlah Tersedia" value="{{ old('jumlah_tersedia', $alat->jumlah_tersedia) }}">
                            @error('jumlah_tersedia')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kondisi" class="form-label">Kondisi</label>
                            <select class="form-select @error('kondisi') is-invalid @enderror" name="kondisi" id="kondisi">
                                <option value="baik" {{ old('kondisi', $alat->kondisi) == 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak" {{ old('kondisi', $alat->kondisi) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                            @error('kondisi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('alats.index') }}" class="btn btn-warning">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    {{-- JS Tambahan --}}
@endsection
