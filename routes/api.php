<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EntidadController;
use App\Http\Controllers\ContactoController;


// Endpoint de prueba
/*Route::get('/ping', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});*/

// Entidades
Route::get('/entidades', [EntidadController::class, 'index']);
Route::post('/entidades', [EntidadController::class, 'store']);
Route::get('/entidades/{id}', [EntidadController::class, 'show']);
Route::put('/entidades/{id}', [EntidadController::class, 'update']);
Route::delete('/entidades/{id}', [EntidadController::class, 'destroy']);

// Contactos
Route::get('/contactos', [ContactoController::class, 'index']);
Route::post('/contactos', [ContactoController::class, 'store']);
Route::get('/contactos/{id}', [ContactoController::class, 'show']);
Route::put('/contactos/{id}', [ContactoController::class, 'update']);
Route::delete('/contactos/{id}', [ContactoController::class, 'destroy']);



