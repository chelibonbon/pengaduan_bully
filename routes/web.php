<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\RombelController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TindakLanjutController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// API routes for registration (outside auth middleware)
Route::get('/api/siswa/search', [AuthController::class, 'getSiswaData'])->name('api.siswa.search');
Route::get('/api/guru/search', [AuthController::class, 'getGuruData'])->name('api.guru.search');

Route::get('/coming-soon', function () {
    return view('coming-soon');
})->name('coming.soon');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [LaporanController::class, 'dashboard'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::patch('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Pengaduan routes
    Route::resource('pengaduan', PengaduanController::class);
    Route::post('/pengaduan/{pengaduan}/approve', [PengaduanController::class, 'approve'])->name('pengaduan.approve');
    Route::post('/pengaduan/{pengaduan}/reject', [PengaduanController::class, 'reject'])->name('pengaduan.reject');

    // Tindak Lanjut routes (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengaduan/{pengaduan}/tindak-lanjut/create', [TindakLanjutController::class, 'create'])->name('tindak_lanjut.create');
        Route::post('/pengaduan/{pengaduan}/tindak-lanjut', [TindakLanjutController::class, 'store'])->name('tindak_lanjut.store');
        Route::get('/tindak-lanjut/{tindakLanjut}/edit', [TindakLanjutController::class, 'edit'])->name('tindak_lanjut.edit');
        Route::patch('/tindak-lanjut/{tindakLanjut}', [TindakLanjutController::class, 'update'])->name('tindak_lanjut.update');
        Route::delete('/tindak-lanjut/{tindakLanjut}', [TindakLanjutController::class, 'destroy'])->name('tindak_lanjut.destroy');
        
        // Bukti tindak lanjut
        Route::post('/tindak-lanjut/{tindakLanjut}/bukti', [TindakLanjutController::class, 'addBukti'])->name('tindak_lanjut.bukti.store');
        Route::delete('/bukti-tindak-lanjut/{bukti}', [TindakLanjutController::class, 'deleteBukti'])->name('bukti_tindak_lanjut.destroy');
    });

    // Laporan routes
    Route::get('/laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
    Route::get('/laporan/histori', [LaporanController::class, 'histori'])->name('laporan.histori');
    Route::get('/laporan/filter', [LaporanController::class, 'filterHistori'])->name('laporan.filter');
    Route::get('/laporan/print', [LaporanController::class, 'print'])->name('laporan.print');

    // Export routes (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
        Route::get('/laporan/statistik', [LaporanController::class, 'statistik'])->name('laporan.statistik');
    });

    // Data Master (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('guru', GuruController::class);
        Route::resource('siswa', SiswaController::class);
        Route::resource('rombel', RombelController::class);
    });
});
