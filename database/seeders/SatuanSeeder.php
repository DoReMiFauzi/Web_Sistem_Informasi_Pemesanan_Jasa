<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SatuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $satuans = [
            ['nama_satuan' => 'Per Unit'],
            ['nama_satuan' => 'Per Jam'],
            ['nama_satuan' => 'Per Hari'],
            ['nama_satuan' => 'Per Minggu'],
            ['nama_satuan' => 'Per Bulan'],
            ['nama_satuan' => 'Per Paket'],
            ['nama_satuan' => 'Per Sesi/Kunjungan'],
        ];

        foreach ($satuans as $satuan) {
            \App\Models\Satuan::create($satuan);
        }
    }
}
