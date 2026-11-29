<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\mitraProfile;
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
        User::create([
            'name' => 'Andini',
            'email' => 'costumer@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'costumer',
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
        ]);

    }
}
