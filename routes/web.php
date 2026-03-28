<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\adminController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/grupos', [GrupoController::class, 'index'])->name('grupos.index');
Route::post('/grupos', [GrupoController::class, 'store'])->name('grupos.store');
Route::get('/materias', [adminController::class, 'indexMateria'])->name('materias.index');
Route::post('/materias', [adminController::class, 'saveMateria'])->name('materias.store');
Route::delete('/materias/eliminar/{id}', [adminController::class, 'deleteMateria'])->name('materias.delete');
Route::put('/materias/editar/{id}', [adminController::class, 'updateMateria'])->name('materias.update');
Route::get('/inscripciones', [InscripcionController::class, 'index'])->name('inscripciones.index');
Route::post('/inscripciones', [InscripcionController::class, 'store'])->name('inscripciones.store');
Route::get('/calificaciones', [CalificacionController::class, 'index'])->name('calificaciones.index');
Route::post('/calificaciones', [CalificacionController::class, 'store'])->name('calificaciones.store');
Route::get('/horarios', [HorarioController::class, 'index'])->name('horarios.index');
Route::post('/horarios', [HorarioController::class, 'store'])->name('horarios.store');
Route::get('/tareas', [TareaController::class, 'index'])->name('tareas.index');
Route::post('/tareas', [TareaController::class, 'store'])->name('tareas.store');
Route::get('/entregas', [EntregaController::class, 'index'])->name('entregas.index');
Route::post('/entregas', [EntregaController::class, 'store'])->name('entregas.store');
Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
Route::get('/alumnos/{id}/tareas', [TareaController::class, 'tareasAlumno']);