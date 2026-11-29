<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asignatura;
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
}
