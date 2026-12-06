<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\LahanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PupukPemupukanController;
use App\Http\Controllers\UlasanProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WhatsAppController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Hulu Pertanian
    Route::resource('petani', PetaniController::class)->only(['index', 'store', 'destroy']);
    Route::resource('lahan', LahanController::class)->only(['index', 'store', 'destroy']);
    Route::resource('produk', ProdukController::class)->only(['index', 'store', 'destroy']);

    Route::get('/pupuk', [PupukPemupukanController::class, 'index'])->name('pupuk.index');
    Route::post('/pupuk', [PupukPemupukanController::class, 'storePupuk'])->name('pupuk.store');
    Route::delete('/pupuk/{pupuk}', [PupukPemupukanController::class, 'destroyPupuk'])->name('pupuk.destroy');
    Route::post('/pemupukan', [PupukPemupukanController::class, 'storePemupukan'])->name('pemupukan.store');

    Route::resource('panen', PanenController::class)->only(['index', 'store', 'destroy']);
    Route::post('/panen/{panen}/kirim-wa', [PanenController::class, 'kirimWa'])->name('panen.kirim-wa');

    // Hilir & Rantai Pasok
    Route::resource('distributor', DistributorController::class)->only(['index', 'store', 'destroy']);
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::post('/pembayaran/{pembayaran}/lunas', [PesananController::class, 'konfirmasiBayar'])->name('pembayaran.lunas');

    Route::get('/pengiriman', [PengirimanController::class, 'index'])->name('pengiriman.index');
    Route::post('/pengiriman', [PengirimanController::class, 'store'])->name('pengiriman.store');
    Route::patch('/pengiriman/{pengiriman}/status', [PengirimanController::class, 'updateStatus'])->name('pengiriman.status');

    Route::get('/ulasan', [UlasanProdukController::class, 'index'])->name('ulasan.index');
    Route::post('/ulasan', [UlasanProdukController::class, 'store'])->name('ulasan.store');

    // WhatsApp Fonnte & Laporan PDF/Excel
    Route::get('/whatsapp', [WhatsAppController::class, 'index'])->name('whatsapp.index');
    Route::post('/whatsapp/send', [WhatsAppController::class, 'sendCustom'])->name('whatsapp.send');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf/panen', [LaporanController::class, 'exportPdfPanen'])->name('laporan.pdf.panen');
    Route::get('/laporan/pdf/rantai-pasok', [LaporanController::class, 'exportPdfRantaiPasok'])->name('laporan.pdf.rantai-pasok');
    Route::get('/laporan/excel/panen', [LaporanController::class, 'exportExcelPanen'])->name('laporan.excel.panen');
    Route::get('/laporan/excel/pesanan', [LaporanController::class, 'exportExcelPesanan'])->name('laporan.excel.pesanan');
    Route::get('/laporan/excel/full', [LaporanController::class, 'exportExcelFull'])->name('laporan.excel.full');

    // Manajemen User (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
