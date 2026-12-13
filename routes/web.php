<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KhsController;

Route::get('/', [DashboardController::class, 'index']);

Route::get('/mahasiswa', [KhsController::class, 'mahasiswa']);
Route::get('/dosen', [KhsController::class, 'dosen']);
Route::get('/matakuliah', [KhsController::class, 'matakuliah']);

Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::get('/transaksi/create', [TransaksiController::class, 'create']);
Route::post('/transaksi', [TransaksiController::class, 'store']);
Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit']);
Route::put('/transaksi/{id}', [TransaksiController::class, 'update']);
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy']);

Route::get('/laporan', [LaporanController::class, 'index']);