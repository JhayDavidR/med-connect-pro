<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController; // Asegúrate de tener este import

// Rutas Públicas
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Rutas Protegidas (Requieren Token)
Route::get('master-data', [AuthController::class, 'getMasterData']);

Route::middleware('auth:sanctum')->group(function () {
    // Ruta de usuario autenticado (Perfil propio)
    Route::get('user', [AuthController::class, 'user']);
    // Ruta para cerrar sesión
    Route::post('logout', [AuthController::class, 'logout']);
    // Ruta de menú dinámico (Para el Sidebar)
    Route::get('user/menu', [MenuController::class, 'getUserMenu']);

    // --- GESTIÓN DE USUARIOS ---
    Route::get('users', [UserController::class, 'index']); // Listar todos
    Route::put('users/{id}/status', [UserController::class, 'toggleStatus']); // Habilitar/Inhabilitar

    // --- GESTIÓN DE PERMISOS ---
    
    // Obtener todas las opciones disponibles (Para pintar el árbol en el modal)
    Route::get('menu-options', [MenuController::class, 'getAllOptions']);

    // Obtener los permisos actuales de un usuario específico
    Route::get('users/{id}/permissions', [UserController::class, 'getPermissions']);

    // Guardar/Actualizar los permisos de un usuario
    Route::put('users/{id}/permissions', [UserController::class, 'updatePermissions']);
});