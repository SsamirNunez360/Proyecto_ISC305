<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventoRequest;
use App\Http\Requests\UpdateEventoRequest;
use App\Models\Evento;
use App\Services\BitacoraService;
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

    public function store(StoreEventoRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $evento = Evento::create($data);
        $evento->load('user:id,name');

        BitacoraService::registrar('CREAR', 'eventos', $evento->id, ['titulo' => $evento->titulo], $request);

        return response()->json([
            'message' => 'Evento creado exitosamente.',
            'data' => $evento,
        ], 201);
    }

    public function update(UpdateEventoRequest $request, int|string $id): JsonResponse
    {
        $evento = Evento::find($id);

        if (! $evento) {
            return response()->json([
                'message' => 'Evento no encontrado.',
            ], 404);
        }

        $evento->update($request->validated());
        $evento->load('user:id,name');

        BitacoraService::registrar('ACTUALIZAR', 'eventos', $evento->id, ['titulo' => $evento->titulo], $request);

        return response()->json([
            'message' => 'Evento actualizado exitosamente.',
            'data' => $evento,
        ], 200);
    }

    public function destroy(int|string $id): JsonResponse
    {
        $evento = Evento::find($id);

        if (! $evento) {
            return response()->json([
                'message' => 'Evento no encontrado.',
            ], 404);
        }

        $evento->delete();

        BitacoraService::registrar('ELIMINAR_LOGICO', 'eventos', $evento->id, ['titulo' => $evento->titulo]);

        return response()->json([
            'message' => 'Evento eliminado exitosamente.',
        ], 200);
    }
}
