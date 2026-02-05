<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuthController;
use Illuminate\Container\Attributes\Auth;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'authenticate'])->name('loginProcess');

// Routes yang memerlukan login
Route::middleware('checkLogin')->group(function () {
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Routes yang memerlukan role admin
    Route::middleware('isAdmin')->group(function () {
        Route::get('user', [PenggunaController::class, 'index'])->name('user');
        Route::get('user/create', [PenggunaController::class, 'create'])->name('userCreate');
        Route::post('user/store', [PenggunaController::class, 'store'])->name('userStore');
        Route::get('user/edit/{id}', [PenggunaController::class, 'edit'])->name('userEdit');
        Route::post('user/update/{id}', [PenggunaController::class, 'update'])->name('userUpdate');
        Route::delete('user/destroy/{id}', [PenggunaController::class, 'destroy'])->name('userDestroy');

        Route::get('alat', [AlatController::class, 'index'])->name('alat');
        Route::get('alat/create', [AlatController::class, 'create'])->name('alatCreate');
        Route::post('alat/store', [AlatController::class, 'store'])->name('alatStore');
        Route::get('alat/edit/{id}', [AlatController::class, 'edit'])->name('alatEdit');
        Route::post('alat/update/{id}', [AlatController::class, 'update'])->name('alatUpdate');
        Route::delete('alat/destroy/{id}', [AlatController::class, 'destroy'])->name('alatDestroy');

        Route::get('kategori', [KategoriController::class, 'index'])->name('kategori');
        Route::get('kategori/create', [KategoriController::class, 'create'])->name('kategoriCreate');
        Route::post('kategori/store', [KategoriController::class, 'store'])->name('kategoriStore');
        Route::get('kategori/edit/{id}', [KategoriController::class, 'edit'])->name('kategoriEdit');
        Route::post('kategori/update/{id}', [KategoriController::class, 'update'])->name('kategoriUpdate');
        Route::delete('kategori/destroy/{id}', [KategoriController::class, 'destroy'])->name('kategoriDestroy');

        Route::get('peminjaman', [\App\Http\Controllers\PeminjamanController::class, 'index'])->name('peminjaman');
        Route::get('peminjaman/create', [\App\Http\Controllers\PeminjamanController::class, 'create'])->name('peminjamanCreate');
        Route::post('peminjaman/store', [\App\Http\Controllers\PeminjamanController::class, 'store'])->name('peminjamanStore');
        Route::get('peminjaman/edit/{id}', [\App\Http\Controllers\PeminjamanController::class, 'edit'])->name('peminjamanEdit');
        Route::post('peminjaman/update/{id}', [\App\Http\Controllers\PeminjamanController::class, 'update'])->name('peminjamanUpdate');
        Route::delete('peminjaman/destroy/{id}', [\App\Http\Controllers\PeminjamanController::class, 'destroy'])->name('peminjamanDestroy');

        Route::get('pengembalian', [\App\Http\Controllers\PengembalianController::class, 'index'])->name('pengembalian');
        Route::get('pengembalian/create', [\App\Http\Controllers\PengembalianController::class, 'create'])->name('pengembalianCreate');
        Route::post('pengembalian/store', [\App\Http\Controllers\PengembalianController::class, 'store'])->name('pengembalianStore');
        Route::get('pengembalian/edit/{id}', [\App\Http\Controllers\PengembalianController::class, 'edit'])->name('pengembalianEdit');
        Route::post('pengembalian/update/{id}', [\App\Http\Controllers\PengembalianController::class, 'update'])->name('pengembalianUpdate');
        Route::delete('pengembalian/destroy/{id}', [\App\Http\Controllers\PengembalianController::class, 'destroy'])->name('pengembalianDestroy');

        Route::get('log-aktivitas', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('logAktivitas');
        Route::get('log-aktivitas/{id}', [\App\Http\Controllers\ActivityLogController::class, 'show'])->name('logAktivitasShow');
        Route::post('log-aktivitas/export', [\App\Http\Controllers\ActivityLogController::class, 'export'])->name('logAktivitasExport');
    });

    Route::middleware('isPetugas')->group(function () {
        Route::get('pengajuan', [\App\Http\Controllers\PeminjamanController::class, 'pengajuanindex'])->name('pengajuan');
        Route::get('pengajuan/{id}', [\App\Http\Controllers\PeminjamanController::class, 'show'])->name('pengajuan.show');
        Route::post('pengajuan/{id}/setujui', [\App\Http\Controllers\PeminjamanController::class, 'setujui'])->name('pengajuan.setujui');
        Route::post('pengajuan/{id}/tolak', [\App\Http\Controllers\PeminjamanController::class, 'tolak'])->name('pengajuan.tolak');

        Route::get('pengembalian-verifikasi', [\App\Http\Controllers\PengembalianController::class, 'petugasIndex'])->name('petugasPengembalian');
        Route::get('pengembalian-verifikasi/{id}', [\App\Http\Controllers\PengembalianController::class, 'petugasShow'])->name('petugasPengembalian.show');
        Route::post('pengembalian-verifikasi/{id}/setujui', [\App\Http\Controllers\PengembalianController::class, 'petugasSetujui'])->name('petugasPengembalian.setujui');
        Route::post('pengembalian-verifikasi/{id}/tolak', [\App\Http\Controllers\PengembalianController::class, 'petugasTolak'])->name('petugasPengembalian.tolak');

        Route::get('laporan/peminjaman', [\App\Http\Controllers\PeminjamanController::class, 'laporan'])->name('laporanPeminjaman');
        Route::post('laporan/peminjaman/filter', [\App\Http\Controllers\PeminjamanController::class, 'laporanFilter'])->name('laporanPeminjamanFilter');
        Route::post('laporan/peminjaman/excel', [\App\Http\Controllers\PeminjamanController::class, 'laporanExcel'])->name('laporanPeminjamanExcel');
        Route::post('laporan/peminjaman/pdf', [\App\Http\Controllers\PeminjamanController::class, 'laporanPdf'])->name('laporanPeminjamanPdf');
        Route::post('laporan/peminjaman/cetak', [\App\Http\Controllers\PeminjamanController::class, 'laporanCetak'])->name('laporanPeminjamanCetak');

        Route::get('laporan/pengembalian', [\App\Http\Controllers\PengembalianController::class, 'laporan'])->name('laporanPengembalian');
        Route::post('laporan/pengembalian/filter', [\App\Http\Controllers\PengembalianController::class, 'laporanFilter'])->name('laporanPengembalianFilter');
        Route::post('laporan/pengembalian/cetak', [\App\Http\Controllers\PengembalianController::class, 'laporanCetak'])->name('laporanPengembalianCetak');
    });

    Route::middleware('isPeminjam')->group(function () {
        Route::get('alat-peminjam', [AlatController::class, 'alatindex'])->name('alatPeminjam');
        Route::get('peminjaman-peminjam/create', [\App\Http\Controllers\PeminjamanController::class, 'createpinjam'])->name('pinjamCreate');
        Route::post('peminjaman-peminjam/store', [\App\Http\Controllers\PeminjamanController::class, 'storepinjam'])->name('pinjamStore');

        Route::get('riwayat-peminjaman', [\App\Http\Controllers\PeminjamanController::class, 'riwayatpinjam'])->name('riwayatPinjam');
        Route::get('pengembalian-peminjam/create', [\App\Http\Controllers\PeminjamanController::class, 'createkembali'])
            ->name('pengembalianPeminjamCreate');
        Route::post('pengembalian-peminjam/store', [\App\Http\Controllers\PeminjamanController::class, 'storekembali'])
            ->name('pengembalianPeminjamStore');
    });
});
