<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeminjaman extends Model
{
    // use HasFactory;

    protected $table = 'detail_peminjamans';
    protected $primaryKey = 'id_detail';
    protected $fillable = ['peminjaman_id', 'alat_id', 'jumlah'];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'alat_id', 'id_alat');
    }
}
