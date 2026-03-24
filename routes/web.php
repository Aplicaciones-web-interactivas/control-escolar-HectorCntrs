<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\adminController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\CalificacionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/registro', [adminController::class, 'registro'])->name('registro');
Route::get('/materia', [adminController::class, 'indexMateria'])->name('index.materia');
Route::post('/materia', [adminController::class, 'saveMateria'])->name('save.materia');
Route::delete('/materia/eliminar/{id}', [adminController::class, 'deleteMateria'])->name('delete.materia');
Route::put('/materia/editar/{id}', [adminController::class, 'updateMateria'])->name('update.materia');
Route::get('/inscripciones', [InscripcionController::class, 'index']);
Route::post('/inscripciones/store', [InscripcionController::class, 'store']);
Route::get('/calificaciones', [CalificacionController::class, 'index']);
Route::post('/calificaciones/store', [CalificacionController::class, 'store']);