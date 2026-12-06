<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ProductoController;

// Página principal
Route::get('/', [InicioController::class, 'index']);
Route::get('/inicio', [InicioController::class, 'index']);

// Productos: Ruta va a Controlador y despues a Vista
Route::get('/productos', [ProductoController::class, 'index']);

// Nosotros
Route::get('/nosotros', function () {
    return view('nosotros');
});
