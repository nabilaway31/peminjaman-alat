<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Alat;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    protected $title = 'Peminjaman';
    protected $menu = 'peminjaman';
    protected $directory = 'admin.peminjaman';

    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        // Mengambil data peminjaman beserta relasi user-nya
        $data['peminjamans'] = Peminjaman::with('user')->latest()->get();
        return view($this->directory . '.index', $data);
    }

    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        // Mengambil user dengan role peminjam dan alat yang tersedia
        $data['users'] = User::where('role', 'peminjam')->get();
        $data['alats'] = Alat::where('jumlah_tersedia', '>', 0)->get();
        return view($this->directory . '.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'alat_id' => 'required|array', // Validasi array
            'alat_id.*' => 'required|exists:alats,id_alat',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::beginTransaction(); // Memulai transaksi sesuai instruksi soal 
        try {
            // 1. Simpan Header Peminjaman 
            $peminjaman = Peminjaman::create([
                'user_id' => $request->user_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'dipinjam',
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);

            // 2. Simpan Detail Peminjaman (Looping) 
            foreach ($request->alat_id as $key => $id_alat) {
                $qty = $request->jumlah[$key];
                
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id_peminjaman,
                    'alat_id' => $id_alat,
                    'jumlah' => $qty,
                ]);

                // Kurangi stok alat
                Alat::where('id_alat', $id_alat)->decrement('jumlah_tersedia', $qty);
            }

            DB::commit(); // Commit jika semua berhasil 
            return redirect()->route('peminjamans.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Berhasil Ditambahkan!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback jika ada error 
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit(string $id)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['peminjaman'] = Peminjaman::with('detailPeminjamans')->findOrFail($id);
        $data['users'] = User::where('role', 'peminjam')->get();
        $data['alats'] = Alat::where('jumlah_tersedia', '>', 0)->get();
        return view($this->directory . '.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:diajukan,dipinjam,ditolak,pengembalian,dikembalikan,terlambat',
            'tanggal_kembali' => 'required|date',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'alat_id' => 'required|array',
            'alat_id.*' => 'required|exists:alats,id_alat',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // 1. KEMBALIKAN STOK LAMA (Reverse)
            foreach ($peminjaman->detailPeminjamans as $detail) {
                Alat::where('id_alat', $detail->alat_id)->increment('jumlah_tersedia', $detail->jumlah);
            }

            // 2. HAPUS DETAIL LAMA
            DetailPeminjaman::where('peminjaman_id', $id)->delete();

            // 3. UPDATE HEADER
            $peminjaman->update($request->only(['status', 'tanggal_kembali', 'alamat', 'no_hp']));

            // 4. INSERT DETAIL BARU & POTONG STOK
            foreach ($request->alat_id as $key => $id_alat) {
                $qty = $request->jumlah[$key];

                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id_peminjaman,
                    'alat_id' => $id_alat,
                    'jumlah' => $qty,
                ]);

                // Cek stok apakah cukup
                $alat = Alat::findOrFail($id_alat);
                if ($alat->jumlah_tersedia < $qty) {
                    throw new \Exception("Stok alat {$alat->nama_alat} tidak mencukupi!");
                }
                $alat->decrement('jumlah_tersedia', $qty);
            }

            DB::commit();
            return redirect()->route('peminjamans.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Berhasil Diperbarui!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        // Kembalikan stok alat sebelum dihapus
        foreach($peminjaman->detailPeminjamans as $detail) {
            Alat::where('id_alat', $detail->alat_id)->increment('jumlah_tersedia', $detail->jumlah);
        }

        $peminjaman->delete();
        return redirect()->route('peminjamans.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Berhasil Dihapus!'
        ]);
    }
}