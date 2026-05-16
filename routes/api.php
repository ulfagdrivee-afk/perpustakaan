<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\AuthController;

Route::post('/auth/register', [AuthController::class,  'register']);
Route::post('/auth/login', [AuthController::class,  'login']);
Route::middleware('auth:sanctum')->group(function() {
Route::post('/auth/logout', [AuthController::class,  'logout']);

});

Route::post('/anggota', [AnggotaController::class,  'store']);
Route::get('/anggota', [AnggotaController::class,  'index']);
Route::delete('/anggota/{id}', [AnggotaController::class,  'destroy']);
Route::put('/anggota/{id}', [AnggotaController::class,  'update']);

Route::post('/buku', [BukuController::class,  'store']);
Route::get('/buku', [BukuController::class,  'index']);
Route::delete('/buku/{id}', [BukuController::class,  'destroy']);
Route::put('/buku/{id}', [BukuController::class,  'update']);


Route::post('/petugas', [PetugasController::class,  'store']);
Route::get('/petugas', [PetugasController::class,  'index']);
Route::delete('/petugas/{id}', [PetugasController::class,  'destroy']);
Route::put('/petugas/{id}', [PetugasController::class,  'update']);

Route::post('/peminjaman', [PeminjamanController::class,  'store']);
Route::get('/peminjaman', [PeminjamanController::class,  'index']);
Route::delete('/peminjaman/{id}', [PeminjamanController::class,  'destroy']);
Route::put('/peminjaman/{id}', [PeminjamanController::class,  'update']);


Route::post('/detail', [DetailController::class,  'store']);
Route::get('/detail', [DetailController::class,  'index']);
Route::delete('/detail/{id}', [DetailController::class,  'destroy']);
Route::put('/detail/{id}', [DetailController::class,  'update']);



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
