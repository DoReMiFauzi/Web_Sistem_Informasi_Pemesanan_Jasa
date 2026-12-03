<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::create([
            'nama_kategori' => 'Kebersihan Rumah',
            'deskripsi' => 'Layanan kebersihan rumah mencakup pembersihan, penyapuan, pengepelan, dan perawatan kebersihan rumah secara menyeluruh.'
        ]);
    }
}
