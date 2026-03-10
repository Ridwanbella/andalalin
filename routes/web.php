<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\KategoriBangkitanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PengajuanController;
use App\Http\Middleware\CekLokasiDipilih;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// =============================================
// RUTE PEMOHON
// =============================================

// Pilih Lokasi (tanpa middleware CekLokasiDipilih agar tidak redirect loop)
Route::middleware(['auth', 'role:pemohon'])->prefix('pemohon')->name('pemohon.')->group(function () {
    Route::get('/pilih-lokasi', [LokasiController::class, 'index'])->name('lokasi');
    Route::post('/pilih-lokasi', [LokasiController::class, 'store'])->name('lokasi.store');
});

// Semua rute pemohon lainnya (wajib sudah pilih lokasi)
Route::middleware(['auth', 'role:pemohon', CekLokasiDipilih::class])->prefix('pemohon')->name('pemohon.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [PengajuanController::class, 'index'])->name('dashboard');

    // Pengajuan Andalalin
    Route::get('/pengajuan/baru', [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::get('/pengajuan/{pengajuan}/edit', [PengajuanController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{pengajuan}', [PengajuanController::class, 'update'])->name('pengajuan.update');
    Route::delete('/pengajuan/{pengajuan}', [PengajuanController::class, 'destroy'])->name('pengajuan.destroy');
    Route::post('/pengajuan/{pengajuan}/submit', [PengajuanController::class, 'submitDraft'])->name('pengajuan.submit');
    Route::get('/pengajuan/{pengajuan}/upload', [PengajuanController::class, 'uploadForm'])->name('pengajuan.upload');

    // Dokumen
    Route::post('/pengajuan/{pengajuan}/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])->name('dokumen.download');
    Route::delete('/dokumen/{dokumen}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');

    // API Kategori Bangkitan (cascading dropdown)
    Route::get('/api/kategori-bangkitan/roots', [KategoriBangkitanController::class, 'roots'])->name('api.bangkitan.roots');
    Route::get('/api/kategori-bangkitan/{parentId}/children', [KategoriBangkitanController::class, 'children'])->name('api.bangkitan.children');
});

// =============================================
// RUTE ADMIN & PENILAI
// =============================================
Route::middleware(['auth', 'role:admin,penilai'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Pengajuan
    Route::get('/pengajuan', [AdminController::class, 'pengajuanIndex'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [AdminController::class, 'pengajuanShow'])->name('pengajuan.show');
    Route::post('/pengajuan/{pengajuan}/verifikasi', [AdminController::class, 'verifikasi'])->name('pengajuan.verifikasi');
    Route::get('/pengajuan/{pengajuan}/penilaian', [AdminController::class, 'penilaianForm'])->name('pengajuan.penilaian');
    Route::post('/pengajuan/{pengajuan}/penilaian', [AdminController::class, 'penilaianStore'])->name('pengajuan.penilaian.store');

    // Dokumen admin
    Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])->name('dokumen.download');
    Route::post('/dokumen/{dokumen}/verifikasi', [AdminController::class, 'verifikasiDokumen'])->name('dokumen.verifikasi');

    // Manajemen Pengguna
    Route::get('/pengguna', [AdminController::class, 'penggunaDaftar'])->name('pengguna.index');
    Route::post('/pengguna/{user}/role', [AdminController::class, 'penggunaUpdateRole'])->name('pengguna.role');
});
