<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;

Route::get('/', [PendaftaranController::class, 'formPendaftaran']);
Route::post('/daftar', [PendaftaranController::class, 'prosesPendaftaran']);
Route::get('/hasil-pendaftaran', [PendaftaranController::class, 'hasilPendaftaran']);

Route::get('/aspirasi', [PendaftaranController::class, 'formAspirasi']);
Route::post('/aspirasi', [PendaftaranController::class, 'prosesAspirasi']);
Route::get('/hasil-aspirasi', [PendaftaranController::class, 'hasilAspirasi']);