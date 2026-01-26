@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Antrean Persetujuan Peminjaman & Pengembalian</h5>
        <div class="table-responsive">
            <table id="datatable" class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Alat & Qty</th>
                        <th>Tgl Pinjam</th>
                        <th>Status Saat Ini</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peminjamans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>
                            @foreach($item->detailPeminjamans as $detail)
                                <span class="badge bg-info text-white mb-1">{{ $detail->alat->nama_alat }} ({{ $detail->jumlah }})</span><br>
                            @endforeach
                        </td>
                        <td>{{ $item->tanggal_pinjam }}</td>
                        <td>
                            <span class="badge {{ $item->status == 'diajukan' ? 'bg-primary' : 'bg-warning' }}">
                                {{ $item->status == 'diajukan' ? 'Menunggu Pinjam' : 'Menunggu Kembali' }}
                            </span>
                        </td>
                        <td>
                            @if($item->status == 'diajukan')
                                <form action="{{ route('persetujuan.setujuiPinjam', $item->id_peminjaman) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                </form>
                                <form action="{{ route('persetujuan.tolakPinjam', $item->id_peminjaman) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            @elseif($item->status == 'pengembalian')
                                <a href="{{ route('persetujuan.formKembali', $item->id_peminjaman) }}" class="btn btn-primary btn-sm">Verifikasi Kembali</a>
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