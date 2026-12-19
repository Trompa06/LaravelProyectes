<?php

use App\Http\Controllers\ContrasenaController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\PanelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

//login
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Cambio
Route::get('/cambiar-contrasena', [ContrasenaController::class, 'edit'])->name('contrasena.edit');
Route::post('/cambiar-contrasena', [ContrasenaController::class, 'update'])->name('contrasena.update');

// Panel
Route::get('/panel', [PanelController::class, 'index'])->name('panel');
Route::post('/cursos/{curso}/ocultar', [PanelController::class, 'ocultar'])->name('cursos.ocultar');
Route::post('/cursos/restaurar', [PanelController::class, 'restaurar'])->name('cursos.restaurar');

//Gestion docente
Route::post('/docente/cursos', [CursoController::class, 'store'])->name('docente.cursos.store');
Route::post('/docente/cursos/{curso}/alumnos', [MatriculaController::class, 'store'])->name('docente.matriculas.store');
Route::delete('/docente/cursos/{curso}/alumnos/{alumno}', [MatriculaController::class, 'destroy'])->name('docente.matriculas.destroy');