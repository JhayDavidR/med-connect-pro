<?php

namespace App\Http\Controllers;

use App\Models\MenuOption;
use Illuminate\Http\Request;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function getAllOptions()
    {
        $options = MenuOption::with('children.children')
                    ->whereNull('parent_id')
                    ->orderBy('order_index', 'asc')
                    ->get();
        return response()->json($options);
    }

    public function getUserMenu(Request $request)
    {
        $user = $request->user(); 

        if ($user->id == 1) {
             $menuTree = MenuOption::with('children.children')
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->orderBy('order_index', 'asc')
                    ->get();
             return response()->json($menuTree);
        }

        $allowedIds = DB::table('user_permissions')
                        ->where('user_id', $user->id)
                        ->pluck('menu_option_id')
                        ->toArray();

        $menuTree = MenuOption::with(['children' => function ($query) use ($allowedIds) {
                        $query->whereIn('id', $allowedIds)->where('is_active', true);
                    }, 'children.children' => function ($query) use ($allowedIds) {
                        $query->whereIn('id', $allowedIds)->where('is_active', true);
                    }])
                    ->whereNull('parent_id')
                    ->where('is_active', true)
                    ->orderBy('order_index', 'asc')
                    ->get();

        $filteredMenu = $menuTree->filter(function ($parent) use ($allowedIds) {
            $hasDirectPermission = in_array($parent->id, $allowedIds);
            $hasVisibleChildren = $parent->children->isNotEmpty();
            return $hasDirectPermission || $hasVisibleChildren;
        })->values(); 

        return response()->json($filteredMenu);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'type'        => 'required|in:module,submodule,action', 
                'slug'        => 'nullable|string',
                'route'       => 'nullable|string',
                'icon'        => 'nullable|string',
                'parent_id'   => 'nullable|integer',
                'order_index' => 'nullable|integer', 
                'is_active'   => 'boolean'
            ]);

            $menu = new MenuOption();
            $menu->title = $validated['title'];
            $menu->type  = $validated['type'];
            $menu->route     = $validated['route'] ?? null;
            $menu->icon      = $validated['icon'] ?? null;
            $menu->parent_id = $validated['parent_id'] ?? null;
            $menu->is_active = $validated['is_active'] ?? true;

            $baseSlug = !empty($validated['slug']) ? $validated['slug'] : Str::slug($validated['title']);
            if (empty($baseSlug)) { $baseSlug = 'menu-' . uniqid(); }

            $slug = $baseSlug;
            $counter = 1;
            while (MenuOption::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $menu->slug = $slug;

            if (isset($validated['order_index'])) {
                $menu->order_index = $validated['order_index'];
            } else {
                $parentId = $menu->parent_id;
                $maxOrder = MenuOption::where('parent_id', $parentId)->max('order_index');
                $menu->order_index = ($maxOrder !== null) ? $maxOrder + 1 : 0;
            }

            $menu->save();
            return response()->json($menu, 201);

        } catch (\Exception $e) {
            Log::error('Error creando menú: ' . $e->getMessage());
            return response()->json(['message' => 'Error al guardar.', 'error' => $e->getMessage()], 500);
        }
    }

    // NUEVO: Método UPDATE para editar opciones existentes
    public function update(Request $request, $id)
    {
        try {
            $menu = MenuOption::findOrFail($id);
            
            $validated = $request->validate([
                'title'       => 'required|string|max:255',
                'type'        => 'required|in:module,submodule,action', 
                'route'       => 'nullable|string',
                'icon'        => 'nullable|string',
                'is_active'   => 'boolean'
            ]);

            $menu->update($validated);
            return response()->json($menu);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al actualizar', 'error' => $e->getMessage()], 500);
        }
    }

    // NUEVO: Método DESTROY para eliminar opciones
    public function destroy($id)
    {
        try {
            $menu = MenuOption::findOrFail($id);
            // Opcional: Validar si tiene hijos antes de borrar
            $menu->delete();
            return response()->json(['message' => 'Eliminado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al eliminar', 'error' => $e->getMessage()], 500);
        }
    }
}