@extends('admin.layouts.app')

@section('css')
<style>
    /* Style standar untuk tampilan layar */
    .print-header {
        display: none; /* Sembunyikan kop surat di layar monitor */
    }

    /* KHUSUS UNTUK PRINT */
    @media print {
        /* 1. Atur Kertas jadi Landscape agar tabel lebar muat */
        @page {
            size: landscape;
            margin: 10mm; /* Margin kertas tipis */
        }

        /* 2. Sembunyikan semua elemen body */
        body * {
            visibility: hidden;
        }

        /* 3. Tampilkan hanya area print */
        #printable-area, #printable-area * {
            visibility: visible;
        }

        /* 4. Posisikan area print ke pojok kiri atas mutlak */
        #printable-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            background-color: white;
        }

        /* 5. Hapus gaya Card Bootstrap biar jadi kertas polos */
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        /* 6. PENTING: Matikan scroll responsive bootstrap */
        .table-responsive {
            overflow: visible !important;
            display: block !important;
            width: 100% !important;
        }

        /* 7. Kecilkan font agar muat banyak kolom */
        table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 9pt; /* Font diperkecil */
        }

        th, td {
            padding: 4px !important; /* Padding diperkecil */
            border: 1px solid black !important; /* Batas hitam tegas */
            vertical-align: top;
            white-space: normal !important; /* Paksa text turun ke bawah (wrap) */
        }

        /* 8. Tampilkan Kop Surat */
        .print-header {
            display: block !important;
            margin-bottom: 20px;
            text-align: center;
            border-bottom: 2px solid black;
            padding-bottom: 10px;
        }

        /* Sembunyikan elemen filter atau judul card asli saat print */
        .no-print {
            display: none !important;
        }
        
        /* Hilangkan warna background badge biar hemat tinta & jelas */
        .badge {
            border: 1px solid #000;
            color: #000 !important;
            background: transparent !important;
            font-weight: normal;
        }
    }
</style>
@endsection

@section('content')
<div class="card mb-3 no-print">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="card-title fw-semibold mb-0">Filter Laporan</h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-success" onclick="window.print()">
                    <i class="ti ti-printer"></i> Print Laporan
                </button>
                <a href="{{ route('persetujuan.laporan') }}" class="btn btn-light border">Reset</a>
            </div>
        </div>
        
        <form id="filter-form" method="GET" action="{{ route('persetujuan.laporan') }}">
             {{-- (Isi form sama seperti kodemu sebelumnya) --}}
             <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ $filters['tanggal_mulai'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="{{ $filters['tanggal_selesai'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Filter Alat</label>
                    <select name="alat_id" class="form-select">
                        <option value="">Semua Alat</option>
                        @foreach($alats as $alat)
                            <option value="{{ $alat->id_alat }}" {{ ($filters['alat_id'] ?? '') == $alat->id_alat ? 'selected' : '' }}>{{ $alat->nama_alat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2 align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Terapkan Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card" id="printable-area">
    <div class="card-body">
        
        <div class="print-header">
            <h3 style="margin: 0; font-weight: bold; text-transform: uppercase;">SMK NEGERI 2 KOTA MOJOKERTO</h3>
            <p style="margin: 0;">Jl. Raya Pulorejo, Prajuritkulon, Mojokerto, Jawa Timur 61325.</p>
            <h5 style="margin-top: 10px; font-weight: bold;">LAPORAN PEMINJAMAN ALAT</h5>
            <small>
                Periode: 
                {{ !empty($filters['tanggal_mulai']) ? \Carbon\Carbon::parse($filters['tanggal_mulai'])->format('d M Y') : 'Awal' }} 
                s/d 
                {{ !empty($filters['tanggal_selesai']) ? \Carbon\Carbon::parse($filters['tanggal_selesai'])->format('d M Y') : 'Sekarang' }}
            </small>
        </div>

        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2 no-print">
            <div>
                <h5 class="card-title fw-semibold mb-1">Preview Data</h5>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="laporanTable">
                <thead class="table-light">
                    <tr class="text-center">
                        <th style="width: 5%;">No</th>
                        <th style="width: 15%;">Peminjam</th>
                        <th style="width: 20%;">Alat (Qty)</th>
                        <th style="width: 10%;">Pinjam</th>
                        <th style="width: 10%;">Kembali</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 10%;">Kondisi</th>
                        <th style="width: 10%;">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjamans as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $item->user->name ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->no_hp }}</small>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0" style="padding-left: 0;">
                                    @foreach ($item->detailPeminjamans as $detail)
                                        <li style="border-bottom: 1px dashed #ccc; padding: 2px 0;">
                                            {{ $detail->alat->nama_alat }} (<b>{{ $detail->jumlah }}</b>)
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}
                                @if($item->pengembalian)
                                    <br><small>(Act: {{ \Carbon\Carbon::parse($item->pengembalian->tanggal_dikembalikan)->format('d/m/Y') }})</small>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $item->status == 'dikembalikan' ? 'bg-success' : ($item->status == 'dipinjam' ? 'bg-warning' : 'bg-secondary') }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="text-center">{{ optional($item->pengembalian)->kondisi_kembali ?? '-' }}</td>
                            <td class="text-end">
                                @php $denda = optional($item->pengembalian)->denda; @endphp
                                {{ $denda > 0 ? 'Rp ' . number_format($denda, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">Tidak ada data transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="print-header" style="border: none; margin-top: 50px; text-align: right; padding-right: 50px;">
            <p>Mojokerto, {{ date('d F Y') }}</p>
            <p>Mengetahui, <br>Kepala Lab. RPL</p>
            <br><br><br>
            <p>( _______________________ )</p>
        </div>
    </div>
</div>
@endsection