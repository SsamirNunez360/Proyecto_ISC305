<?php

namespace Database\Factories;

use App\Models\Asignatura;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asignatura>
 */
class AsignaturaFactory extends Factory
{
    protected $model = Asignatura::class;

    public function definition(): array
    {
        return [
            'codigo' => strtoupper(fake()->unique()->bothify('IS-###')),
            'nombre' => fake()->words(3, true),
            'uv' => fake()->numberBetween(3, 5),
            'periodo' => fake()->randomElement(['Período I', 'Período II', 'Período III', 'Período IV', 'Período V', 'Período VI']),
            'requisitos' => 'Ninguno',
            'descripcion' => fake()->paragraph(),
        ];
    }
}
