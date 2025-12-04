<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function getUserMenu(Request $request)
    {
        $user = $request->user(); // Usuario autenticado

        // 1. Obtener todas las opciones permitidas para este usuario
        $permissions = DB::table('user_permissions')
            ->where('user_id', $user->id)
            ->where('can_read', 1)
            ->pluck('menu_option_id');

        // 2. Consultar las opciones de menú (solo las permitidas y activas)
        $menuOptions = DB::table('menu_options')
            ->whereIn('id', $permissions)
            ->where('is_active', 1)
            ->orderBy('order_index', 'asc')
            ->get();

        // 3. Construir el árbol recursivo
        $menuTree = $this->buildTree($menuOptions);

        return response()->json($menuTree);
    }

    private function buildTree($elements, $parentId = null)
    {
        $branch = [];

        foreach ($elements as $element) {
            if ($element->parent_id == $parentId) {
                $children = $this->buildTree($elements, $element->id);
                
                $node = (array) $element; // Convertir a array para manipular
                
                if ($children) {
                    $node['children'] = $children;
                } else {
                    $node['children'] = [];
                }

                $branch[] = $node;
            }
        }

        return $branch;
    }
    public function getAllOptions()
    {
        // Traemos todas las opciones activas ordenadas
        $allOptions = DB::table('menu_options')
            ->where('is_active', 1)
            ->orderBy('order_index', 'asc')
            ->get();

        // Reutilizamos tu función buildTree existente para armar la jerarquía
        return response()->json($this->buildTree($allOptions));
    }
    public function getPermissions($id)
    {
        $permissions = DB::table('user_permissions')
            ->where('user_id', $id)
            ->where('can_read', 1) // Asumiendo que permiso básico es lectura
            ->pluck('menu_option_id'); // Devuelve array [1, 2, 5...]

        return response()->json($permissions);
    }

    // Actualizar permisos
    public function updatePermissions(Request $request, $id)
    {
        $request->validate([
            'permissions' => 'present|array' // Puede ser un array vacío si le quitas todo
        ]);

        $newPermissions = $request->input('permissions');

        // Transacción para asegurar integridad
        DB::transaction(function () use ($id, $newPermissions) {
            
            // 1. Eliminar permisos anteriores
            DB::table('user_permissions')->where('user_id', $id)->delete();

            // 2. Insertar nuevos
            $dataToInsert = [];
            foreach ($newPermissions as $menuId) {
                $dataToInsert[] = [
                    'user_id' => $id,
                    'menu_option_id' => $menuId,
                    'can_read' => 1,      // Por defecto damos lectura
                    'can_create' => 0,    // Puedes expandir esto luego si el frontend manda más detalle
                    'can_update' => 0,
                    'can_delete' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            if (!empty($dataToInsert)) {
                DB::table('user_permissions')->insert($dataToInsert);
            }
        });

        return response()->json(['message' => 'Permisos actualizados correctamente']);
    }
}