<?php

namespace Database\Factories;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bitacora>
 */
class BitacoraFactory extends Factory
{
    protected $model = Bitacora::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'usuario' => fake()->name(),
            'accion' => fake()->randomElement(['CREAR_NOTICIA', 'ACTUALIZAR_DOCENTE', 'ELIMINAR_EVENTO', 'LOGIN']),
            'modulo' => fake()->randomElement(['noticias', 'docentes', 'eventos', 'asignaturas', 'auth']),
            'registro_id' => fake()->numberBetween(1, 50),
            'detalles' => ['ip_origin' => fake()->ipv4(), 'accion_ejecutada' => fake()->sentence()],
            'ip' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }
}
