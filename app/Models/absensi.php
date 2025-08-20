<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class absensi extends Model
{
    /** @use HasFactory<\Database\Factories\AbsensiFactory> */
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = ['siswa_id', 'ekskul_id', 'tanggal', 'status', 'keterangan', 'dibuat_oleh'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function ekskul()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }

    public function koordinator()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
