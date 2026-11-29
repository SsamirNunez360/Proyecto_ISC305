<?php

namespace Database\Seeders;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Database\Seeder;

class BitacoraSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@unah.edu.hn')->first();

        Bitacora::firstOrCreate(
            [
                'accion' => 'SISTEMA_INICIALIZADO',
                'modulo' => 'sistema',
            ],
            [
                'user_id' => $admin?->id,
                'usuario' => $admin?->name ?? 'Sistema',
                'registro_id' => null,
                'detalles' => [
                    'descripcion' => 'Carga inicial de seeders y datos de prueba del sistema ISC-305.',
                ],
                'ip' => '127.0.0.1',
                'user_agent' => 'Artisan Console Seeder',
            ]
        );
    }
}
