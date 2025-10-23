<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\CompraController;

// Rutas de autenticación
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::get('me', [AuthController::class, 'me']);
});

// Rutas de eventos (públicas para consulta)
Route::prefix('eventos')->group(function () {
    Route::get('/', [EventoController::class, 'index']);
    Route::get('/{id}', [EventoController::class, 'show']);
    Route::get('/municipio/{municipio}', [EventoController::class, 'porMunicipio']);
    Route::get('/departamento/{departamento}', [EventoController::class, 'porDepartamento']);
    Route::get('/fecha/{fecha}', [EventoController::class, 'porFecha']);
    Route::get('/disponibles', [EventoController::class, 'disponibles']);
});

// Rutas de compras (requieren autenticación)
Route::prefix('compras')->group(function () {
    Route::post('/', [CompraController::class, 'store']);
    Route::get('/{id}', [CompraController::class, 'show']);
    Route::get('/historial/{personaId}', [CompraController::class, 'historial']);
    Route::patch('/{id}/estado', [CompraController::class, 'updateEstado']);
});

// Rutas administrativas (requieren autenticación de administrador)
Route::prefix('admin')->group(function () {
    Route::prefix('eventos')->group(function () {
        Route::post('/', [EventoController::class, 'store']);
        Route::put('/{id}', [EventoController::class, 'update']);
        Route::delete('/{id}', [EventoController::class, 'destroy']);
    });
    
    Route::prefix('compras')->group(function () {
        Route::get('/', [CompraController::class, 'index']);
        Route::patch('/{id}/estado', [CompraController::class, 'updateEstado']);
    });
});

// Ruta de prueba
Route::get('/test', function () {
    return response()->json([
        'message' => 'API funcionando correctamente',
        'timestamp' => now()
    ]);
});
