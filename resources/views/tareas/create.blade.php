{{--
    1.2 - Formulario para añadir una tarea.
    @author  Jeferson Javier Tuqueres Quishpe
    @date    02/12/2026
    @version 1.0
--}}
@extends('layouts.app')

@section('titulo', 'Nueva tarea')

@section('contenido')
    <h2>Nueva tarea</h2>

    @if ($errors->any())
        <p class="error">Hay errores en el formulario. Revisa los campos marcados en rojo.</p>
    @endif

    {{-- novalidate: para que el navegador no valide y se vea la validación del servidor --}}
    <form method="POST" action="{{ route('tareas.store') }}" novalidate>
        @csrf
        @include('tareas._campos')

        <button type="submit" class="boton">Guardar tarea</button>
        <a href="{{ route('tareas.index') }}" class="boton gris">Cancelar</a>
    </form>
@endsection
