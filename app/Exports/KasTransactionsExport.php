<?php

namespace App\Exports;

use App\Models\KasTransaction;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KasTransactionsExport implements FromArray, WithHeadings
{
	private ?int $ekskulId;

	public function __construct(?int $ekskulId)
	{
		$this->ekskulId = $ekskulId;
	}

	public function array(): array
	{
		$transactions = KasTransaction::query()
			->when($this->ekskulId, fn($q) => $q->where('ekskul_id', $this->ekskulId))
			->orderBy('date')
			->get();

		return $transactions->map(function ($t) {
			return [
				$t->id,
				$t->ekskul_id,
				optional($t->date)->format('Y-m-d'),
				$t->type,
				$t->member_id,
				$t->amount,
				$t->reason,
				$t->notes,
			];
		})->toArray();
	}

	public function headings(): array
	{
		return ['ID', 'Ekskul', 'Tanggal', 'Tipe', 'Member', 'Jumlah', 'Alasan', 'Catatan'];
	}
}


