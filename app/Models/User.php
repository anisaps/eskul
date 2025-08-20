<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi siswa ke ekskul
    public function ekstrakurikuler()
    {
        return $this->belongsToMany(Ekstrakurikuler::class, 'siswa_ekskul', 'siswa_id', 'ekskul_id')
            ->withPivot('tanggal_daftar', 'status')
            ->withTimestamps();
    }

    // Relasi koordinator ke ekskul
    public function koordinatorEkskul()
    {
        return $this->belongsToMany(Ekstrakurikuler::class, 'koordinator_ekskul', 'user_id', 'ekskul_id')
            ->withTimestamps();
    }

    // Relasi absensi siswa
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }

    // Relasi absensi sebagai koordinator (yang input data)
    public function absensiDibuat()
    {
        return $this->hasMany(Absensi::class, 'dibuat_oleh');
    }
}
