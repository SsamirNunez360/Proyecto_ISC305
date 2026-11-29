<?php

namespace Tests\Feature;

use App\Models\Noticia;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PapeleraTest extends TestCase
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

    public function test_admin_puede_listar_papelera_y_restaurar_registros(): void
    {
        $adminToken = $this->getToken('admin@unah.edu.hn', 'Admin123*');

        // Eliminar lógicamente una noticia
        $noticia = Noticia::first();
        $noticiaId = $noticia->id;
        $noticia->delete();

        // 1. Listar papelera como admin
        $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson('/api/papelera/noticias')
            ->assertStatus(200)
            ->assertJsonPath('modulo', 'noticias')
            ->assertJsonStructure(['modulo', 'total', 'data' => [['id', 'deleted_at']]]);

        // 2. Restaurar la noticia
        $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson("/api/papelera/noticias/{$noticiaId}/restaurar")
            ->assertStatus(200)
            ->assertJson(['message' => 'Registro restaurado exitosamente.']);

        // 3. Verificar que la noticia ya no está eliminada y es accesible públicamente
        $this->assertNotSoftDeleted('noticias', ['id' => $noticiaId]);
        $this->getJson("/api/noticias/{$noticiaId}")->assertStatus(200);
    }

    public function test_editor_recibe_403_al_intentar_acceder_a_la_papelera_o_restaurar(): void
    {
        $editorToken = $this->getToken('editor@unah.edu.hn', 'Editor123*');

        // Eliminar lógicamente una noticia
        $noticia = Noticia::first();
        $noticiaId = $noticia->id;
        $noticia->delete();

        // Intentar listar papelera
        $this->withHeader('Authorization', "Bearer {$editorToken}")
            ->getJson('/api/papelera/noticias')
            ->assertStatus(403)
            ->assertJson(['message' => 'No tienes permisos para acceder a este recurso.']);

        // Intentar restaurar
        $this->withHeader('Authorization', "Bearer {$editorToken}")
            ->postJson("/api/papelera/noticias/{$noticiaId}/restaurar")
            ->assertStatus(403);
    }

    public function test_restaurar_registro_inexistente_o_no_eliminado_retorna_404(): void
    {
        $adminToken = $this->getToken('admin@unah.edu.hn', 'Admin123*');

        // Registro que no está en papelera
        $noticia = Noticia::first();

        $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->postJson("/api/papelera/noticias/{$noticia->id}/restaurar")
            ->assertStatus(404)
            ->assertJson(['message' => 'El registro no se encuentra en la papelera.']);

        // Módulo no válido
        $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson('/api/papelera/modulo_invalido')
            ->assertStatus(404);
    }
}
