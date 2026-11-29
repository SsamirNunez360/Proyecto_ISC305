<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_puede_acceder_a_rutas_de_administrador(): void
    {
        $login = $this->postJson('/api/login', [
            'email' => 'admin@unah.edu.hn',
            'password' => 'Admin123*',
        ]);

        $token = $login->json('access_token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/usuarios')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'name', 'email', 'rol']]]);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/roles')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'nombre']]]);
    }

    public function test_editor_recibe_403_en_rutas_exclusivas_de_admin(): void
    {
        $login = $this->postJson('/api/login', [
            'email' => 'editor@unah.edu.hn',
            'password' => 'Editor123*',
        ]);

        $token = $login->json('access_token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/usuarios')
            ->assertStatus(403)
            ->assertJson(['message' => 'No tienes permisos para acceder a este recurso.']);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/roles')
            ->assertStatus(403);
    }

    public function test_usuario_no_autenticado_recibe_401(): void
    {
        $this->getJson('/api/usuarios')->assertStatus(401);
        $this->getJson('/api/roles')->assertStatus(401);
    }
}
