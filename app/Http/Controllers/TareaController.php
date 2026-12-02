<?php

/**
 * Controlador de las tareas.
 * Recibe las peticiones, habla con el modelo y elige qué vista mostrar.
 *
 * @author  Jeferson Javier Tuqueres Quishpe
 * @date    02/12/2026
 * @version 1.0
 */

namespace App\Http\Controllers;

use App\Http\Requests\TareaRequest;
use App\Models\Tarea;

class TareaController extends Controller
{
    /**
     * 1.1 y 1.1.1 - Lista de tareas paginada,
     * ordenada por fecha de realización (de más nueva a más antigua).
     */
    public function index()
    {
        $tareas = Tarea::orderBy('fecha_realizacion', 'desc')
            ->paginate(config('bunglebuild.tareas_por_pagina'));

        return view('tareas.index', ['tareas' => $tareas]);
    }

    /**
     * 1.2 - Muestra el formulario para añadir una tarea.
     */
    public function create()
    {
        return view('tareas.create');
    }

    /**
     * 1.2 - Guarda la tarea nueva.
     * Si algo está mal, TareaRequest vuelve al formulario con los errores
     * y con lo que escribió el usuario.
     *
     * @param TareaRequest $request
     */
    public function store(TareaRequest $request)
    {
        $tarea = Tarea::create($request->datosTarea());

        return redirect()->route('tareas.show', $tarea)
            ->with('mensaje', 'Tarea creada correctamente.');
    }

    /**
     * 1.1.3 - Muestra toda la información de una tarea.
     *
     * @param Tarea $tarea Laravel la busca sola por el id de la URL
     */
    public function show(Tarea $tarea)
    {
        return view('tareas.show', ['tarea' => $tarea]);
    }
}
