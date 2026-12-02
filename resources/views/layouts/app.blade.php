{{--
    Plantilla base. Todas las páginas la usan con @extends('layouts.app').
    @author  Jeferson Javier Tuqueres Quishpe
    @date    02/12/2026
    @version 1.0
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Gestor de tareas') - Bunglebuild S.L.</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #f2f2f2; color: #222; }
        header { background: #2f4858; color: #fff; padding: 12px 24px; display: flex; gap: 24px; align-items: center; }
        header a { color: #fff; text-decoration: none; }
        header h1 { font-size: 20px; margin: 0; }
        main { max-width: 1000px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #e8edf0; }
        .boton { display: inline-block; background: #2f4858; color: #fff; padding: 8px 14px; border: none;
                 border-radius: 4px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .boton.gris { background: #888; }
        .mensaje { background: #d9f2d9; padding: 10px; border-radius: 4px; margin-bottom: 16px; }
        .error { color: #c00; font-size: 13px; }
        .campo { margin-bottom: 14px; }
        .campo label { display: block; font-weight: bold; margin-bottom: 4px; }
        .campo input, .campo select, .campo textarea { width: 100%; padding: 6px; border: 1px solid #aaa; border-radius: 4px; }
        .campo.con-error input, .campo.con-error select, .campo.con-error textarea { border-color: #c00; }
        .fila { display: flex; gap: 16px; }
        .fila .campo { flex: 1; }
        .paginacion { margin-top: 16px; display: flex; gap: 8px; align-items: center; }
        dl { display: grid; grid-template-columns: 220px 1fr; gap: 8px; }
        dt { font-weight: bold; }
    </style>
</head>
<body>
    <header>
        <h1>Bunglebuild S.L.</h1>
        <a href="{{ route('tareas.index') }}">Lista de tareas</a>
        <a href="{{ route('tareas.create') }}">Nueva tarea</a>
    </header>

    <main>
        {{-- Mensaje de éxito que viene de la sesión --}}
        @if (session('mensaje'))
            <div class="mensaje">{{ session('mensaje') }}</div>
        @endif

        @yield('contenido')
    </main>
</body>
</html>
