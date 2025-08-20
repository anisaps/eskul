<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class koordinator_ekskul extends Model
{
    /** @use HasFactory<\Database\Factories\KoordinatorEkskulFactory> */
    use HasFactory;

    protected $table = 'koordinator_ekskul';

    protected $fillable = ['user_id', 'ekskul_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ekskul()
    {
        return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
    }
}
