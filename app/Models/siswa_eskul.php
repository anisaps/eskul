<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class siswa_eskul extends Model
{
    /** @use HasFactory<\Database\Factories\SiswaEskulFactory> */
    use HasFactory;

    protected $table = 'siswa_ekskul';

    protected $fillable = ['siswa_id', 'ekskul_id', 'tanggal_daftar', 'status'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function ekskul()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }
}
