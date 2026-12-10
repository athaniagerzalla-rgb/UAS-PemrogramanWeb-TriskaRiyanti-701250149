<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\KhsController;

Route::get('/mahasiswa', [KhsController::class, 'mahasiswa']);
Route::get('/dosen', [KhsController::class, 'dosen']);
Route::get('/matakuliah', [KhsController::class, 'matakuliah']);