<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PendudukController;

// READ
Route::get('/penduduk', [PendudukController::class, 'index']);
Route::get('/penduduk/{id}', [PendudukController::class, 'show']);

// CREATE, UPDATE, DELETE
Route::post('/penduduk', [PendudukController::class, 'store']);
Route::put('/penduduk/{id}', [PendudukController::class, 'update']);
Route::delete('/penduduk/{id}', [PendudukController::class, 'destroy']);
