@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Riwayat Pengembalian Saya</h5>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tgl Pinjam</th>
                        <th>Alat&Qty</th>
                        <th>Status</th>
                        <th>Kondisi Barang</th>
                        <th>Denda</th>
                        <th>Keterangan</th>
                        <th>Alat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengembalians as $item)
                    <tr>
                        <td>{{ $item->tanggal_pinjam }}</td>
                        <td>
                            @foreach ($item->detailPeminjamans as $detail)
                                <span class="badge badge-sm bg-primary mb-1">
                                    {{ $detail->alat->nama_alat }} ({{ $detail->jumlah }})<br>
                                </span>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge {{ $item->status == 'pengembalian' ? 'bg-info' : ($item->status == 'terlambat' ? 'bg-warning' : 'bg-success') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ $item->pengembalian->kondisi_kembali ?? '-'}}</td>
                        <td>Rp {{ number_format($item->pengembalian->denda ?? 0, 0, ',', '.') }}</td>
                        <td>{{ $item->pengembalian->keterangan ?? '-'}}</td>
                        <td>{{ $item->detailPeminjamans->count() }} Item</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection