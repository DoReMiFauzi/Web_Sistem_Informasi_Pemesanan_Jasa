<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    
    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function layananJasa()
    {
        return $this->hasMany(LayananJasa::class, 'kategori_id');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'kategori_id');
    }
}
