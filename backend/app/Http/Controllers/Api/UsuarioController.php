<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UsuarioController extends Controller
{
    public function index(): JsonResponse
    {
        $usuarios = User::with('rol:id,nombre')->orderBy('name')->get();

        return response()->json([
            'data' => $usuarios,
        ], 200);
    }

    public function roles(): JsonResponse
    {
        $roles = Rol::orderBy('nombre')->get();

        return response()->json([
            'data' => $roles,
        ], 200);
    }
}
