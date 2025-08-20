<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SiswaEskulController;
use App\Http\Controllers\KoordinatorEkskulController;
use App\Http\Controllers\SekolahController;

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

require __DIR__ . '/auth.php';
