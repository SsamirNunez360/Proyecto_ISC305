<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsignaturaCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function getEditorToken(): string
    {
        return $this->postJson('/api/login', [
            'email' => 'editor@unah.edu.hn',
            'password' => 'Editor123*',
        ])->json('access_token');
    }

    public function test_crear_asignatura_con_201_y_error_422(): void
    {
        $token = $this->getEditorToken();

        $payload = [
            'codigo' => 'IS-999',
            'nombre' => 'Inteligencia Artificial Aplicada',
            'uv' => 4,
            'periodo' => 'Período VII',
            'requisitos' => 'IS-612',
            'descripcion' => 'Fundamentos de aprendizaje automático y redes neuronales.',
        ];

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/asignaturas', $payload)
            ->assertStatus(201)
            ->assertJsonPath('data.codigo', 'IS-999');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/asignaturas', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['codigo']);
    }

    public function test_actualizar_asignatura_ignora_id_actual_en_unique(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/asignaturas/1', [
                'codigo' => 'MM-110',
                'nombre' => 'Matemática I (Actualizada)',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Matemática I (Actualizada)');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/asignaturas/1', [
                'codigo' => 'IS-110',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['codigo']);
    }

    public function test_eliminar_asignatura_realiza_borrado_logico(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/asignaturas/1')
            ->assertStatus(200)
            ->assertJson(['message' => 'Asignatura eliminada exitosamente.']);

        $this->assertSoftDeleted('asignaturas', ['id' => 1]);
        $this->getJson('/api/asignaturas/1')->assertStatus(404);
    }
}
