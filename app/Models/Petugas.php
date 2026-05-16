<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
     use HasFactory;

    protected $fillable = [
        'nama',
        'jabatan',
        'telepon',
    ];
     public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'petugas_id');
    }
}
