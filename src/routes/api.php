<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\StatusController;
use App\Http\Controllers\Api\V1\ProdutoController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PerfilController;



Route::prefix('v1')->group(function (){

    //APIs públicas existentes
    Route::get('/status', [StatusController::class, 'index']);
    Route::get('/produto', [ProdutoController::class, 'index']);

    // Login pùblico com limite de tentativas
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    // Requer token Sanctum válido
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::get('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/perfil', [PerfilController::class, 'show']);
        Route::put('/perfil', [PerfilController::class, 'update']);
    });

});