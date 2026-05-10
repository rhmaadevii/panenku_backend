<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthPembeliController;

Route::post('/register-pembeli', [AuthPembeliController::class, 'register']);

Route::post('/login-pembeli', [AuthPembeliController::class, 'login']);

use App\Http\Controllers\AuthPenjualController;

Route::post('/register-penjual', [AuthPenjualController::class, 'register']);
Route::post('/login-penjual', [AuthPenjualController::class, 'login']);

use App\Http\Controllers\ArtikelController;

Route::get('/artikel', [ArtikelController::class, 'index']);
Route::post('/artikel', [ArtikelController::class, 'store']);

Route::post('/reset-password-pembeli', [AuthPembeliController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});