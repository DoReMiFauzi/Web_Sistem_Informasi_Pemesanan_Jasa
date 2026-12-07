<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'pelanggan_id',
        'layanan_jasa_id',
        'mitra_id',
        'kategori_id',
        'alamat',
        'harga',
        'status',
        'tanggal_pengerjaan',
        'jam_kedatangan',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pengerjaan' => 'datetime', // atau 'date'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function layananJasa()
    {
        return $this->belongsTo(LayananJasa::class, 'layanan_jasa_id');
    }

    public function mitra()
    {
        return $this->belongsTo(MitraProfile::class, 'mitra_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
