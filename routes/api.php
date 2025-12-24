<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RfidController;

Route::post('/rfid/update', [RfidController::class, 'updateTag']);
Route::post('/rfid/check', [RfidController::class, 'checkUser']);

