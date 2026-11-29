<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoticiaUpdateDeleteTest extends TestCase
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

    public function test_actualizar_noticia_exitosamente_con_200(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/noticias/1', [
                'titulo' => 'Título de Noticia Actualizado',
                'categoria' => 'Coordinación',
            ])
            ->assertStatus(200)
            ->assertJsonPath('data.titulo', 'Título de Noticia Actualizado')
            ->assertJsonPath('data.categoria', 'Coordinación');
    }

    public function test_actualizar_noticia_inexistente_retorna_404(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/noticias/999999', [
                'titulo' => 'No existe',
            ])
            ->assertStatus(404);
    }

    public function test_actualizar_noticia_con_datos_invalidos_retorna_422(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/noticias/1', [
                'categoria' => 'CategoriaInexistente',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['categoria']);
    }

    public function test_eliminar_noticia_realiza_borrado_logico(): void
    {
        $token = $this->getEditorToken();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/noticias/1')
            ->assertStatus(200)
            ->assertJson(['message' => 'Noticia eliminada exitosamente.']);

        $this->assertSoftDeleted('noticias', ['id' => 1]);

        $this->getJson('/api/noticias/1')->assertStatus(404);
    }
}
