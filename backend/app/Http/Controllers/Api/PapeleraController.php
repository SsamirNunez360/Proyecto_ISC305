<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asignatura;
use App\Models\Docente;
use App\Models\Evento;
use App\Models\Noticia;
use App\Services\BitacoraService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

class PapeleraController extends Controller
{
    /**
     * Mapeo de módulos permitidos en papelera hacia sus modelos correspondientes.
     */
    protected array $modelos = [
        'noticias' => Noticia::class,
        'docentes' => Docente::class,
        'asignaturas' => Asignatura::class,
        'eventos' => Evento::class,
    ];

    protected function resolverModelo(string $modulo): ?string
    {
        return $this->modelos[strtolower($modulo)] ?? null;
    }

    /**
     * Listar registros en papelera de un módulo específico.
     */
    public function index(string $modulo): JsonResponse
    {
        $modeloClase = $this->resolverModelo($modulo);

        if (! $modeloClase) {
            return response()->json([
                'message' => "Módulo '{$modulo}' no válido para papelera.",
            ], 404);
        }

        $query = $modeloClase::onlyTrashed();

        if (method_exists($modeloClase, 'user')) {
            $query->with('user:id,name');
        }

        $registros = $query->orderByDesc('deleted_at')->get();

        return response()->json([
            'modulo' => $modulo,
            'total' => $registros->count(),
            'data' => $registros,
        ], 200);
    }

    /**
     * Restaurar un registro eliminado lógicamente.
     */
    public function restore(string $modulo, int|string $id): JsonResponse
    {
        $modeloClase = $this->resolverModelo($modulo);

        if (! $modeloClase) {
            return response()->json([
                'message' => "Módulo '{$modulo}' no válido para papelera.",
            ], 404);
        }

        $registro = $modeloClase::onlyTrashed()->find($id);

        if (! $registro) {
            return response()->json([
                'message' => 'El registro no se encuentra en la papelera.',
            ], 404);
        }

        $registro->restore();

        BitacoraService::registrar('RESTAURAR', $modulo, $registro->id, null, request());

        return response()->json([
            'message' => 'Registro restaurado exitosamente.',
            'data' => $registro,
        ], 200);
    }
}
