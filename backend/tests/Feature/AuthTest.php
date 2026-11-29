<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_exitoso_con_credenciales_validas(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'admin@unah.edu.hn',
            'password' => 'Admin123*',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'access_token',
                'token_type',
                'user' => ['id', 'name', 'email', 'rol_id', 'rol'],
            ])
            ->assertJsonPath('user.rol', 'admin');
    }

    public function test_login_falla_con_credenciales_incorrectas(): void
    {
        $this->postJson('/api/login', [
            'email' => 'admin@unah.edu.hn',
            'password' => 'clave_erronea',
        ])->assertStatus(401)
          ->assertJson(['message' => 'Credenciales incorrectas.']);
    }

    public function test_login_falla_por_validacion(): void
    {
        $this->postJson('/api/login', [
            'email' => 'no-es-correo',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_me_requiere_autenticacion(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
    }

    public function test_me_y_logout_con_token_valido(): void
    {
        $login = $this->postJson('/api/login', [
            'email' => 'editor@unah.edu.hn',
            'password' => 'Editor123*',
        ]);

        $token = $login->json('access_token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('user.rol', 'editor');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/logout')
            ->assertStatus(200)
            ->assertJson(['message' => 'Sesión cerrada exitosamente.']);
    }
}
