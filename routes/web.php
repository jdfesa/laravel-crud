<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/books');

// Crea las 7 rutas del CRUD. Se ven con: php artisan route:list --path=books
Route::resource('books', BookController::class);
