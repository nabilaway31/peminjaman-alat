<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    protected $directory = 'peminjam';

    // Melihat Daftar Alat
    public function indexAlat()
    {
        $data['title'] = 'Daftar Alat';
        $data['alats'] = Alat::where('jumlah_tersedia', '>', 0)->get();
        return view($this->directory . '.alat_index', $data);
    }

    // Daftar Peminjaman Saya
    public function indexPeminjaman()
    {
        $data['title'] = 'Peminjaman Saya';
        $data['peminjamans'] = Peminjaman::where('user_id', Auth::id())->whereIn('status', ['diajukan', 'dipinjam', 'ditolak'])->latest()->get();
        return view($this->directory . '.peminjaman_index', $data);
    }

    public function createPeminjaman()
    {
        $data['title'] = 'Ajukan Peminjaman';
        $data['alats'] = Alat::where('jumlah_tersedia', '>', 0)->get();
        return view($this->directory . '.peminjaman_create', $data);
    }

    public function storePeminjaman(Request $request)
    {
        $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'alat_id' => 'required|array',
            'jumlah' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'diajukan', // Default awal
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
            ]);

            foreach ($request->alat_id as $key => $id_alat) {
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id_peminjaman,
                    'alat_id' => $id_alat,
                    'jumlah' => $request->jumlah[$key],
                ]);
            }

            DB::commit();
            return redirect()->route('peminjam.peminjaman.index')->with('success', 'Peminjaman berhasil diajukan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function editPeminjaman($id)
    {
        $data['title'] = 'Edit Peminjaman';
        $data['peminjaman'] = Peminjaman::with('detailPeminjamans')->where('user_id', Auth::id())->findOrFail($id);
        $data['alats'] = Alat::all();
        return view($this->directory . '.peminjaman_edit', $data);
    }

    public function updatePeminjaman(Request $request, $id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);

        DB::beginTransaction();
        try {
            // Update metadata (Bisa diubah di status apa pun selama belum selesai)
            $peminjaman->update($request->only(['no_hp', 'alamat', 'tanggal_kembali']));

            // Jika status masih 'diajukan', boleh edit daftar alat
            if ($peminjaman->status == 'diajukan') {
                DetailPeminjaman::where('peminjaman_id', $id)->delete();
                foreach ($request->alat_id as $key => $id_alat) {
                    DetailPeminjaman::create([
                        'peminjaman_id' => $peminjaman->id_peminjaman,
                        'alat_id' => $id_alat,
                        'jumlah' => $request->jumlah[$key],
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('peminjam.peminjaman.index')->with('success', 'Data berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // Melakukan Pengembalian (Ubah status ke 'pengembalian')
    public function ajukanPengembalian($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())->findOrFail($id);
        $peminjaman->update(['status' => 'pengembalian']);
        return back()->with('success', 'Permohonan pengembalian berhasil dikirim ke petugas.');
    }

    public function indexPengembalian()
    {
        $data['title'] = 'Riwayat Pengembalian';
        $data['pengembalians'] = Peminjaman::where('user_id', Auth::id())
            ->whereIn('status', ['dikembalikan', 'pengembalian', 'terlambat'])
            ->with('detailPeminjamans.alat')
            ->latest()
            ->get();
        return view($this->directory . '.pengembalian_index', $data);
    }
}