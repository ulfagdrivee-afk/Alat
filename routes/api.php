<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function() {
Route::post('auth/logout', [AuthController::class, 'logout']);
});


Route::middleware('auth:sanctum')->group(function() {
Route::post('kategori', [KategoriController::class, 'store']);
Route::get('kategori', [KategoriController::class, 'index']);
Route::put('kategori/{id}', [KategoriController::class, 'update']);
Route::delete('kategori/{id}', [KategoriController::class, 'destroy']);
});



Route::middleware('auth:sanctum')->group(function() {
Route::post('alat', [AlatController::class, 'store']);
Route::get('alat', [AlatController::class, 'index']);
Route::put('alat/{id}', [AlatController::class, 'update']);
Route::delete('alat/{id}', [AlatController::class, 'destroy']);
});



Route::middleware('auth:sanctum')->group(function() {
Route::post('peminjaman', [PeminjamanController::class, 'store']);
Route::get('peminjaman', [PeminjamanController::class, 'index']);
Route::put('peminjaman/{id}', [PeminjamanController::class, 'update']);
Route::delete('peminjaman/{id}', [PeminjamanController::class, 'destroy']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
