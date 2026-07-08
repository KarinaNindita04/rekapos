<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClosingKasController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| AUTH MIDDLEWARE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/', [DashboardController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI (ARSIP BULAN)
    |--------------------------------------------------------------------------
    */
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::get('/transaksi/{bulan}', [TransaksiController::class, 'show']);
    Route::get('/transaksi/{bulan}/pdf', [TransaksiController::class, 'pdf']);

    /*
    |--------------------------------------------------------------------------
    | PENERIMAAN (FULL CRUD)
    |--------------------------------------------------------------------------
    */
    Route::get('/penerimaan', [PenerimaanController::class, 'index']);
    Route::post('/penerimaan', [PenerimaanController::class, 'store']);

    Route::get('/penerimaan/{id}/edit', [PenerimaanController::class, 'edit']);
    Route::post('/penerimaan/{id}/update', [PenerimaanController::class, 'update']);
    Route::get('/penerimaan/{id}/delete', [PenerimaanController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | PENGELUARAN (FULL CRUD)
    |--------------------------------------------------------------------------
    */
    Route::get('/pengeluaran', [PengeluaranController::class, 'index']);
    Route::post('/pengeluaran', [PengeluaranController::class, 'store']);

    Route::get('/pengeluaran/{id}/edit', [PengeluaranController::class, 'edit']);
    Route::post('/pengeluaran/{id}/update', [PengeluaranController::class, 'update']);
    Route::get('/pengeluaran/{id}/delete', [PengeluaranController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */
    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf']);

    /*
    |--------------------------------------------------------------------------
    | CLOSING KAS
    |--------------------------------------------------------------------------
    */
    Route::get('/closing-kas', [ClosingKasController::class, 'index']);
    Route::post('/closing-kas', [ClosingKasController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'index']);
    Route::post('/profile', [ProfileController::class, 'update']);
});