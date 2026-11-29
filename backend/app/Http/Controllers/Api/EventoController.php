<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Evento::with('user:id,name');

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->string('categoria'));
        }

        $eventos = $query->orderBy('fecha')->orderBy('hora')->get();

        return response()->json([
            'data' => $eventos,
        ], 200);
    }

    public function show(int|string $id): JsonResponse
    {
        $evento = Evento::with('user:id,name')->find($id);

        if (! $evento) {
            return response()->json([
                'message' => 'Evento no encontrado.',
            ], 404);
        }

        return response()->json([
            'data' => $evento,
        ], 200);
    }
}
