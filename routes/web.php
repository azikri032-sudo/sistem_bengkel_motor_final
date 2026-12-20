
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\JenisServisController;
use App\Http\Controllers\TransaksiServisController;
use App\Http\Controllers\LaporanController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Semua halaman hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Master Data
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('kendaraan', KendaraanController::class);
    Route::resource('mekanik', MekanikController::class);
    Route::resource('jenis-servis', JenisServisController::class);

    // Operasional
    Route::resource('transaksi-servis', TransaksiServisController::class);

    // Laporan
    Route::get('/laporan/servis', [LaporanController::class, 'servis'])
        ->name('laporan.servis');

    Route::get('/laporan/pendapatan', [LaporanController::class, 'pendapatan'])
        ->name('laporan.pendapatan');

    Route::get('/laporan/mekanik', [LaporanController::class, 'mekanik'])
        ->name('laporan.mekanik');

    // Profil Admin
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';
