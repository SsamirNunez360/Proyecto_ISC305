<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BitacoraTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function getToken(string $email, string $password): string
    {
        return $this->postJson('/api/login', [
            'email' => $email,
            'password' => $password,
        ])->json('access_token');
    }

    public function test_acciones_de_usuario_se_registran_en_bitacora(): void
    {
        // 1. Login registra bitácora
        $token = $this->getToken('admin@unah.edu.hn', 'Admin123*');

        $this->assertDatabaseHas('bitacoras', [
            'accion' => 'LOGIN',
            'modulo' => 'auth',
        ]);

        // 2. Crear noticia registra bitácora
        $noticia = [
            'titulo' => 'Noticia para Auditoría',
            'contenido' => 'Contenido de prueba para validar bitácora.',
            'categoria' => 'Académico',
            'fecha_publicacion' => '2026-11-29',
        ];

        $res = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/noticias', $noticia);

        $res->assertStatus(201);
        $noticiaId = $res->json('data.id');

        $this->assertDatabaseHas('bitacoras', [
            'accion' => 'CREAR',
            'modulo' => 'noticias',
            'registro_id' => $noticiaId,
        ]);

        // 3. Admin puede consultar la lista de bitácoras
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/bitacoras')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'accion', 'modulo', 'ip', 'created_at']]]);
    }

    public function test_editor_recibe_403_al_consultar_bitacora(): void
    {
        $editorToken = $this->getToken('editor@unah.edu.hn', 'Editor123*');

        $this->withHeader('Authorization', "Bearer {$editorToken}")
            ->getJson('/api/bitacoras')
            ->assertStatus(403)
            ->assertJson(['message' => 'No tienes permisos para acceder a este recurso.']);
    }

    public function test_consulta_bitacora_sin_autenticacion_retorna_401(): void
    {
        $this->getJson('/api/bitacoras')->assertStatus(401);
    }
}
