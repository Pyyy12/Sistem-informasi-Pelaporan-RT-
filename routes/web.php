<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;

Route::get('/', [LaporanController::class, 'index']);

Route::get('/laporan/create', [LaporanController::class, 'create']);

Route::post('/laporan/store', [LaporanController::class, 'store']);

Route::get('/login', [AuthController::class, 'login']);

Route::post('/authenticate', [AuthController::class, 'authenticate']);

Route::middleware('admin')->group(function () {

    Route::get('/dashboard', [LaporanController::class, 'dashboard']);

    Route::get('/laporan/{id}/edit',
        [LaporanController::class, 'edit']);

    Route::put('/laporan/{id}',
        [LaporanController::class, 'update']);

    Route::delete('/laporan/{id}',
        [LaporanController::class, 'destroy']);

    Route::post('/logout',
        [AuthController::class, 'logout']);
});