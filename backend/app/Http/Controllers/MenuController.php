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
    
}