<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SiswaEskulController;
use App\Http\Controllers\KoordinatorEkskulController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\KasController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    } elseif ($user->role === 'koordinator_ekskul') {
        return redirect()->route('koordinator.dashboard');
    } elseif ($user->role === 'koordinator_sekolah') {
        return redirect()->route('sekolah.dashboard');
    }

    return abort(403);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/siswa/dashboard', [App\Http\Controllers\SiswaEskulController::class, 'index'])->name('siswa.dashboard');
});

// Koordinator Ekskul
Route::middleware(['auth', 'role:koordinator_ekskul'])->group(function () {
    Route::get('/koordinator/dashboard', [App\Http\Controllers\KoordinatorEkskulController::class, 'index'])->name('koordinator.dashboard');
    Route::get('/koordinator/ekskul/{id}', [App\Http\Controllers\KoordinatorEkskulController::class, 'showEkskul'])->name('koordinator.ekskul.show');
});

// Koordinator Sekolah
Route::middleware(['auth', 'role:koordinator_sekolah'])->group(function () {
    Route::get('/sekolah/dashboard', [App\Http\Controllers\SekolahController::class, 'index'])->name('sekolah.dashboard');
});

// Kas
Route::middleware(['auth', 'role:bendahara'])->group(function () {
	Route::get('/kas', [KasController::class, 'index'])->name('kas.index');
	Route::post('/kas/income', [KasController::class, 'storeIncome'])->name('kas.income.store');
	Route::post('/kas/expense', [KasController::class, 'storeExpense'])->name('kas.expense.store');
	Route::post('/kas/setting', [KasController::class, 'saveSetting'])->name('kas.setting.save');
	Route::get('/kas/export/csv', [KasController::class, 'exportCsv'])->name('kas.export.csv');
	Route::get('/kas/export/excel', [KasController::class, 'exportExcel'])->name('kas.export.excel');
	Route::get('/kas/export/pdf', [KasController::class, 'exportPdf'])->name('kas.export.pdf');
});

Route::middleware(['auth', 'role:bendahara,koordinator_ekskul'])->group(function () {
	Route::get('/kas/analytics', [KasController::class, 'analytics'])->name('kas.analytics');
});

require __DIR__ . '/auth.php';
