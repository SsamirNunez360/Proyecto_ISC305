<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocenteRequest;
use App\Http\Requests\UpdateDocenteRequest;
use App\Models\Docente;
use App\Services\BitacoraService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DocenteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Docente::query();

        if ($request->filled('search')) {
            $term = $request->string('search');
            $query->where(function ($q) use ($term) {
                $q->where('nombre', 'like', "%{$term}%")
                  ->orWhere('titulo', 'like', "%{$term}%");
            });
        }

        $docentes = $query->orderBy('nombre')->get();

        return response()->json([
            'data' => $docentes,
        ], 200);
    }

    public function show(int|string $id): JsonResponse
    {
        $docente = Docente::find($id);

        if (! $docente) {
            return response()->json([
                'message' => 'Docente no encontrado.',
            ], 404);
        }

        return response()->json([
            'data' => $docente,
        ], 200);
    }

    public function store(StoreDocenteRequest $request): JsonResponse
    {
        $docente = Docente::create($request->validated());

        BitacoraService::registrar('CREAR', 'docentes', $docente->id, ['nombre' => $docente->nombre, 'correo' => $docente->correo], $request);

        return response()->json([
            'message' => 'Docente creado exitosamente.',
            'data' => $docente,
        ], 201);
    }

    public function update(UpdateDocenteRequest $request, int|string $id): JsonResponse
    {
        $docente = Docente::find($id);

        if (! $docente) {
            return response()->json([
                'message' => 'Docente no encontrado.',
            ], 404);
        }

        $docente->update($request->validated());

        BitacoraService::registrar('ACTUALIZAR', 'docentes', $docente->id, ['nombre' => $docente->nombre], $request);

        return response()->json([
            'message' => 'Docente actualizado exitosamente.',
            'data' => $docente,
        ], 200);
    }

    public function destroy(int|string $id): JsonResponse
    {
        $docente = Docente::find($id);

        if (! $docente) {
            return response()->json([
                'message' => 'Docente no encontrado.',
            ], 404);
        }

        $docente->delete();

        BitacoraService::registrar('ELIMINAR_LOGICO', 'docentes', $docente->id, ['nombre' => $docente->nombre]);

        return response()->json([
            'message' => 'Docente eliminado exitosamente.',
        ], 200);
    }
}
