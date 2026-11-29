<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAsignaturaRequest;
use App\Http\Requests\UpdateAsignaturaRequest;
use App\Models\Asignatura;
use App\Services\BitacoraService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AsignaturaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Asignatura::query();

        if ($request->filled('periodo')) {
            $query->where('periodo', $request->string('periodo'));
        }

        if ($request->filled('search')) {
            $term = $request->string('search');
            $query->where(function ($q) use ($term) {
                $q->where('nombre', 'like', "%{$term}%")
                  ->orWhere('codigo', 'like', "%{$term}%");
            });
        }

        $asignaturas = $query->orderBy('periodo')->orderBy('codigo')->get();

        return response()->json([
            'data' => $asignaturas,
        ], 200);
    }

    public function show(int|string $id): JsonResponse
    {
        $asignatura = Asignatura::find($id);

        if (! $asignatura) {
            return response()->json([
                'message' => 'Asignatura no encontrada.',
            ], 404);
        }

        return response()->json([
            'data' => $asignatura,
        ], 200);
    }

    public function store(StoreAsignaturaRequest $request): JsonResponse
    {
        $asignatura = Asignatura::create($request->validated());

        BitacoraService::registrar('CREAR', 'asignaturas', $asignatura->id, ['codigo' => $asignatura->codigo, 'nombre' => $asignatura->nombre], $request);

        return response()->json([
            'message' => 'Asignatura creada exitosamente.',
            'data' => $asignatura,
        ], 201);
    }

    public function update(UpdateAsignaturaRequest $request, int|string $id): JsonResponse
    {
        $asignatura = Asignatura::find($id);

        if (! $asignatura) {
            return response()->json([
                'message' => 'Asignatura no encontrada.',
            ], 404);
        }

        $asignatura->update($request->validated());

        BitacoraService::registrar('ACTUALIZAR', 'asignaturas', $asignatura->id, ['codigo' => $asignatura->codigo], $request);

        return response()->json([
            'message' => 'Asignatura actualizada exitosamente.',
            'data' => $asignatura,
        ], 200);
    }

    public function destroy(int|string $id): JsonResponse
    {
        $asignatura = Asignatura::find($id);

        if (! $asignatura) {
            return response()->json([
                'message' => 'Asignatura no encontrada.',
            ], 404);
        }

        $asignatura->delete();

        BitacoraService::registrar('ELIMINAR_LOGICO', 'asignaturas', $asignatura->id, ['codigo' => $asignatura->codigo]);

        return response()->json([
            'message' => 'Asignatura eliminada exitosamente.',
        ], 200);
    }
}
