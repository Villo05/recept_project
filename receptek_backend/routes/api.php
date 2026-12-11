<?php

use App\Http\Controllers\KategoriaController;
use App\Http\Controllers\ReceptController;
use Illuminate\Support\Facades\Route;

Route::get('/kategoriak', [KategoriaController::class, 'index']);

Route::get('/receptek', [ReceptController::class, 'index']);
Route::get('/receptek/kategoria/{kat_id}', [ReceptController::class, 'szuresKategoriaSzerint']);
Route::post('/receptek', [ReceptController::class, 'store']);
Route::delete('/receptek/{id}', [ReceptController::class, 'destroy']);