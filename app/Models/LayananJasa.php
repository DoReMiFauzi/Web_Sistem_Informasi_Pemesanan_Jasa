<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananJasa extends Model
{
    protected $table = 'layanan_jasa';

    protected $fillable = [
        'nama_layanan',
        'status',
        'kategori_id',
        'harga',
        'deskripsi',
        'foto_layanan',
        'mitra_id',
        'satuan_id'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function mitra()
    {
        return $this->belongsTo(MitraProfile::class, 'mitra_id');
    }

    public function satuan()
    {
        return $this->belongsTo(Satuan::class, 'satuan_id');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'layanan_jasa_id');
    }
}
