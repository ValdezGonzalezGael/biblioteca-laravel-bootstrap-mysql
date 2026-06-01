<?php

use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrestamoController;

Route::get('/', function () {
    return redirect()->route('libros.index');
});

Route::resource('libros', LibroController::class);
Route::resource('prestamos', PrestamoController::class);

Route::post('/libros/exportar-historial-isbn', [LibroController::class, 'exportarHistorialPorIsbn'])
    ->name('libros.exportarHistorialPorIsbn');