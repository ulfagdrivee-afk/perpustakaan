<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
     use HasFactory;

    protected $fillable = [
        'anggota_id',
        'petugas_id',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }
    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }

    public function detail()
    {
        return $this->hasMany(Detail::class, 'peminjaman_id');
    }
}
