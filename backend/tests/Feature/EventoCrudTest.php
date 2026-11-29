<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventoCrudTest extends TestCase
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

    public function test_crear_evento_con_201_y_error_422(): void
    {
        $token = $this->getEditorToken();

        $payload = [
            'titulo' => 'Charla sobre Computación en la Nube',
            'descripcion' => 'Introducción a arquitecturas serverless y contenedores.',
            'fecha' => '2026-12-22',
            'hora' => '14:00:00',
            'lugar' => 'Auditorio Campus Choluteca',
            'categoria' => 'Conferencia',
        ];

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/eventos', $payload)
            ->assertStatus(201)
            ->assertJsonPath('data.titulo', $payload['titulo']);

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/eventos', [
                'titulo' => '',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['titulo', 'descripcion', 'fecha']);
    }

    public function test_actualizar_evento_con_200_y_404(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/eventos/1', [
                'lugar' => 'Laboratorio 1, Campus Choluteca',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.lugar', 'Laboratorio 1, Campus Choluteca');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/eventos/999999', [
                'titulo' => 'No existe',
            ])
            ->assertStatus(404);
    }

    public function test_eliminar_evento_realiza_borrado_logico(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/eventos/1')
            ->assertStatus(200)
            ->assertJson(['message' => 'Evento eliminado exitosamente.']);

        $this->assertSoftDeleted('eventos', ['id' => 1]);
        $this->getJson('/api/eventos/1')->assertStatus(404);
    }
}
