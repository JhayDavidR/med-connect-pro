<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Listar todos los usuarios
    public function index()
    {
        $users = User::with(['area', 'profile'])->get();
        return response()->json($users);
    }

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

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'username' => 'required|string|unique:users,username|max:100',
            'document_type_id' => 'required|exists:document_types,id',
            'document_number' => 'required|string|max:20|unique:users,document_number',
            'area_id' => 'required|exists:areas,id',
            'profile_id' => 'required|exists:profiles,id',
            'address' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:20',
            'login_user' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $activeStatusId = 1; 
            $currentTimestamp = Carbon::now();

            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'username' => $request->username,
                'document_type_id' => $request->document_type_id,
                'document_number' => $request->document_number,
                'area_id' => $request->area_id,
                'profile_id' => $request->profile_id,
                'status_id' => $activeStatusId,
                'address' => $request->address,
                'phone' => $request->phone,
                'login_user' => $request->login_user,
                'created_at' => $currentTimestamp,
                'updated_at' => $currentTimestamp,
            ]);

            // Cargar relaciones antes de devolver para que el frontend tenga los nombres (opcional aqui si rediriges)
            $user->load(['area', 'profile']); 

            return response()->json(['message' => 'Usuario registrado exitosamente', 'user' => $user], 201);

        } catch (\Exception $e) {
            Log::error("Error creando usuario: " . $e->getMessage());
            return response()->json(['message' => 'Error interno', 'error' => $e->getMessage()], 500);
        }
    }

    // Actualizar usuario (CORREGIDO "N/A")
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        Log::info("Update User ID {$id}", $request->all());

        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'address'    => 'nullable|string|max:150',
            'phone'      => 'nullable|string|max:20',
            'login_user' => 'nullable|numeric',
            'area_id'    => 'nullable',
            'profile_id' => 'nullable',
            'status_id'  => 'nullable|numeric',
        ]);

        $user->fill($data);

        if ($user->isDirty()) {
            $user->save();
            Log::info("Usuario actualizado.", $user->getDirty());
        }

        // --- LA SOLUCIÓN MÁGICA ESTÁ AQUÍ ---
        // Recargamos el usuario desde la BD incluyendo las relaciones 'area' y 'profile'
        // Así el JSON incluirá { area: {name: 'Tecnología'...} } en vez de solo area_id
        $user->load(['area', 'profile']); 

        return response()->json([
            'message' => 'Usuario actualizado correctamente',
            'user' => $user, // Ahora este $user lleva los nombres de área y perfil
            'debug_info' => ['was_saved' => true]
        ]);
    }

    public function toggleStatus(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            $request->validate(['is_active' => 'required|boolean']);
            
            // Usamos NULL para inactivo si tienes FK, o 2 si tienes un status 'Inactivo' creado en BD
            // Como mencionaste que el ID 2 es inactivo, usaremos 2.
            $inactiveId = 2; 
            
            $user->status_id = $request->input('is_active') ? 1 : $inactiveId;
            $user->save();

            return response()->json(['message' => 'Estado actualizado', 'user' => $user]);
        } catch (\Exception $e) {
            Log::error("Error ToggleStatus: " . $e->getMessage());
            return response()->json(['message' => 'Error al cambiar estado', 'error' => $e->getMessage()], 500);
        }
    }

    public function getPermissions($id)
    {
        $user = User::find($id);
        if (!$user) return response()->json(['message' => 'Usuario no encontrado'], 404);

        $permissions = DB::table('user_permissions')
            ->where('user_id', $id)->where('can_read', 1)->pluck('menu_option_id');

        return response()->json($permissions);
    }

    public function updatePermissions(Request $request, $id)
    {
        $request->validate(['permissions' => 'present|array']);
        $newPermissions = $request->input('permissions');

        DB::transaction(function () use ($id, $newPermissions) {
            DB::table('user_permissions')->where('user_id', $id)->delete();
            $dataToInsert = [];
            foreach ($newPermissions as $menuId) {
                $dataToInsert[] = [
                    'user_id' => $id, 'menu_option_id' => $menuId,
                    'can_read' => 1, 'can_create' => 0, 'can_update' => 0, 'can_delete' => 0,
                    'created_at' => now(), 'updated_at' => now()
                ];
            }
            if (!empty($dataToInsert)) DB::table('user_permissions')->insert($dataToInsert);
        });

        return response()->json(['message' => 'Permisos actualizados correctamente']);
    }
}