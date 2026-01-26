<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    protected $title = 'Pengembalian';
    protected $menu = 'pengembalian';
    protected $directory = 'admin.pengembalian';

    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        // Mengambil data pengembalian dengan relasi peminjaman dan user-nya [cite: 15]
        $data['pengembalians'] = Pengembalian::with('peminjaman.user')->latest()->get();
        return view($this->directory . '.index', $data);
    }

    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        // Hanya menampilkan peminjaman yang statusnya belum dikembalikan [cite: 13]
        $data['peminjamans'] = Peminjaman::with(['user', 'detailPeminjamans.alat'])
            ->where('status', '!=', 'dikembalikan')
            ->get();
        return view($this->directory . '.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id_peminjaman',
            'tanggal_dikembalikan' => 'required|date',
            'kondisi_kembali' => 'required|in:baik,rusak',
            'denda' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        DB::beginTransaction(); // Memulai transaksi untuk mendukung perintah commit/rollback 
        try {
            // 1. Simpan data pengembalian [cite: 15]
            Pengembalian::create([
                'peminjaman_id' => $request->peminjaman_id,
                'tanggal_dikembalikan' => $request->tanggal_dikembalikan,
                'kondisi_kembali' => $request->kondisi_kembali,
                'denda' => $request->denda,
                'keterangan' => $request->keterangan,
            ]);

            // 2. Update status di tabel peminjaman menjadi dikembalikan [cite: 13]
            $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);
            $peminjaman->update(['status' => 'dikembalikan']);

            // 3. Kembalikan stok alat di tabel alats 
            foreach ($peminjaman->detailPeminjamans as $detail) {
                Alat::where('id_alat', $detail->alat_id)->increment('jumlah_tersedia', $detail->jumlah);
            }

            DB::commit(); // Simpan permanen jika semua sukses 
            return redirect()->route('pengembalians.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Berhasil Disimpan!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan jika terjadi error 
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit(string $id)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['pengembalian'] = Pengembalian::with('peminjaman.detailPeminjamans.alat')
            ->findOrFail($id);
        return view($this->directory . '.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kondisi_kembali' => 'required|in:baik,rusak',
            'denda' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->update($request->all());

        return redirect()->route('pengembalians.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Berhasil Diperbarui!'
        ]);
    }

    public function destroy(string $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->delete();
        return redirect()->route('pengembalians.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Berhasil Dihapus!'
        ]);
    }
}