<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;
use App\Models\Kategori;

Route::get('/', fn () => redirect()->route('vendors.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/vendors', [VendorController::class, 'index'])
        ->middleware('role:admin,customer')
        ->name('vendors.index');

    Route::get('/barang', [BarangController::class, 'index'])
        ->middleware('role:admin,customer')
        ->name('barang.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('vendors', VendorController::class)->except(['index', 'show']);
        Route::resource('barang', BarangController::class)->except(['index', 'show']);
    });

});
Route::get('/cek-kategoris', function () {
    return Kategori::all();
});