<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('password'), // default password
            'role' => 'koordinator_sekolah',
        ]);

        // Koordinator Eskul
        User::create([
            'name' => 'Koordinator Basket',
            'email' => 'basket@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'koordinator_ekskul',
        ]);

        // Siswa
        User::create([
            'name' => 'Siswa Satu',
            'email' => 'siswa@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
    }
}
