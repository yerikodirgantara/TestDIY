<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\JabatanController;
use App\Http\Controllers\Api\PegawaiController;
use App\Http\Controllers\Api\PresensiController;
use App\Http\Controllers\Api\LaporanController;

Route::apiResource('jabatan', JabatanController::class);
Route::apiResource('pegawai', PegawaiController::class);
Route::apiResource('presensi', PresensiController::class);


Route::get('/sorting-gelar', [LaporanController::class, 'sortingGelar']);
Route::get('/potongan', [LaporanController::class, 'potongan']);
Route::get('/lembur', [LaporanController::class, 'lembur']);
Route::get('/gaji-bersih', [LaporanController::class, 'gajiBersih']);