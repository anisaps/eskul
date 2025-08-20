<?php

namespace App\Http\Controllers;

use App\Models\KasTransaction;
use App\Models\KasSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Ekstrakurikuler;
use Symfony\Component\HttpFoundation\Response;

class KasController extends Controller
{
	public function index(Request $request)
	{
		// Hanya bendahara yang bisa melihat aliran kas
		$this->authorizeRoles(['bendahara']);

		$ekskulId = $request->query('ekskul_id');
		$transactions = KasTransaction::query()
			->with('member')
			->when($ekskulId, fn($q) => $q->where('ekskul_id', $ekskulId))
			->orderByDesc('date')
			->paginate(20)
			->appends(['ekskul_id' => $ekskulId]);

		$setting = $ekskulId ? KasSetting::where('ekskul_id', $ekskulId)->first() : null;
		$eksuls = Ekstrakurikuler::orderBy('nama_ekskul')->get(['id','nama_ekskul']);
		$members = collect();
		if ($ekskulId) {
			$members = User::query()
				->join('siswa_eskuls', 'users.id', '=', 'siswa_eskuls.siswa_id')
				->where('siswa_eskuls.ekskul_id', $ekskulId)
				->select('users.id', 'users.name')
				->orderBy('users.name')
				->get();
		}

		$query = KasTransaction::query()->when($ekskulId, fn($q) => $q->where('ekskul_id', $ekskulId));
		$totalIncome = (clone $query)->where('type', 'income')->sum('amount');
		$totalExpense = (clone $query)->where('type', 'expense')->sum('amount');
		$balance = $totalIncome - $totalExpense;

		return view('kas.index', compact('transactions', 'setting', 'eksuls', 'members', 'ekskulId', 'totalIncome', 'totalExpense', 'balance'));
	}

	public function storeIncome(Request $request): \Illuminate\Http\RedirectResponse
	{
		$this->authorizeRoles(['bendahara', 'koordinator_ekskul']);

		$validated = $request->validate([
			'ekskul_id' => ['required', 'integer'],
			'member_id' => ['required', 'integer'],
			'amount' => ['required', 'numeric', 'min:0'],
			'date' => ['required', 'date'],
			'notes' => ['nullable', 'string'],
		]);

		KasTransaction::create([
			'ekskul_id' => $validated['ekskul_id'],
			'recorded_by' => Auth::id(),
			'type' => 'income',
			'member_id' => $validated['member_id'],
			'amount' => $validated['amount'],
			'date' => $validated['date'],
			'notes' => $validated['notes'] ?? null,
		]);

		return back()->with('status', 'Pemasukan kas dicatat.');
	}

	public function storeExpense(Request $request): \Illuminate\Http\RedirectResponse
	{
		$this->authorizeRoles(['bendahara']);

		$validated = $request->validate([
			'ekskul_id' => ['required', 'integer'],
			'amount' => ['required', 'numeric', 'min:0'],
			'date' => ['required', 'date'],
			'reason' => ['required', 'string'],
			'notes' => ['nullable', 'string'],
		]);

		KasTransaction::create([
			'ekskul_id' => $validated['ekskul_id'],
			'recorded_by' => Auth::id(),
			'type' => 'expense',
			'member_id' => null,
			'amount' => $validated['amount'],
			'date' => $validated['date'],
			'reason' => $validated['reason'],
			'notes' => $validated['notes'] ?? null,
		]);

		return back()->with('status', 'Pengeluaran kas dicatat.');
	}

	public function saveSetting(Request $request): \Illuminate\Http\RedirectResponse
	{
		$this->authorizeRoles(['bendahara']);

		$validated = $request->validate([
			'ekskul_id' => ['required', 'integer'],
			'frequency_type' => ['required', 'in:weekly,monthly,custom'],
			'interval_value' => ['required', 'integer', 'min:1'],
			'start_date' => ['nullable', 'date'],
			'amount_per_period' => ['required', 'numeric', 'min:0'],
		]);

		$setting = KasSetting::firstOrNew(['ekskul_id' => $validated['ekskul_id']]);
		if ($setting->exists && $setting->locked) {
			return back()->withErrors(['locked' => 'Pengaturan sudah dikunci dan tidak dapat diubah.']);
		}

		$setting->fill($validated);
		$setting->created_by = $setting->created_by ?: Auth::id();
		$setting->locked = true; // lock immediately after first save
		$setting->locked_at = now();
		$setting->save();

		return back()->with('status', 'Pengaturan kas disimpan dan dikunci.');
	}

	public function analytics(Request $request)
	{
		$this->authorizeRoles(['bendahara', 'koordinator_ekskul']);

		$ekskulId = $request->query('ekskul_id');
		$query = KasTransaction::query()->when($ekskulId, fn($q) => $q->where('ekskul_id', $ekskulId));

		$totalIncome = (clone $query)->where('type', 'income')->sum('amount');
		$totalExpense = (clone $query)->where('type', 'expense')->sum('amount');
		$balance = $totalIncome - $totalExpense;

		return response()->json([
			'total_income' => (float) $totalIncome,
			'total_expense' => (float) $totalExpense,
			'balance' => (float) $balance,
		]);
	}

	public function exportCsv(Request $request): StreamedResponse
	{
		$this->authorizeRoles(['bendahara']);

		$ekskulId = $request->query('ekskul_id');
		$transactions = KasTransaction::query()->when($ekskulId, fn($q) => $q->where('ekskul_id', $ekskulId))->orderBy('date')->get();

		$headers = [
			'Content-Type' => 'text/csv',
			'Content-Disposition' => 'attachment; filename="kas_transactions.csv"',
		];

		$callback = function () use ($transactions) {
			$handle = fopen('php://output', 'w');
			fputcsv($handle, ['ID', 'Ekskul', 'Tanggal', 'Tipe', 'Member', 'Jumlah', 'Alasan', 'Catatan']);
			foreach ($transactions as $t) {
				fputcsv($handle, [
					$t->id,
					$t->ekskul_id,
					$t->date?->format('Y-m-d'),
					$t->type,
					$t->member_id,
					$t->amount,
					$t->reason,
					$t->notes,
				]);
			}
			fclose($handle);
		};

		return response()->stream($callback, 200, $headers);
	}

	public function exportExcel(Request $request)
	{
		$this->authorizeRoles(['bendahara']);
		if (!class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
			return response()->json(['message' => 'Excel package not installed'], Response::HTTP_NOT_IMPLEMENTED);
		}
		$ekskulId = $request->query('ekskul_id');
		$fileName = 'kas_transactions'.($ekskulId ? '_ekskul_'.$ekskulId : '').'.xlsx';
		return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\KasTransactionsExport($ekskulId ? (int)$ekskulId : null), $fileName);
	}

	public function exportPdf(Request $request)
	{
		$this->authorizeRoles(['bendahara']);
		if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
			return response()->json(['message' => 'PDF package not installed'], Response::HTTP_NOT_IMPLEMENTED);
		}
		$ekskulId = $request->query('ekskul_id');
		$transactions = KasTransaction::query()
			->with('member')
			->when($ekskulId, fn($q) => $q->where('ekskul_id', $ekskulId))
			->orderBy('date')
			->get();
		$pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('kas.pdf', [
			'transactions' => $transactions,
			'ekskulId' => $ekskulId,
		]);
		return $pdf->download('kas_transactions'.($ekskulId ? '_ekskul_'.$ekskulId : '').'.pdf');
	}

	private function authorizeRoles(array $allowedRoles): void
	{
		$user = Auth::user();
		if (!$user || !in_array($user->role, $allowedRoles, true)) {
			abort(403);
		}
	}
}


