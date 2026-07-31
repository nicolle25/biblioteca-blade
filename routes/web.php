<?php

use App\Http\Controllers\AutorController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PrestamoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/libros');

Route::resource('autores', AutorController::class)->except(['show']);
Route::resource('libros', LibroController::class);

Route::resource('prestamos', PrestamoController::class)->only(['index', 'create', 'store', 'destroy']);
Route::patch('prestamos/{prestamo}/devolver', [PrestamoController::class, 'devolver'])->name('prestamos.devolver');
