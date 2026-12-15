<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PeminjamanController;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);


Route::get('/peminjaman/inner', [PeminjamanController::class, 'inner']);
Route::get('/peminjaman/left', [PeminjamanController::class, 'left']);
Route::get('/peminjaman/aktif', [PeminjamanController::class, 'aktif']);
Route::get('/peminjaman/jumlah', [PeminjamanController::class, 'jumlah']);
Route::get('/peminjaman/relasi', [PeminjamanController::class, 'relasi']);
