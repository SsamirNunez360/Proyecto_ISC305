<?php

namespace Database\Factories;

use App\Models\Noticia;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Noticia>
 */
class NoticiaFactory extends Factory
{
    protected $model = Noticia::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'titulo' => fake()->sentence(6),
            'resumen' => fake()->paragraph(2),
            'contenido' => fake()->paragraphs(4, true),
            'categoria' => fake()->randomElement(['Asociación', 'Coordinación', 'Evento', 'Académico']),
            'imagen_url' => null,
            'destacada' => fake()->boolean(20),
            'fecha_publicacion' => fake()->date(),
        ];
    }
}
