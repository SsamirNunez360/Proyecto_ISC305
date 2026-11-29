<?php

namespace Database\Seeders;

use App\Models\Docente;
use Illuminate\Database\Seeder;

class DocenteSeeder extends Seeder
{
    public function run(): void
    {
        $docentes = [
            [
                'nombre' => 'Ing. Franklin Gómez',
                'correo' => 'franklin.gomez@unah.edu.hn',
                'titulo' => 'Máster en Tecnologías de la Información · Coordinador de Carrera',
                'cubiculo' => 'Coordinación ISC, Edificio Académico',
                'horario_atencion' => 'Lunes a Jueves 08:00 - 12:00',
                'foto_url' => null,
            ],
            [
                'nombre' => 'Ing. Carlos Mendoza',
                'correo' => 'carlos.mendoza@unah.edu.hn',
                'titulo' => 'Máster en Redes y Telecomunicaciones',
                'cubiculo' => 'Cubículo 2, Edificio 2',
                'horario_atencion' => 'Lunes a Viernes 13:00 - 16:00',
                'foto_url' => null,
            ],
            [
                'nombre' => 'Ing. Laura Rodríguez',
                'correo' => 'laura.rodriguez@unah.edu.hn',
                'titulo' => 'Máster en Ingeniería de Software y Bases de Datos',
                'cubiculo' => 'Cubículo 3, Edificio 2',
                'horario_atencion' => 'Martes y Jueves 10:00 - 14:00',
                'foto_url' => null,
            ],
            [
                'nombre' => 'Ing. David Martínez',
                'correo' => 'david.martinez@unah.edu.hn',
                'titulo' => 'Especialista en Desarrollo Web y Aplicaciones Móviles',
                'cubiculo' => 'Cubículo 4, Edificio 2',
                'horario_atencion' => 'Lunes a Miércoles 14:00 - 17:00',
                'foto_url' => null,
            ],
            [
                'nombre' => 'Ing. Sofía Hernández',
                'correo' => 'sofia.hernandez@unah.edu.hn',
                'titulo' => 'Máster en Ciencia de Datos e Inteligencia Artificial',
                'cubiculo' => 'Cubículo 5, Edificio 2',
                'horario_atencion' => 'Miércoles a Viernes 09:00 - 13:00',
                'foto_url' => null,
            ],
        ];

        foreach ($docentes as $docente) {
            Docente::firstOrCreate(
                ['correo' => $docente['correo']],
                $docente
            );
        }
    }
}
