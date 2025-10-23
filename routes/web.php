<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Eventos\EventoList;
use App\Livewire\Eventos\EventoForm;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', function () {
    return view('welcome');
});

// Consulta de eventos (acceso público)
Route::get('/eventos/consulta', function () {
    return view('eventos.public-list');
})->name('eventos.consulta');


/*
|--------------------------------------------------------------------------
| RUTAS PARA USUARIOS AUTENTICADOS (COMPRADORES / ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {

    // Comprador → dashboard y compras
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/compras', function () {
        return view('compras.index');
    })->name('compras.index');

    // ADMIN → gestión de eventos (controlado por Livewire / rol)
    Route::get('/eventos', EventoList::class)->name('eventos.index');
    Route::get('/eventos/crear', EventoForm::class)->name('eventos.create');
    Route::get('/eventos/{eventoId}/editar', EventoForm::class)->name('eventos.edit');
});
