<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Docente;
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
}
