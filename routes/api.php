<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NasabahController;
use App\Http\Controllers\Api\JenisSampahController;

Route::apiResource('nasabah', NasabahController::class);
Route::apiResource('jenis-sampah', JenisSampahController::class);