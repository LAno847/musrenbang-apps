<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\UsulanController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\KelurahanController;
use App\Http\Controllers\UserController;

Route::prefix('dashboard')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', UserController::class);

   
        Route::patch('usulan/{usulan}/status', [UsulanController::class, 'updateStatus'])
            ->name('usulan.status.update');

        // Tambahkan destroy pada resource usulan
        Route::resource('usulan', UsulanController::class)->only(['index', 'show', 'destroy']);

        Route::resource('kecamatan', KecamatanController::class);
        Route::resource('kelurahan', KelurahanController::class);
    });


Route::controller(LandingPageController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/visi-misi', 'visiMisi')->name('visi-misi');
    Route::get('/usulan-masuk', 'usulanMasuk')->name('usulan-masuk');
    Route::get('/kecamatan/{kecamatan}/kelurahans', 'kelurahansByKecamatan')->name('kecamatan.kelurahans');
    Route::get('/program-unggulan', 'programUnggulan')->name('program-unggulan');
    Route::middleware('auth')->group(function () {
        Route::get('/kirim-usulan', 'kirimUsulan')->name('kirim-usulan');
    });

    Route::get('/monitoring', 'monitoring')->name('monitoring');

    // Detail usulan publik (landing page)
    Route::get('/usulan/{usulan}', 'usulanDetail')->name('usulan.detail');
});

// Tambahkan route untuk menyimpan usulan (hanya untuk user yang login)
Route::middleware('auth')->group(function () {
    Route::post('/kirim-usulan', [UsulanController::class, 'store'])->name('usulan.store');
    Route::post('/usulan/{usulan}/support', [LandingPageController::class, 'supportUsulan'])->name('usulan.support');
});

Route::get('/customer-service', function () {
    return view('auth.customerService');
})->name('customer-service');
