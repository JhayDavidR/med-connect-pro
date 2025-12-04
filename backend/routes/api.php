<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;

// Rutas Públicas
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Rutas Protegidas (Requieren Token)
Route::get('master-data', [AuthController::class, 'getMasterData']);
Route::middleware('auth:sanctum')->group(function () {
    // Rura de usuario
    Route::get('user', [AuthController::class, 'user']);
    // Ruta para cerrar sesión
    Route::post('logout', [AuthController::class, 'logout']);
     Route::get('user/menu', [MenuController::class, 'getUserMenu']);
});