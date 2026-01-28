<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Database\Seeder;
use App\Models\DetailPeminjaman;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Tabel Users
        $admin = \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin'),
            'role' => 'admin',
            'alamat' => 'Jl. Pusat Teknologi No. 1',
            'no_hp' => '081234567890'
        ]);

        $petugas = \App\Models\User::create([
            'name' => 'Petugas',
            'email' => 'petugas@gmail.com',
            'password' => bcrypt('petugas'),
            'role' => 'petugas',
            'alamat' => 'Jl. Maria Skłodowska No. 10',
            'no_hp' => '081234456790'
        ]);

        $peminjam = \App\Models\User::create([
            'name' => 'Peminjam',
            'email' => 'nabila@gmail.com',
            'password' => bcrypt('peminjam'),
            'role' => 'peminjam',
            'alamat' => 'Jl. Melati No. 5',
            'no_hp' => '089876543210'
        ]);

        // 2. Seed Tabel Alats
        $kamera = \App\Models\Alat::create([
            'nama_alat' => 'Kamera Canon EOS R6',
            'kategori' => 'Kamera',
            'jumlah_total' => 5,
            'jumlah_tersedia' => 4,
            'kondisi' => 'baik'
        ]);

        $tripod = \App\Models\Alat::create([
            'nama_alat' => 'Tripod Beike Q999',
            'kategori' => 'Aksesoris',
            'jumlah_total' => 10,
            'jumlah_tersedia' => 9,
            'kondisi' => 'baik'
        ]);

        // 3. Seed Tabel Peminjaman (Transaksi Utama)
        $peminjaman = \App\Models\Peminjaman::create([
            'user_id' => $peminjam->id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now()->addDays(3),
            'status' => 'dipinjam',
            'alamat' => $peminjam->alamat,
            'no_hp' => $peminjam->no_hp,
        ]);

        // 4. Seed Detail Peminjaman (Item apa saja yang dipinjam)
        \App\Models\DetailPeminjaman::create([
            'peminjaman_id' => $peminjaman->id_peminjaman,
            'alat_id' => $kamera->id_alat,
            'jumlah' => 1
        ]);

        \App\Models\DetailPeminjaman::create([
            'peminjaman_id' => $peminjaman->id_peminjaman,
            'alat_id' => $tripod->id_alat,
            'jumlah' => 1
        ]);

        // 5. Seed Tabel Pengembalian (Contoh Transaksi Selesai)
        // Kita buat satu peminjaman lagi yang statusnya sudah dikembalikan
        $peminjamanSelesai = \App\Models\Peminjaman::create([
            'user_id' => $peminjam->id,
            'tanggal_pinjam' => now()->subDays(5),
            'tanggal_kembali' => now()->subDays(2),
            'status' => 'dikembalikan',
            'alamat' => $peminjam->alamat,
            'no_hp' => $peminjam->no_hp,
        ]);

        \App\Models\Pengembalian::create([
            'peminjaman_id' => $peminjamanSelesai->id_peminjaman,
            'tanggal_dikembalikan' => now()->subDays(2),
            'kondisi_kembali' => 'baik',
            'denda' => 0,
            'keterangan' => 'Alat kembali dengan lengkap dan bersih.'
        ]);
    }
}
