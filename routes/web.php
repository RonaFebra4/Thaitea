<?php
use App\Http\Controllers\KasirController;
use App\Http\Controllers\MinumanController;
use App\Http\Controllers\PenjualanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.dashboard');
});



Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::get('/kasir/tambah', [KasirController::class, 'create'])->name('kasir.create');
Route::post('/kasir/store', [KasirController::class, 'store'])->name('kasir.store');
Route::get('/kasir/edit/{id}', [KasirController::class, 'edit'])->name('kasir.edit');
Route::put('/kasir/update/{id}', [KasirController::class, 'update'])->name('kasir.update');
Route::delete('/kasir/hapus/{id}', [KasirController::class, 'destroy'])->name('kasir.destroy');

Route::get('/minuman', [MinumanController::class, 'index'])->name('minuman.index');
Route::get('/minuman/tambah', [MinumanController::class, 'create'])->name('minuman.create');
Route::post('/minuman/simpan', [MinumanController::class, 'store'])->name('minuman.store');
Route::get('/minuman/edit{id}', [MinumanController::class, 'edit'])->name('minuman.edit');
Route::put('/minuman/update{id}', [MinumanController::class, 'update'])->name('minuman.update');
Route::delete('/minuman/hapus{id}', [MinumanController::class, 'destroy'])->name('minuman.destroy');

Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/tambah', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan/simpan', [PenjualanController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/edit/{id}', [PenjualanController::class, 'edit'])->name('penjualan.edit');
Route::put('/penjualan/update/{id}', [PenjualanController::class, 'update'])->name('penjualan.update');
Route::delete('/penjualan/hapus/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');


