{{--
    1.1 y 1.1.1 - Lista de tareas con paginación.
    @author  Jeferson Javier Tuqueres Quishpe
    @date    02/12/2026
    @version 1.0
--}}
@extends('layouts.app')

@section('titulo', 'Lista de tareas')

@section('contenido')
    <h2>Lista de tareas</h2>

    @if ($tareas->isEmpty())
        <p>No hay tareas todavía. <a href="{{ route('tareas.create') }}">Crea la primera</a>.</p>
    @else
        <table>
            <tr>
                <th>Descripción</th>
                <th>Contacto</th>
                <th>Población</th>
                <th>Operario</th>
                <th>Fecha realización</th>
                <th>Estado</th>
                <th></th>
            </tr>
            @foreach ($tareas as $tarea)
                <tr>
                    <td>{{ Str::limit($tarea->descripcion, 40) }}</td>
                    <td>{{ $tarea->persona_contacto }}</td>
                    <td>{{ $tarea->poblacion }}</td>
                    <td>{{ $tarea->operario }}</td>
                    <td>{{ $tarea->fecha_realizacion->format('d/m/Y') }}</td>
                    <td>{{ $tarea->nombreEstado() }}</td>
                    <td><a href="{{ route('tareas.show', $tarea) }}">Ver</a></td>
                </tr>
            @endforeach
        </table>

        {{-- Paginación: primera, anterior, página actual, siguiente y última --}}
        <div class="paginacion">
            @if ($tareas->onFirstPage())
                <span>« Primera</span> <span>‹ Anterior</span>
            @else
                <a href="{{ $tareas->url(1) }}">« Primera</a>
                <a href="{{ $tareas->previousPageUrl() }}">‹ Anterior</a>
            @endif

            <strong>Página {{ $tareas->currentPage() }} de {{ $tareas->lastPage() }}</strong>

            @if ($tareas->hasMorePages())
                <a href="{{ $tareas->nextPageUrl() }}">Siguiente ›</a>
                <a href="{{ $tareas->url($tareas->lastPage()) }}">Última »</a>
            @else
                <span>Siguiente ›</span> <span>Última »</span>
            @endif
        </div>
    @endif
@endsection
