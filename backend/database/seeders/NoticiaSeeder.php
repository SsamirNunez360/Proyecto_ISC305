<?php

namespace Database\Seeders;

use App\Models\Noticia;
use App\Models\User;
use Illuminate\Database\Seeder;

class NoticiaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@unah.edu.hn')->first();
        $editor = User::where('email', 'editor@unah.edu.hn')->first();

        $noticias = [
            [
                'user_id' => $editor?->id,
                'titulo' => 'Convocatoria a Elecciones de la Asociación de Estudiantes de Sistemas',
                'resumen' => 'Se convoca a todos los estudiantes de la carrera a participar en el proceso de elecciones de la nueva junta directiva de ASEIS.',
                'contenido' => 'La Asociación de Estudiantes de Ingeniería en Sistemas (ASEIS) del Campus Choluteca invita a toda la comunidad estudiantil a inscribir sus planillas y participar activamente en el proceso democrático para elegir la nueva junta directiva del próximo período.',
                'categoria' => 'Asociación',
                'imagen_url' => null,
                'destacada' => true,
                'fecha_publicacion' => '2026-11-20',
            ],
            [
                'user_id' => $admin?->id,
                'titulo' => 'Proceso de Matrícula y Adiciones para el I Período Académico',
                'resumen' => 'La Coordinación de Carrera comparte el calendario y los lineamientos para el proceso de matrícula, cancelaciones y adiciones excepcionales.',
                'contenido' => 'Estimados estudiantes, se les informa que el censo de matrícula y las solicitudes de cupos extraordinarios estarán habilitados conforme al calendario oficial de la Dirección de Ingreso, Permanencia y Promoción (DIPP). Revisen sus requisitos antes de inscribir asignaturas.',
                'categoria' => 'Coordinación',
                'imagen_url' => null,
                'destacada' => true,
                'fecha_publicacion' => '2026-11-25',
            ],
            [
                'user_id' => $editor?->id,
                'titulo' => 'Feria Tecnológica e Innovación Estudiantil ISC 2026',
                'resumen' => 'Presentación de proyectos finales de las asignaturas de Programación Web, Bases de Datos e Ingeniería del Software.',
                'contenido' => 'Los estudiantes de Ingeniería en Sistemas Computacionales presentarán sus soluciones tecnológicas orientadas al sector productivo y educativo de la zona sur en la plaza central del campus.',
                'categoria' => 'Evento',
                'imagen_url' => null,
                'destacada' => false,
                'fecha_publicacion' => '2026-11-28',
            ],
        ];

        foreach ($noticias as $noticia) {
            Noticia::firstOrCreate(
                ['titulo' => $noticia['titulo']],
                $noticia
            );
        }
    }
}
