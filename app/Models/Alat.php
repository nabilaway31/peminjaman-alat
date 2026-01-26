<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DetailPeminjaman;

class Alat extends Model
{
    // use HasFactory;

    protected $table = 'alats';
    protected $primaryKey = 'id_alat'; // Definisi primary key custom
    protected $fillable = ['nama_alat', 'kategori', 'jumlah_total', 'jumlah_tersedia', 'kondisi'];

    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class, 'alat_id', 'id_alat');
    }
}