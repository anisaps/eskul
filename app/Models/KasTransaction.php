<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KasTransaction extends Model
{
	/** @use HasFactory<\Database\Factories\KasTransactionFactory> */
	use HasFactory;

	protected $table = 'kas_transactions';

	protected $fillable = [
		'ekskul_id',
		'recorded_by',
		'type',
		'member_id',
		'amount',
		'date',
		'reason',
		'notes',
	];

	protected $casts = [
		'date' => 'date',
		'amount' => 'decimal:2',
	];

	public function ekskul()
	{
		return $this->belongsTo(Ekstrakurikuler::class, 'ekskul_id');
	}

	public function recorder()
	{
		return $this->belongsTo(User::class, 'recorded_by');
	}

	public function member()
	{
		return $this->belongsTo(User::class, 'member_id');
	}
}


