<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoticiaRequest;
use App\Models\Noticia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NoticiaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Noticia::with('user:id,name');

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->string('categoria'));
        }

        if ($request->has('destacada')) {
            $query->where('destacada', $request->boolean('destacada'));
        }

        $noticias = $query->orderByDesc('fecha_publicacion')->orderByDesc('id')->get();

        return response()->json([
            'data' => $noticias,
        ], 200);
    }

    public function show(int|string $id): JsonResponse
    {
        $noticia = Noticia::with('user:id,name')->find($id);

        if (! $noticia) {
            return response()->json([
                'message' => 'Noticia no encontrada.',
            ], 404);
        }

        return response()->json([
            'data' => $noticia,
        ], 200);
    }

    public function store(StoreNoticiaRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $noticia = Noticia::create($data);
        $noticia->load('user:id,name');

        return response()->json([
            'message' => 'Noticia creada exitosamente.',
            'data' => $noticia,
        ], 201);
    }
}
