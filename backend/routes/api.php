<?php

use App\Http\Controllers\Api\AsignaturaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BitacoraController;
use App\Http\Controllers\Api\DocenteController;
use App\Http\Controllers\Api\EventoController;
use App\Http\Controllers\Api\NoticiaController;
use App\Http\Controllers\Api\PapeleraController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Support\Facades\Route;

// Rutas de autenticación
Route::post('/login', [AuthController::class, 'login']);

// Rutas públicas de consulta
Route::get('/asignaturas', [AsignaturaController::class, 'index']);
Route::get('/asignaturas/{id}', [AsignaturaController::class, 'show']);

Route::get('/docentes', [DocenteController::class, 'index']);
Route::get('/docentes/{id}', [DocenteController::class, 'show']);

Route::get('/noticias', [NoticiaController::class, 'index']);
Route::get('/noticias/{id}', [NoticiaController::class, 'show']);

Route::get('/eventos', [EventoController::class, 'index']);
Route::get('/eventos/{id}', [EventoController::class, 'show']);

// Rutas protegidas por Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/user', [AuthController::class, 'me']);

    // Rutas exclusivas para administradores y editores
    Route::middleware('rol:admin,editor')->group(function () {
        Route::post('/noticias', [NoticiaController::class, 'store']);
        Route::put('/noticias/{id}', [NoticiaController::class, 'update']);
        Route::delete('/noticias/{id}', [NoticiaController::class, 'destroy']);

        Route::post('/docentes', [DocenteController::class, 'store']);
        Route::put('/docentes/{id}', [DocenteController::class, 'update']);
        Route::delete('/docentes/{id}', [DocenteController::class, 'destroy']);

        Route::post('/asignaturas', [AsignaturaController::class, 'store']);
        Route::put('/asignaturas/{id}', [AsignaturaController::class, 'update']);
        Route::delete('/asignaturas/{id}', [AsignaturaController::class, 'destroy']);

        Route::post('/eventos', [EventoController::class, 'store']);
        Route::put('/eventos/{id}', [EventoController::class, 'update']);
        Route::delete('/eventos/{id}', [EventoController::class, 'destroy']);
    });

    // Rutas exclusivas para rol admin
    Route::middleware('rol:admin')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index']);
        Route::get('/roles', [UsuarioController::class, 'roles']);

        // Papelera y restauración
        Route::get('/papelera/{modulo}', [PapeleraController::class, 'index']);
        Route::post('/papelera/{modulo}/{id}/restaurar', [PapeleraController::class, 'restore']);

        // Auditoría
        Route::get('/bitacoras', [BitacoraController::class, 'index']);
        Route::get('/bitacora', [BitacoraController::class, 'index']);
    });
});
