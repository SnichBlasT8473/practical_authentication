<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Rutas protegidas por sesión
Route::middleware(['auth', 'verified'])->group(function () {
    
    // El dashboard requiere rol de admin o editor
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('role:admin,editor')->name('dashboard');

    // Rutas de simulación para verificar los Gates/Middlewares
    Route::post('/posts', function() { return "Post creado"; })->middleware('role:admin,editor');
    Route::delete('/posts/{id}', function($id) { return "Post eliminado"; })->middleware('role:admin');
});

require __DIR__.'/auth.php';