<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nombre' => 'admin',
                'descripcion' => 'Administrador con acceso completo, gestión de usuarios, papelera y restauración.',
            ],
            [
                'nombre' => 'editor',
                'descripcion' => 'Editor de contenido autorizado para publicar y actualizar registros sin acceso a restauración ni gestión de usuarios.',
            ],
        ];

        foreach ($roles as $rol) {
            Rol::firstOrCreate(
                ['nombre' => $rol['nombre']],
                ['descripcion' => $rol['descripcion']]
            );
        }
    }
}
