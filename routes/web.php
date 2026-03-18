<?php

use App\Models\BukuKasUmum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BapsdController;
use App\Http\Controllers\SptjbController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekapPorsiController;
use App\Http\Controllers\BukuKasUmumController;
use App\Http\Controllers\DaftarNominatifController;
use App\Http\Controllers\LaporanPenggunaanController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/buku-kas-umum', [BukuKasUmumController::class, 'index'])->name('dashboard');
    Route::post('/buku-kas-umum', [BukuKasUmumController::class, 'store'])->name('bukuKasUmum.store');
    Route::put('/buku-kas-umum/{id}', [BukuKasUmumController::class, 'update'])->name('bukuKasUmum.update');
    Route::delete('/buku-kas-umum/{id}', [BukuKasUmumController::class, 'destroy'])->name('bukuKasUmum.destroy');

    // Route Matrix Porsi
    Route::get('/rekap-perhitungan-porsi', [RekapPorsiController::class, 'index'])->name('rekap.index');
    Route::post('/rekap-perhitungan-porsi', [RekapPorsiController::class, 'store'])->name('rekap.store');

    // Route Daftar Nominatif
    Route::get('/daftar-nominatif', [DaftarNominatifController::class, 'index'])->name('nominatif.index');
    Route::post('/daftar-nominatif', [DaftarNominatifController::class, 'store'])->name('nominatif.store');

    // Route Berita Acara Pengalihan Sisa Dana
    Route::get('/berita-acara-pengalihan-sisa-dana', [BapsdController::class, 'index'])->name('bapsd.index');
    Route::post('/berita-acara-pengalihan-sisa-dana', [BapsdController::class, 'store'])->name('bapsd.store');
    Route::get('/berita-acara-pengalihan-sisa-dana/{id}/export', [BapsdController::class, 'export'])->name('bapsd.export');
    Route::delete('/berita-acara-pengalihan-sisa-dana/{id}', [BapsdController::class, 'destroy'])->name('bapsd.destroy');

    // Route Surat Pernyataan Tanggung Jawab
    Route::get('/Surat-Pernyataan-Tanggung-jawab', [SptjbController::class, 'index'])->name('sptjb.index');
    Route::post('/Surat-Pernyataan-Tanggung-jawab', [SptjbController::class, 'store'])->name('sptjb.store');
    Route::get('/Surat-Pernyataan-Tanggung-jawab/{id}/export', [SptjbController::class, 'export'])->name('sptjb.export');
    Route::delete('/Surat-Pernyataan-Tanggung-jawab/{id}', [SptjbController::class, 'destroy'])->name('sptjb.destroy');

    // Route Laporan Penggunaan Anggaran
    Route::get('/laporan-penggunaan-Anggaran', [LaporanPenggunaanController::class, 'index'])->name('lpa.index');
    Route::post('/laporan-penggunaan-Anggaran', [LaporanPenggunaanController::class, 'store'])->name('lpa.store');
    Route::get('/laporan-penggunaan-Anggaran/{id}/export', [LaporanPenggunaanController::class, 'export'])->name('lpa.export');
    Route::delete('/laporan-penggunaan-Anggaran/{id}', [LaporanPenggunaanController::class, 'destroy'])->name('lpa.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
