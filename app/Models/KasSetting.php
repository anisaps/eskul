<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasSetting extends Model
{
	/** @use HasFactory<\Database\Factories\KasSettingFactory> */
	use HasFactory;

	protected $table = 'kas_settings';

	protected $fillable = [
		'ekskul_id',
		'created_by',
		'frequency_type',
		'interval_value',
		'start_date',
		'amount_per_period',
		'locked',
		'locked_at',
	];

	public function ekskul()
	{
		return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
	}

	public function creator()
	{
		return $this->belongsTo(User::class, 'created_by');
	}
}


