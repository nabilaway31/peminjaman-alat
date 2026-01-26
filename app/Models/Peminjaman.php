<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    // use HasFactory;

    protected $table = 'peminjamans';
    protected $primaryKey = 'id_peminjaman';
    protected $fillable = ['user_id', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'alamat', 'no_hp'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }

    public function pengembalian()
    {
        // Relasi satu peminjaman biasanya punya satu record pengembalian
        return $this->hasOne(Pengembalian::class, 'peminjaman_id', 'id_peminjaman');
    }
}