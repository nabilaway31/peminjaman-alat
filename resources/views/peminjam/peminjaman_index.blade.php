@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Peminjaman Saya</h5>
        <a href="{{ route('peminjam.peminjaman.create') }}" class="btn btn-primary mb-4">Ajukan Peminjaman Baru</a>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                        <th>Alat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peminjamans as $item)
                    <tr>
                        <td>{{ $item->tanggal_pinjam }}</td>
                        <td>
                            <span class="badge {{ $item->status == 'diajukan' ? 'bg-info' : ($item->status == 'dipinjam' ? 'bg-warning' : 'bg-success') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ $item->detailPeminjamans->count() }} Item</td>
                        <td>
                            <a href="{{ route('peminjam.peminjaman.edit', $item->id_peminjaman) }}" class="btn btn-warning btn-sm">Edit</a>
                            
                            @if($item->status == 'dipinjam')
                                <form action="{{ route('peminjam.peminjaman.kembali', $item->id_peminjaman) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Kembalikan Alat</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection