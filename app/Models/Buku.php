<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
     use HasFactory;

    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'stok',
    ];

     public function detail()
    {
        return $this->hasMany(Detail::class, 'buku_id');
    }
}
