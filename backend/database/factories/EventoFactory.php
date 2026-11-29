<?php

namespace Database\Factories;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evento>
 */
class EventoFactory extends Factory
{
    protected $model = Evento::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'titulo' => fake()->sentence(5),
            'descripcion' => fake()->paragraph(3),
            'fecha' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),
            'hora' => fake()->time('H:i:00'),
            'lugar' => fake()->randomElement([
                'Auditorio Central UNAH-CURLP',
                'Laboratorio de Cómputo 1',
                'Laboratorio de Cómputo 2',
                'Sala de Conferencias',
                'Plaza Central del Campus',
            ]),
            'categoria' => fake()->randomElement(['Taller', 'Conferencia', 'Feria', 'Académico', 'Competencia']),
            'imagen_url' => null,
        ];
    }
}
