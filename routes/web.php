<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {

    
    // Grup baru ini khusus untuk admin
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::resource('alats', AlatController::class);
        Route::resource('peminjamans', PeminjamanController::class);
        Route::resource('pengembalians', PengembalianController::class);
    });

    // Menu Khusus Petugas (Persetujuan & Verifikasi) 
    Route::controller(PetugasController::class)->prefix('petugas')->name('persetujuan.')->group(function () {
        Route::get('/persetujuan', 'index')->name('index');
        
        // Alur Peminjaman (diajukan -> dipinjam/ditolak)
        Route::post('/persetujuan/{id}/setujui-pinjam', 'setujuiPeminjaman')->name('setujuiPinjam');
        Route::post('/persetujuan/{id}/tolak-pinjam', 'tolakPeminjaman')->name('tolakPinjam');
        
        // Alur Pengembalian (pengembalian -> dikembalikan)
        Route::get('/persetujuan/{id}/verifikasi-kembali', 'formPengembalian')->name('formKembali');
        Route::post('/persetujuan/{id}/proses-kembali', 'setujuiPengembalian')->name('prosesKembali');

        Route::get('/laporan', 'laporan')->name('laporan');
    });

    // Menu Peminjam
    Route::prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/alat', [PeminjamController::class, 'indexAlat'])->name('alat.index');
        
        Route::get('/peminjaman', [PeminjamController::class, 'indexPeminjaman'])->name('peminjaman.index');
        Route::get('/peminjaman/tambah', [PeminjamController::class, 'createPeminjaman'])->name('peminjaman.create');
        Route::post('/peminjaman/simpan', [PeminjamController::class, 'storePeminjaman'])->name('peminjaman.store');
        
        Route::get('/peminjaman/{id}/edit', [PeminjamController::class, 'editPeminjaman'])->name('peminjaman.edit');
        Route::put('/peminjaman/{id}/update', [PeminjamController::class, 'updatePeminjaman'])->name('peminjaman.update');
        
        Route::post('/peminjaman/{id}/kembalikan', [PeminjamController::class, 'ajukanPengembalian'])->name('peminjaman.kembali');

        Route::get('/pengembalian', [PeminjamController::class, 'indexPengembalian'])->name('pengembalian.index');
    });
});

require __DIR__.'/auth.php';
