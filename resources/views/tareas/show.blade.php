{{--
    1.1.3 - Información detallada de una tarea.
    @author  Jeferson Javier Tuqueres Quishpe
    @date    02/12/2026
    @version 1.0
--}}
@extends('layouts.app')

@section('titulo', 'Tarea ' . $tarea->id)

@section('contenido')
    <h2>Tarea nº {{ $tarea->id }}</h2>

    <dl>
        <dt>Descripción</dt>             <dd>{!! nl2br(e($tarea->descripcion)) !!}</dd>
        <dt>Estado</dt>                  <dd>{{ $tarea->nombreEstado() }}</dd>
        <dt>NIF / CIF</dt>               <dd>{{ $tarea->nif_cif }}</dd>
        <dt>Persona de contacto</dt>     <dd>{{ $tarea->persona_contacto }}</dd>
        <dt>Teléfono</dt>                <dd>{{ $tarea->telefono }}</dd>
        <dt>Correo electrónico</dt>      <dd>{{ $tarea->email }}</dd>
        <dt>Dirección</dt>               <dd>{{ $tarea->direccion }}</dd>
        <dt>Población</dt>               <dd>{{ $tarea->poblacion }}</dd>
        <dt>Código postal</dt>           <dd>{{ $tarea->codigo_postal }}</dd>
        <dt>Provincia</dt>               <dd>{{ $tarea->nombreProvincia() }}</dd>
        <dt>Operario encargado</dt>      <dd>{{ $tarea->operario }}</dd>
        <dt>Fecha de creación</dt>       <dd>{{ $tarea->created_at->format('d/m/Y') }}</dd>
        <dt>Fecha de realización</dt>    <dd>{{ $tarea->fecha_realizacion->format('d/m/Y') }}</dd>
        <dt>Anotaciones anteriores</dt>  <dd>{!! nl2br(e($tarea->anotaciones_anteriores)) !!}</dd>
        <dt>Anotaciones posteriores</dt> <dd>{!! nl2br(e($tarea->anotaciones_posteriores)) !!}</dd>
    </dl>

    <p><a href="{{ route('tareas.index') }}" class="boton gris">Volver a la lista</a></p>
@endsection
