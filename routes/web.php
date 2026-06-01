<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SdmController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Pegawai Protected Routes
Route::middleware(['auth', 'role:PEGAWAI'])->group(function () {
    Route::get('/perdinku', [PegawaiController::class, 'index'])->name('pegawai.dashboard');
    Route::post('/perdinku/store', [PegawaiController::class, 'store'])->name('perdin.store');
    Route::get('/api/perdin/estimate', [PegawaiController::class, 'estimate'])->name('perdin.estimate');
});

// SDM Protected Routes
Route::middleware(['auth', 'role:SDM'])->group(function () {
    Route::get('/sdm/dashboard', [SdmController::class, 'index'])->name('sdm.dashboard');
    Route::post('/sdm/perdin/{id}/approve', [SdmController::class, 'approve'])->name('sdm.perdin.approve');
    Route::post('/sdm/perdin/{id}/reject', [SdmController::class, 'reject'])->name('sdm.perdin.reject');
    
    // Cities CRUD
    Route::get('/sdm/cities', [SdmController::class, 'cities'])->name('sdm.cities');
    Route::post('/sdm/cities/store', [SdmController::class, 'storeCity'])->name('cities.store');
    Route::delete('/sdm/cities/{id}', [SdmController::class, 'destroyCity'])->name('cities.destroy');
});
