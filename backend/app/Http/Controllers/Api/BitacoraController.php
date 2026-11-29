<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bitacora;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BitacoraController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Bitacora::with('user:id,name,email');

        if ($request->filled('modulo')) {
            $query->where('modulo', $request->string('modulo'));
        }

        if ($request->filled('accion')) {
            $query->where('accion', 'like', '%' . $request->string('accion') . '%');
        }

        $bitacoras = $query->orderByDesc('id')->paginate($request->integer('per_page', 25));

        return response()->json($bitacoras, 200);
    }
}
