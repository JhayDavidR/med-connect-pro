<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $now = Carbon::now();

        // 1. ESTADOS (Statuses)
        $statuses = [
            ['name' => 'Activo'],
            ['name' => 'Inactivo'],
            ['name' => 'Bloqueado'],
        ];

        foreach ($statuses as $status) {
            // CORRECCIÓN: Usamos where()->exists() en lugar de insertOrIgnore
            if (!DB::table('statuses')->where('name', $status['name'])->exists()) {
                DB::table('statuses')->insert(array_merge($status, [
                    'created_at' => $now,
                    'updated_at' => $now
                ]));
            }
        }

        // 2. TIPOS DE DOCUMENTO
        $docTypes = [
            ['name' => 'Cédula de Ciudadanía', 'abbreviation' => 'CC'],
            ['name' => 'Cédula de Extranjería', 'abbreviation' => 'CE'],
            ['name' => 'Pasaporte', 'abbreviation' => 'PA'],
            ['name' => 'Permiso Especial', 'abbreviation' => 'PEP'],
        ];

        foreach ($docTypes as $doc) {
            if (!DB::table('document_types')->where('abbreviation', $doc['abbreviation'])->exists()) {
                DB::table('document_types')->insert(array_merge($doc, [
                    'created_at' => $now,
                    'updated_at' => $now
                ]));
            }
        }

        // 3. PERFILES (Profiles)
        $profiles = [
            [
                'name' => 'Administrador',
                'description' => 'Se encarga administrar el sistema en general (Editar, Copiar, Borrar)'
            ],
            [
                'name' => 'Supervisor Pro',
                'description' => 'Se encarga de todo lo relacionado de crear usuario... (Editar, Copiar, Borrar)'
            ],
            [
                'name' => 'Supervisor',
                'description' => 'Se encarga de todo lo relacionado de capacitacion... (Editar, Copiar, Borrar)'
            ],
            [
                'name' => 'Backoffice',
                'description' => 'Se encarga de gestionar los pendientes (Editar, Copiar, Borrar)'
            ],
            [
                'name' => 'Agente',
                'description' => 'Permite realizar evaluaciones'
            ],
        ];

        foreach ($profiles as $profile) {
            if (!DB::table('profiles')->where('name', $profile['name'])->exists()) {
                DB::table('profiles')->insert(array_merge($profile, [
                    'created_at' => $now,
                    'updated_at' => $now
                ]));
            }
        }

        // 4. ÁREAS
        $areas = [
            'Induccion',
            'Citas Bluecare',
            'Fonoplus',
            'SMD',
            'Radicacion PQR',
            'Medicamentos',
            'Cobranzas',
            'Pagos',
            'Campañas',
            'Ventas AMD',
            'Perfilamiento',
            'Prefiltro',
            'Tecnologia',
            'MedCenter',
            'Calidad',
            'Operativo',
            'OMT',
            'Clinica Azul'
        ];

        foreach ($areas as $areaName) {
            if (!DB::table('areas')->where('name', $areaName)->exists()) {
                DB::table('areas')->insert([
                    'name' => $areaName,
                    'description' => 'Área operativa de ' . $areaName,
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
        }
        $this->call([
            MenuSeeder::class,// Menu Seeder
        ]);
    }
}
