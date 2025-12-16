<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KoordinatorController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SkripsiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth'])->group(function () {
    Route::resource('prodi', ProdiController::class);
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('koordinator', KoordinatorController::class)->except(['show']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('staff', StaffController::class)->except(['show']);
});

// Mahasiswa — Upload Skripsi
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::resource('skripsi', SkripsiController::class);
});

// khusus koordinator
Route::middleware(['auth', 'role:prodi'])->group(function () {

    Route::get('/koordinator/skripsi', [SkripsiController::class, 'verifikasiIndex'])
        ->name('koordinator.skripsi.index');

    Route::get('/koordinator/skripsi/{skripsi}', [SkripsiController::class, 'verifikasiShow'])
        ->name('koordinator.skripsi.show');

    Route::post('/koordinator/skripsi/{skripsi}/approve', [SkripsiController::class, 'approve'])
        ->name('koordinator.skripsi.approve');

    Route::post('/koordinator/skripsi/{skripsi}/reject', [SkripsiController::class, 'reject'])
        ->name('koordinator.skripsi.reject');

    // routes/web.php

Route::middleware(['auth', 'role:staffperpus'])->group(function () {

    Route::get('/staff-perpus/skripsi', [SkripsiController::class, 'perpustakaanIndex'])
        ->name('perpus.skripsi.index');

    Route::get('/staff-perpus/skripsi/{skripsi}', [SkripsiController::class, 'perpustakaanShow'])
        ->name('perpus.skripsi.show');
});

});
 



require __DIR__.'/auth.php';
