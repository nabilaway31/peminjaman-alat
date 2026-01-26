<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    protected $title = 'Persetujuan Alat';
    protected $menu = 'persetujuan';
    protected $directory = 'petugas';

    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        // Ambil data yang butuh tindakan petugas (diajukan & pengembalian) 
        $data['peminjamans'] = Peminjaman::with(['user', 'detailPeminjamans.alat'])
            ->whereIn('status', ['diajukan', 'pengembalian'])
            ->latest()
            ->get();
            
        return view($this->directory . '.index', $data);
    }

    // Proses Menyetujui Peminjaman (diajukan -> dipinjam) [cite: 3, 13]
    public function setujuiPeminjaman($id)
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            
            // Cek stok terlebih dahulu [cite: 12]
            foreach ($peminjaman->detailPeminjamans as $detail) {
                $alat = Alat::findOrFail($detail->alat_id);
                if ($alat->jumlah_tersedia < $detail->jumlah) {
                    throw new \Exception("Stok alat {$alat->nama_alat} tidak mencukupi.");
                }
                // Potong stok saat disetujui (dipinjam)
                $alat->decrement('jumlah_tersedia', $detail->jumlah);
            }

            $peminjaman->update(['status' => 'dipinjam']);

            DB::commit();
            return redirect()->back()->with('success', 'Peminjaman berhasil disetujui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // Proses Menolak Peminjaman 
    public function tolakPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'ditolak']);
        return redirect()->back()->with('success', 'Peminjaman telah ditolak.');
    }

    // Menampilkan Form Verifikasi Pengembalian
    public function formPengembalian($id)
    {
        $data['title'] = 'Verifikasi Pengembalian';
        $data['menu'] = $this->menu;
        $data['peminjaman'] = Peminjaman::with(['user', 'detailPeminjamans.alat'])->findOrFail($id);
        return view($this->directory . '.verifikasi_kembali', $data);
    }

    // Proses Menyetujui Pengembalian (pengembalian -> dikembalikan) [cite: 3, 15]
    public function setujuiPengembalian(Request $request, $id)
    {
        $request->validate([
            'tanggal_dikembalikan' => 'required|date',
            'kondisi_kembali' => 'required|in:baik,rusak',
            'denda' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // 1. Simpan ke tabel pengembalians [cite: 15]
            Pengembalian::create([
                'peminjaman_id' => $peminjaman->id_peminjaman,
                'tanggal_dikembalikan' => $request->tanggal_dikembalikan,
                'kondisi_kembali' => $request->kondisi_kembali,
                'denda' => $request->denda,
                'keterangan' => $request->keterangan,
            ]);

            // 2. Kembalikan stok alat [cite: 12]
            foreach ($peminjaman->detailPeminjamans as $detail) {
                Alat::where('id_alat', $detail->alat_id)->increment('jumlah_tersedia', $detail->jumlah);
            }

            // 3. Update status peminjaman [cite: 13]
            $peminjaman->update(['status' => 'dikembalikan']);

            DB::commit();
            return redirect()->route('persetujuan.index')->with('success', 'Pengembalian berhasil diverifikasi.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    public function laporan(Request $request)
    {
        $data['title'] = 'Laporan Peminjaman dan Pengembalian';
        $data['menu'] = $this->menu;

        $filters = $request->only(['tanggal_mulai', 'tanggal_selesai', 'alat_id']);

        $query = Peminjaman::with(['user', 'detailPeminjamans.alat', 'pengembalian']);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('alat_id')) {
            $query->whereHas('detailPeminjamans', function ($q) use ($request) {
                $q->where('alat_id', $request->alat_id);
            });
        }

        $data['peminjamans'] = $query->latest()->get();
        $data['alats'] = Alat::orderBy('nama_alat')->get(['id_alat', 'nama_alat']);
        $data['filters'] = $filters;

        return view($this->directory . '.laporan', $data);
    }
}