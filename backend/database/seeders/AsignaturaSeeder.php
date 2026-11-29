<?php

namespace Database\Seeders;

use App\Models\Asignatura;
use Illuminate\Database\Seeder;

class AsignaturaSeeder extends Seeder
{
    public function run(): void
    {
        $asignaturas = [
            ['codigo' => 'MM-110', 'nombre' => 'Matemática I', 'uv' => 5, 'periodo' => 'Período I', 'requisitos' => 'Ninguno', 'descripcion' => 'Fundamentos de álgebra, funciones y trigonometría.'],
            ['codigo' => 'IN-101', 'nombre' => 'Inglés I', 'uv' => 4, 'periodo' => 'Período I', 'requisitos' => 'Ninguno', 'descripcion' => 'Comprensión y expresión básica en idioma inglés.'],
            ['codigo' => 'SC-101', 'nombre' => 'Sociología', 'uv' => 4, 'periodo' => 'Período I', 'requisitos' => 'Ninguno', 'descripcion' => 'Análisis de la estructura social y realidad nacional.'],
            ['codigo' => 'IS-110', 'nombre' => 'Introducción a la Ingeniería en Sistemas', 'uv' => 3, 'periodo' => 'Período I', 'requisitos' => 'Ninguno', 'descripcion' => 'Panorama de la carrera, lógica algorítmica y pensamiento computacional.'],

            ['codigo' => 'MM-111', 'nombre' => 'Geometría y Trigonometría', 'uv' => 5, 'periodo' => 'Período II', 'requisitos' => 'MM-110', 'descripcion' => 'Geometría euclidiana, analítica y trigonometría aplicada.'],
            ['codigo' => 'IN-102', 'nombre' => 'Inglés II', 'uv' => 4, 'periodo' => 'Período II', 'requisitos' => 'IN-101', 'descripcion' => 'Desarrollo intermedio de lectura técnica y comunicación en inglés.'],
            ['codigo' => 'FS-100', 'nombre' => 'Física General I', 'uv' => 5, 'periodo' => 'Período II', 'requisitos' => 'MM-110', 'descripcion' => 'Mecánica clásica, cinemática, dinámica y leyes de conservación.'],
            ['codigo' => 'IS-210', 'nombre' => 'Programación I', 'uv' => 4, 'periodo' => 'Período II', 'requisitos' => 'IS-110', 'descripcion' => 'Programación estructurada, tipos de datos y control de flujo.'],

            ['codigo' => 'MM-201', 'nombre' => 'Cálculo I', 'uv' => 5, 'periodo' => 'Período III', 'requisitos' => 'MM-111', 'descripcion' => 'Límites, derivadas y aplicaciones del cálculo diferencial.'],
            ['codigo' => 'FS-200', 'nombre' => 'Física General II', 'uv' => 5, 'periodo' => 'Período III', 'requisitos' => 'FS-100, MM-111', 'descripcion' => 'Electricidad, magnetismo y ondas aplicadas a la ingeniería.'],
            ['codigo' => 'IS-310', 'nombre' => 'Programación II', 'uv' => 4, 'periodo' => 'Período III', 'requisitos' => 'IS-210', 'descripcion' => 'Programación orientada a objetos, herencia y polimorfismo.'],
            ['codigo' => 'IS-311', 'nombre' => 'Circuitos Eléctricos', 'uv' => 4, 'periodo' => 'Período III', 'requisitos' => 'FS-100', 'descripcion' => 'Análisis de circuitos en corriente continua y alterna.'],

            ['codigo' => 'MM-202', 'nombre' => 'Cálculo II', 'uv' => 5, 'periodo' => 'Período IV', 'requisitos' => 'MM-201', 'descripcion' => 'Cálculo integral, series y aplicaciones en ingeniería.'],
            ['codigo' => 'IS-410', 'nombre' => 'Estructuras de Datos', 'uv' => 4, 'periodo' => 'Período IV', 'requisitos' => 'IS-310', 'descripcion' => 'Listas, pilas, colas, árboles, grafos y análisis de complejidad.'],
            ['codigo' => 'IS-411', 'nombre' => 'Electrónica', 'uv' => 4, 'periodo' => 'Período IV', 'requisitos' => 'IS-311', 'descripcion' => 'Semiconductores, diodos, transistores y electrónica digital básica.'],
            ['codigo' => 'IS-412', 'nombre' => 'Sistemas Operativos I', 'uv' => 4, 'periodo' => 'Período IV', 'requisitos' => 'IS-310', 'descripcion' => 'Gestión de procesos, memoria, hilos y sistemas de archivos.'],

            ['codigo' => 'IS-510', 'nombre' => 'Bases de Datos I', 'uv' => 4, 'periodo' => 'Período V', 'requisitos' => 'IS-410', 'descripcion' => 'Modelado entidad-relación, normalización y lenguaje SQL.'],
            ['codigo' => 'IS-511', 'nombre' => 'Redes de Datos I', 'uv' => 4, 'periodo' => 'Período V', 'requisitos' => 'IS-412', 'descripcion' => 'Modelo OSI, TCP/IP, direccionamiento IP y enrutamiento básico.'],
            ['codigo' => 'IS-512', 'nombre' => 'Análisis y Diseño de Sistemas', 'uv' => 4, 'periodo' => 'Período V', 'requisitos' => 'IS-410', 'descripcion' => 'Levantamiento de requerimientos, UML y arquitectura de software.'],

            ['codigo' => 'IS-610', 'nombre' => 'Bases de Datos II', 'uv' => 4, 'periodo' => 'Período VI', 'requisitos' => 'IS-510', 'descripcion' => 'Optimización de consultas, transacciones, procedimientos y seguridad.'],
            ['codigo' => 'IS-611', 'nombre' => 'Redes de Datos II', 'uv' => 4, 'periodo' => 'Período VI', 'requisitos' => 'IS-511', 'descripcion' => 'Conmutación avanzada, VLANs y servicios de red empresariales.'],
            ['codigo' => 'IS-612', 'nombre' => 'Ingeniería del Software', 'uv' => 4, 'periodo' => 'Período VI', 'requisitos' => 'IS-512', 'descripcion' => 'Metodologías ágiles, pruebas de software y aseguramiento de calidad.'],
            ['codigo' => 'ISC-305', 'nombre' => 'Programación Web', 'uv' => 4, 'periodo' => 'Período VI', 'requisitos' => 'IS-510, IS-310', 'descripcion' => 'Desarrollo de aplicaciones web modernas con APIs RESTful y SPAs.'],
        ];

        foreach ($asignaturas as $asignatura) {
            Asignatura::firstOrCreate(
                ['codigo' => $asignatura['codigo']],
                $asignatura
            );
        }
    }
}
