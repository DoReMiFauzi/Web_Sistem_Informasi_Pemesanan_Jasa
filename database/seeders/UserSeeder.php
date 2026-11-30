<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\mitraProfile;
use App\Models\Pelanggan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelanggan = User::create([
            'name' => 'Andini',
            'email' => 'costumer@gmail.com',
            'password' => bcrypt('12345678'),
            'no_telp' => '081936339561',
            'role' => 'costumer',
        ]);

        Pelanggan::create([
            'user_id' => $pelanggan->id,
            'nama_pelanggan' => $pelanggan->name,
            'no_telp' => $pelanggan->no_telp,
            'status' => 'aktif'
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
        ]);

    }
}
