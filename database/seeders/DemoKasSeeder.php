<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Ekstrakurikuler;
use Illuminate\Support\Facades\DB;

class DemoKasSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Create roles: bendahara, koordinator_ekskul, siswa
            $bendahara = User::firstOrCreate(
                ['email' => 'bendahara@example.com'],
                ['name' => 'Bendahara Demo', 'password' => Hash::make('password'), 'role' => 'bendahara', 'email_verified_at' => now()]
            );

            $koor = User::firstOrCreate(
                ['email' => 'koor@example.com'],
                ['name' => 'Koordinator Demo', 'password' => Hash::make('password'), 'role' => 'koordinator_ekskul', 'email_verified_at' => now()]
            );

            $siswa1 = User::firstOrCreate(
                ['email' => 'siswa1@example.com'],
                ['name' => 'Siswa Satu', 'password' => Hash::make('password'), 'role' => 'siswa', 'email_verified_at' => now()]
            );
            $siswa2 = User::firstOrCreate(
                ['email' => 'siswa2@example.com'],
                ['name' => 'Siswa Dua', 'password' => Hash::make('password'), 'role' => 'siswa', 'email_verified_at' => now()]
            );

            // Create ekskul
            $ekskul = Ekstrakurikuler::firstOrCreate(
                ['nama_ekskul' => 'Ekskul Futsal'],
                ['deskripsi' => 'Ekskul futsal sekolah']
            );

            // Join siswa ke ekskul
            DB::table('siswa_eskuls')->updateOrInsert(
                ['siswa_id' => $siswa1->id, 'ekskul_id' => $ekskul->id],
                ['tanggal_daftar' => now()->toDateString(), 'status' => 'aktif']
            );
            DB::table('siswa_eskuls')->updateOrInsert(
                ['siswa_id' => $siswa2->id, 'ekskul_id' => $ekskul->id],
                ['tanggal_daftar' => now()->toDateString(), 'status' => 'aktif']
            );

            // Assign koordinator to ekskul
            DB::table('koordinator_ekskuls')->updateOrInsert(
                ['user_id' => $koor->id, 'ekskul_id' => $ekskul->id],
                []
            );
        });
    }
}


