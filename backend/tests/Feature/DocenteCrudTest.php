<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocenteCrudTest extends TestCase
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

    public function test_crear_docente_con_201_y_error_422(): void
    {
        $token = $this->getEditorToken();

        $payload = [
            'nombre' => 'Ing. Marco Antonio',
            'correo' => 'marco.antonio@unah.edu.hn',
            'titulo' => 'Máster en Seguridad Informática',
            'cubiculo' => 'Cubículo 6',
            'horario_atencion' => 'Viernes 10:00 - 14:00',
        ];

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/docentes', $payload)
            ->assertStatus(201)
            ->assertJsonPath('data.correo', $payload['correo']);

        // Correo duplicado debe retornar 422
        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/docentes', $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['correo']);
    }

    public function test_actualizar_docente_ignora_id_actual_en_unique(): void
    {
        $token = $this->getEditorToken();

        // Actualizar manteniendo el mismo correo del docente 1 debe retornar 200
        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/docentes/1', [
                'nombre' => 'Ing. Franklin Gómez Actualizado',
                'correo' => 'franklin.gomez@unah.edu.hn',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.nombre', 'Ing. Franklin Gómez Actualizado');

        // Intentar usar el correo del docente 2 en el docente 1 debe retornar 422
        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/docentes/1', [
                'correo' => 'carlos.mendoza@unah.edu.hn',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['correo']);
    }

    public function test_eliminar_docente_realiza_borrado_logico(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/docentes/1')
            ->assertStatus(200)
            ->assertJson(['message' => 'Docente eliminado exitosamente.']);

        $this->assertSoftDeleted('docentes', ['id' => 1]);
        $this->getJson('/api/docentes/1')->assertStatus(404);
    }
}
