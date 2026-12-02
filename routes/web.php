<?php

/**
 * Rutas de la aplicación.
 * Todas las peticiones entran por public/index.php (controlador frontal)
 * y aquí se decide qué método del controlador se ejecuta.
 *
 * @author  Jeferson Javier Tuqueres Quishpe
 * @date    02/12/2026
 * @version 1.0
 */

use App\Http\Controllers\TareaController;
use Illuminate\Support\Facades\Route;

// La página inicial es la lista de tareas
Route::get('/', [TareaController::class, 'index'])->name('tareas.index');

Route::get('/tareas/nueva', [TareaController::class, 'create'])->name('tareas.create');
Route::post('/tareas', [TareaController::class, 'store'])->name('tareas.store');
Route::get('/tareas/{tarea}', [TareaController::class, 'show'])->name('tareas.show');
