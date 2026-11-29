<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoticiaStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_editor_y_admin_pueden_crear_noticia_con_201(): void
    {
        $login = $this->postJson('/api/login', [
            'email' => 'editor@unah.edu.hn',
            'password' => 'Editor123*',
        ]);

        $token = $login->json('access_token');

        $payload = [
            'titulo' => 'Nueva Jornada de Capacitación en Redes',
            'resumen' => 'Taller práctico de configuración de enrutadores.',
            'contenido' => 'Contenido detallado sobre la jornada técnica para estudiantes de ISC.',
            'categoria' => 'Asociación',
            'destacada' => true,
            'fecha_publicacion' => '2026-12-01',
        ];

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/noticias', $payload)
            ->assertStatus(201)
            ->assertJsonPath('data.titulo', $payload['titulo'])
            ->assertJsonPath('data.categoria', 'Asociación');

        $this->assertDatabaseHas('noticias', [
            'titulo' => $payload['titulo'],
        ]);
    }

    public function test_crear_noticia_falla_con_422_si_datos_invalidos(): void
    {
        $login = $this->postJson('/api/login', [
            'email' => 'admin@unah.edu.hn',
            'password' => 'Admin123*',
        ]);

        $token = $login->json('access_token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/noticias', [
                'titulo' => '',
                'categoria' => 'Invalida',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['titulo', 'contenido', 'categoria', 'fecha_publicacion']);
    }

    public function test_crear_noticia_sin_autenticacion_retorna_401(): void
    {
        $this->postJson('/api/noticias', [
            'titulo' => 'Sin auth',
        ])->assertStatus(401);
    }
}
