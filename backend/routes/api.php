<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS PÚBLICAS ---
Route::post('login', [AuthController::class, 'login']);
// Si permites registro público (auturegistro), deja esto. Si solo el Admin crea usuarios, coméntalo.
// Route::post('register', [AuthController::class, 'register']); 


// --- RUTAS PROTEGIDAS (Token Requerido) ---
Route::middleware('auth:sanctum')->group(function () {

    // AUTENTICACIÓN Y PERFIL
    Route::get('user', [AuthController::class, 'user']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user/menu', [MenuController::class, 'getUserMenu']);
    Route::put('menu-options/{id}', [MenuController::class, 'update']);
    Route::delete('menu-options/{id}', [MenuController::class, 'destroy']);
    // GESTIÓN DE USUARIOS (UserController)

    // Datos Maestros (Listas desplegables): api/users/master-data
    Route::get('users/master-data', [UserController::class, 'getMasterData']);

    // CRUD Usuarios
    Route::get('users', [UserController::class, 'index']);          // Listar  (Admin)
    Route::post('users', [UserController::class, 'store']);         // Crear (Admin)
    Route::put('users/{id}', [UserController::class, 'update']);    // Actualizar  (Admin)
    Route::put('users/{id}/status', [UserController::class, 'toggleStatus']); // Estado

    // GESTIÓN DE PERMISOS

    // Catálogo completo de opciones: api/menu/options
    Route::get('menu-options', [MenuController::class, 'getAllOptions']);
    Route::post('menu-options', [MenuController::class, 'store']);

    // Permisos de usuario específico
    Route::get('users/{id}/permissions', [UserController::class, 'getPermissions']);
    Route::put('users/{id}/permissions', [UserController::class, 'updatePermissions']);
});
