<?php

use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemesananController;
use Illuminate\Support\Facades\Route;

Route::get('/jadwal/get', [JadwalController::class, 'index']);
Route::get('/jadwal/get/{id}', [JadwalController::class, 'show']);
Route::post('/jadwal/create', [JadwalController::class, 'store']);
Route::patch('/jadwal/update/{id}', [JadwalController::class, 'update']);
Route::delete('/jadwal/delete/{id}', [JadwalController::class, 'destroy']);

Route::get('/pelanggan/get', [PelangganController::class, 'index']);
Route::get('/pelanggan/get/{id}', [PelangganController::class, 'show']);
Route::post('/pelanggan/create', [PelangganController::class, 'store']);
Route::patch('/pelanggan/update/{id}', [PelangganController::class, 'update']);
Route::delete('/pelanggan/delete/{id}', [PelangganController::class, 'destroy']);

Route::get('/pemesanan/get', [PemesananController::class, 'index']);
Route::get('/pemesanan/get/{id}', [PemesananController::class, 'show']);
Route::post('/pemesanan/create', [PemesananController::class, 'store']);
Route::patch('/pemesanan/update/{id}', [PemesananController::class, 'update']);
Route::delete('/pemesanan/delete/{id}', [PemesananController::class, 'destroy']);
