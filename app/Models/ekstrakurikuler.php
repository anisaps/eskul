<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ekstrakurikuler extends Model
{
    /** @use HasFactory<\Database\Factories\EkstrakurikulerFactory> */
    use HasFactory;

    protected $table = 'ekstrakurikuler';

    protected $fillable = ['nama_ekskul', 'deskripsi'];

    public function siswa()
    {
        return $this->belongsToMany(User::class, 'siswa_ekskul', 'ekskul_id', 'siswa_id')
            ->withPivot('tanggal_daftar', 'status')
            ->withTimestamps();
    }

    public function koordinator()
    {
        return $this->belongsToMany(User::class, 'koordinator_ekskul', 'ekskul_id', 'user_id')
            ->withTimestamps();
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'ekskul_id');
    }
}
