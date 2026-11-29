<?php

namespace Database\Seeders;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@unah.edu.hn')->first();
        $editor = User::where('email', 'editor@unah.edu.hn')->first();

        $eventos = [
            [
                'user_id' => $editor?->id,
                'titulo' => 'Taller de Angular Avanzado y SSR',
                'descripcion' => 'Aprende el uso de Signals, Server-Side Rendering e hidratación progresiva para aplicaciones empresariales.',
                'fecha' => '2026-12-05',
                'hora' => '10:00:00',
                'lugar' => 'Laboratorio de Cómputo 2, Campus Choluteca',
                'categoria' => 'Taller',
                'imagen_url' => null,
            ],
            [
                'user_id' => $admin?->id,
                'titulo' => 'Conferencia de Seguridad en APIs REST con Laravel Sanctum',
                'descripcion' => 'Charla técnica sobre autenticación por tokens Bearer, control de acceso basado en roles y auditoría de operaciones.',
                'fecha' => '2026-12-10',
                'hora' => '15:00:00',
                'lugar' => 'Auditorio Central UNAH Campus Choluteca',
                'categoria' => 'Conferencia',
                'imagen_url' => null,
            ],
            [
                'user_id' => $editor?->id,
                'titulo' => 'Hackathon de Soluciones para la Zona Sur',
                'descripcion' => 'Competencia estudiantil de desarrollo de software enfocada en resolver retos reales de la región sur.',
                'fecha' => '2026-12-18',
                'hora' => '08:00:00',
                'lugar' => 'Campus Choluteca',
                'categoria' => 'Competencia',
                'imagen_url' => null,
            ],
        ];

        foreach ($eventos as $evento) {
            Evento::firstOrCreate(
                ['titulo' => $evento['titulo']],
                $evento
            );
        }
    }
}
