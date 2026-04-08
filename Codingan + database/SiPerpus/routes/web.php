<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    BukuController,
    TransaksiController,
    UserController,
    DaftarController,
    AnggotaController
};

Route::controller(UserController::class)->group(function () {
    Route::get('/', 'index')->name('login');
    Route::post('/login', 'verifikasi')->name('login.verifikasi');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/dashboard', 'dashboard')->name('dashboard')->middleware('auth'); 
});

Route::controller(DaftarController::class)->group(function () {
    Route::get('/daftar', 'index')->name('daftar');
    Route::post('/daftar/store', 'store')->name('daftar.store');
});

// Protected routes - require authentication
Route::middleware('auth')->group(function () {
    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        Route::controller(AnggotaController::class)->group(function () {
            Route::get('/anggota', 'index')->name('anggota.index');
            Route::get('/anggota/create', 'create')->name('anggota.create');
            Route::post('/anggota/store', 'store')->name('anggota.store');
            Route::get('/anggota/{id}/edit', 'edit')->name('anggota.edit.show');
            Route::post('/anggota/{id}/update', 'update')->name('anggota.update');
            Route::delete('/anggota/{id}/delete', 'destroy')->name('anggota.delete');
        });
    });

    // Buku routes - Admin can do everything, Anggota can only view/search
    Route::controller(BukuController::class)->group(function () {
        Route::get('/buku', 'index')->name('buku.index');
        Route::middleware('role:admin')->group(function () {
            Route::get('/buku/create', 'create')->name('buku.create');
            Route::post('/buku/store', 'store')->name('buku.store');
            Route::get('/buku/{id}/edit', 'edit')->name('buku.edit.show');
            Route::post('/buku/{id}/update', 'update')->name('buku.update');
            Route::delete('/buku/{id}/delete', 'destroy')->name('buku.delete');
        });
    });

    // Transaksi routes - Admin can see all, Anggota can only see their own
    Route::controller(TransaksiController::class)->group(function () {
        Route::get('/transaksi', 'index')->name('transaksi.index');
        Route::get('/transaksi/create', 'create')->name('transaksi.create');
        Route::post('/transaksi/store', 'store')->name('transaksi.store');
        Route::get('/transaksi/{id}/detail', 'detail')->name('transaksi.detail');
        Route::post('/transaksi/{id}/kembalikan', 'kembalikan')->name('transaksi.kembalikan');
        Route::middleware('role:admin')->group(function () {
            Route::delete('/transaksi/{id}/delete', 'destroy')->name('transaksi.delete');
            Route::get('/transaksi/{id}/edit', 'edit')->name('transaksi.edit.show');
            Route::post('/transaksi/{id}/update', 'update')->name('transaksi.update');
        });
    });
});
