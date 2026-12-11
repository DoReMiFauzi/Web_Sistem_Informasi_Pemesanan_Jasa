<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

class Berlangganan extends Model
{
    protected $table = 'berlangganan';

    protected $fillable = [
        'mitra_id',
        'paket',
        'mulai_pada',
        'berakhir_pada',
    ];
}
