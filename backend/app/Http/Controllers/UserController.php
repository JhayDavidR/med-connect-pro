<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // Listar todos los usuarios
    public function index()
    {
        // Usamos 'with' para traer los datos del Área y Perfil (Eager Loading)
        // para evitar que en Angular salga "undefined" en user.area.name
        $users = User::with(['area', 'profile'])->get();
        return response()->json($users);
    }

    // Cambiar estado (Activar / Inactivar)
    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Validamos que venga el campo
        $request->validate([
            'is_active' => 'required|boolean'
        ]);

        $user->is_active = $request->input('is_active');
        $user->save();

        return response()->json([
            'message' => 'Estado del usuario actualizado correctamente',
            'user' => $user
        ]);
    }
}