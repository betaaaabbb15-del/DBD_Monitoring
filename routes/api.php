<?php

use App\Http\Controllers\PetaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/peta-dbd', [PetaController::class, 'index']);
