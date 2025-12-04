<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; // Importar DB
use Carbon\Carbon;

class AuthController extends Controller
{
    // Obtener listas para el formulario
    public function getMasterData()
    {
        try {
            $areas = DB::table('areas')->select('id', 'name')->get();
            $profiles = DB::table('profiles')->select('id', 'name')->get();
            $docTypes = DB::table('document_types')->select('id', 'name', 'abbreviation')->get();

            return response()->json([
                'areas' => $areas,
                'profiles' => $profiles,
                'document_types' => $docTypes
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Registro de usuario
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'username' => 'required|string|unique:users,username|max:100',
            // Nuevos campos obligatorios
            'document_type_id' => 'required|exists:document_types,id',
            'document_number' => 'required|string|max:20|unique:users,document_number',
            'area_id' => 'required|exists:areas,id',
            'profile_id' => 'required|exists:profiles,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $currentTimestamp = Carbon::now();

        try {
            // Asumimos que el status_id = 1 es "Activo" por defecto
            $activeStatusId = DB::table('statuses')->where('name', 'Activo')->value('id') ?? 1;

            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'username' => $request->username,
                
                // Guardar los nuevos campos
                'document_type_id' => $request->document_type_id,
                'document_number' => $request->document_number,
                'area_id' => $request->area_id,
                'profile_id' => $request->profile_id,
                'status_id' => $activeStatusId, // Asignar estado por defecto

                'created_at' => $currentTimestamp,
                'updated_at' => $currentTimestamp,
            ]);

            return response()->json(['message' => 'Usuario registrado exitosamente', 'user' => $user], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error interno al crear el usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Login
    public function login(Request $request)
    {
        // 1. Validamos 'username' 
        $validator = Validator::make($request->all(), [
            'username' => 'required|string', 
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 2. Buscamos por la columna 'username'
        $user = User::where('username', $request->username)->first();

        // 3. Verificamos contraseña
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inicio de sesión exitoso',
            'token' => $token, 
            'user' => $user
        ], 200);
    }

    public function user(Request $request)
    {
        return response()->json($request->user());
    }
    
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada correctamente']);
    }
}