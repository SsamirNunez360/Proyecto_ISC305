<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_asignaturas_list_and_show(): void
    {
        $this->getJson('/api/asignaturas')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'codigo', 'nombre', 'uv', 'periodo']]]);

        $this->getJson('/api/asignaturas/1')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => ['id', 'codigo', 'nombre']]);

        $this->getJson('/api/asignaturas/999999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Asignatura no encontrada.']);
    }

    public function test_public_docentes_list_and_show(): void
    {
        $this->getJson('/api/docentes')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'nombre', 'correo']]]);

        $this->getJson('/api/docentes/1')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => ['id', 'nombre', 'correo']]);

        $this->getJson('/api/docentes/999999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Docente no encontrado.']);
    }

    public function test_public_noticias_list_and_show(): void
    {
        $this->getJson('/api/noticias')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'titulo', 'categoria', 'fecha_publicacion']]]);

        $this->getJson('/api/noticias/1')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => ['id', 'titulo', 'contenido']]);

        $this->getJson('/api/noticias/999999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Noticia no encontrada.']);
    }

    public function test_public_eventos_list_and_show(): void
    {
        $this->getJson('/api/eventos')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'titulo', 'fecha', 'lugar']]]);

        $this->getJson('/api/eventos/1')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => ['id', 'titulo', 'descripcion']]);

        $this->getJson('/api/eventos/999999')
            ->assertStatus(404)
            ->assertJson(['message' => 'Evento no encontrado.']);
    }
}
