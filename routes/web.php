<?php

use Illuminate\Support\Facades\Route;
// Importante: Importar tu controlador aquí arriba
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Esta sola línea crea todas las rutas (index, create, store, edit, etc.)
Route::resource('products', ProductController::class);