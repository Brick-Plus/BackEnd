<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// US3.1 : connexion / inscription (routes publiques, limitées à 10 essais/min)
Route::middleware('throttle:10,1')->prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/google', [AuthController::class, 'google']);
});

Route::get('/products', [ProductController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    // Espace administrateur : mettre ici toutes les routes admin.
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/ping', fn () => ['message' => 'ok']);
    });
});
