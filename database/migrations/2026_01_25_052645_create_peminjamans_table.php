<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id('id_peminjaman');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->enum('status', [
                    'diajukan', // kalau baru buat peminjaman, tapi kalau admin yang buat langsung dipinjam saja
                    'dipinjam', // menunggu persetujuan petugas
                    'ditolak', // ditolak petugas
                    'pengembalian', // dalam proses persetujuan petugas untuk pengembalian
                    'dikembalikan', // sudah dikembalikan
                    'terlambat' // terlambat mengembalikan
                ])->default('diajukan');
            $table->text('alamat');
            $table->string('no_hp', 15);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
