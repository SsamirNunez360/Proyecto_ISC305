<?php

namespace App\Services;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Http\Request;

class BitacoraService
{
    /**
     * Registra un evento en la bitácora de auditoría.
     */
    public static function registrar(
        string $accion,
        string $modulo,
        int|string|null $registroId = null,
        ?array $detalles = null,
        ?Request $request = null,
        ?User $user = null
    ): Bitacora {
        $req = $request ?? request();
        $currentUser = $user ?? $req->user();

        return Bitacora::create([
            'user_id' => $currentUser?->id,
            'usuario' => $currentUser ? "{$currentUser->name} ({$currentUser->email})" : 'Sistema',
            'accion' => strtoupper($accion),
            'modulo' => strtolower($modulo),
            'registro_id' => $registroId ? (int) $registroId : null,
            'detalles' => $detalles,
            'ip' => $req->ip() ?? '127.0.0.1',
            'user_agent' => $req->userAgent(),
        ]);
    }
}
