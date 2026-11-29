<?php

namespace Tests\Unit;

use App\Models\Asignatura;
use App\Models\Bitacora;
use App\Models\Docente;
use App\Models\Evento;
use App\Models\Noticia;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;
use PHPUnit\Framework\TestCase;

class ModelsTest extends TestCase
{
    public function test_all_models_use_soft_deletes(): void
    {
        $models = [
            User::class,
            Rol::class,
            Asignatura::class,
            Docente::class,
            Noticia::class,
            Evento::class,
            Bitacora::class,
        ];

        foreach ($models as $modelClass) {
            $traits = class_uses_recursive($modelClass);
            $this->assertArrayHasKey(
                SoftDeletes::class,
                $traits,
                "El modelo {$modelClass} debe implementar el trait SoftDeletes."
            );
        }
    }
}
