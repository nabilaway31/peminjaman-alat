<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    // use HasFactory;  

    protected $table = 'pengembalians';
    protected $primaryKey = 'id_pengembalian';
    protected $fillable = ['peminjaman_id', 'tanggal_dikembalikan', 'kondisi_kembali', 'denda', 'keterangan'];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }
}