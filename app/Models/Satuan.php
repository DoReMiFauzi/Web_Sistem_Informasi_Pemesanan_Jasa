<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Satuan extends Model
{
    protected $table = 'satuan';

    protected $fillable = [
        'nama_satuan',
    ];

    public function layananJasa()
    {
        return $this->hasMany(LayananJasa::class, 'satuan_id');
    }
}
