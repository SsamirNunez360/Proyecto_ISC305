<?php

namespace Database\Factories;

use App\Models\Docente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Docente>
 */
class DocenteFactory extends Factory
{
    protected $model = Docente::class;

    public function definition(): array
    {
        return [
            'nombre' => 'Ing. ' . fake()->name(),
            'correo' => fake()->unique()->safeEmail(),
            'titulo' => fake()->randomElement([
                'Máster en Ciencias de la Computación',
                'Ingeniero en Sistemas Computacionales',
                'Máster en Tecnologías de la Información',
                'Especialista en Redes y Telecomunicaciones',
                'Máster en Gestión de Proyectos de Software',
            ]),
            'cubiculo' => 'Cubículo ' . fake()->numberBetween(1, 15) . ', Edificio 2',
            'horario_atencion' => 'Lunes a Jueves ' . fake()->time('H:i') . ' - ' . fake()->time('H:i'),
            'foto_url' => null,
        ];
    }
}
