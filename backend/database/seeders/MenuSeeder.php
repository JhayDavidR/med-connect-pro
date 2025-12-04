<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // =================================================================
        // 1. MÓDULO: USUARIOS
        // =================================================================
        // Nivel 1: Módulo Principal
        $idModuloUsuarios = DB::table('menu_options')->insertGetId([
            'parent_id' => null,
            'title' => 'Usuarios',
            'slug' => 'users',
            'route' => null, // Es un contenedor
            'icon' => 'fas fa-user-cog',
            'type' => 'module',
            'order_index' => 1,
            'created_at' => $now, 'updated_at' => $now
        ]);

            // Nivel 2: Submódulo
            $idSubListado = DB::table('menu_options')->insertGetId([
                'parent_id' => $idModuloUsuarios,
                'title' => 'Listado de Usuario',
                'slug' => 'users.list',
                'route' => '/dashboard/users', // Ruta Angular (ajustar si cambia)
                'icon' => null,
                'type' => 'submodule',
                'order_index' => 1,
                'created_at' => $now, 'updated_at' => $now
            ]);

                // Nivel 3: Acción
                $idAccionCrear = DB::table('menu_options')->insertGetId([
                    'parent_id' => $idSubListado,
                    'title' => 'Crear Usuario',
                    'slug' => 'users.create',
                    'route' => '/dashboard/users/create',
                    'icon' => 'fas fa-plus',
                    'type' => 'action',
                    'order_index' => 1,
                    'created_at' => $now, 'updated_at' => $now
                ]);

        // =================================================================
        // 2. MÓDULO: CRM
        // =================================================================
        // Nivel 1: Módulo Principal
        $idModuloCRM = DB::table('menu_options')->insertGetId([
            'parent_id' => null,
            'title' => 'CRM',
            'slug' => 'crm',
            'route' => null,
            'icon' => 'fas fa-headset',
            'type' => 'module',
            'order_index' => 2,
            'created_at' => $now, 'updated_at' => $now
        ]);

            // Nivel 2: Submódulo
            $idSubListaEspera = DB::table('menu_options')->insertGetId([
                'parent_id' => $idModuloCRM,
                'title' => 'Módulo Lista de espera',
                'slug' => 'crm.waiting_list',
                'route' => null, // Contenedor de acciones
                'icon' => null,
                'type' => 'submodule',
                'order_index' => 1,
                'created_at' => $now, 'updated_at' => $now
            ]);

                // Nivel 3: Acciones (Registrar, Gestionar, Consultar)
                $accionesCRM = [
                    ['title' => 'Registrar', 'slug' => 'crm.waiting_list.register', 'route' => '/dashboard/crm/register'],
                    ['title' => 'Gestionar', 'slug' => 'crm.waiting_list.manage', 'route' => '/dashboard/crm/manage'],
                    ['title' => 'Consultar', 'slug' => 'crm.waiting_list.consult', 'route' => '/dashboard/crm/consult'],
                ];

                foreach ($accionesCRM as $idx => $accion) {
                    DB::table('menu_options')->insertGetId([
                        'parent_id' => $idSubListaEspera,
                        'title' => $accion['title'],
                        'slug' => $accion['slug'],
                        'route' => $accion['route'],
                        'icon' => 'fas fa-circle', // Icono pequeño
                        'type' => 'action',
                        'order_index' => $idx + 1,
                        'created_at' => $now, 'updated_at' => $now
                    ]);
                }

        // =================================================================
        // 3. ASIGNAR PERMISOS AL USUARIO ID 1
        // =================================================================
        
        // Obtenemos TODOS los IDs que acabamos de crear
        $menuIds = DB::table('menu_options')->pluck('id');
        $userId = 1; // Tu usuario

        foreach ($menuIds as $menuId) {
            // Verificamos si ya tiene el permiso (idempotencia)
            $exists = DB::table('user_permissions')
                ->where('user_id', $userId)
                ->where('menu_option_id', $menuId)
                ->exists();

            if (!$exists) {
                DB::table('user_permissions')->insert([
                    'user_id' => $userId,
                    'menu_option_id' => $menuId,
                    'can_create' => 1,
                    'can_read' => 1,
                    'can_update' => 1,
                    'can_delete' => 1,
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }

        $this->command->info('¡Menú y Permisos creados correctamente!');
    }
}