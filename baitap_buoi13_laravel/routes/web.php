<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SinhVienController;
use App\Http\Controllers\HocController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hoc', [HocController::class, 'index']);

Route::get('/sinhvien', [SinhVienController::class, 'info']);

use App\Http\Controllers\KhachSanController;

Route::get('/khachsan', [KhachSanController::class, 'info']);

