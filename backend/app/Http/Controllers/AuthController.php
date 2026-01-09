<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Iniciar Sesión
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string', 
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('username', $request->username)->first();

        // Verificar contraseña
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        // Verificar si está activo (status_id = 1)
        // Convertimos a (int) para evitar error de tipos ("1" !== 1)
        if ((int)$user->status_id !== 1) {
            return response()->json(['message' => 'Usuario inactivo. Contacte al administrador.'], 403);
        }
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inicio de sesión exitoso',
            'token' => $token, 
            'user' => $user
        ], 200);
    }

    // Obtener usuario autenticado (Perfil propio)
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
    
    // Cerrar Sesión
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada correctamente']);
    }
}