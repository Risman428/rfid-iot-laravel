<?php

use App\Http\Controllers\RfidController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RfidController::class, 'index']);
Route::get('/rfid', [RfidController::class, 'index'])->name('rfid.index');

// ❌ HAPUS SEMUA POST RFID DARI WEB
