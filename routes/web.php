<?php

use Illuminate\Support\Facades\Route;

// 3 rutas sin controlador por ahora (hay que hacerlo luego) vamos a devovler directamente las vistas desde las rutas
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/libros', function () {
    return view('libros');
})->name('libros');

Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');