{{--
    Campos del formulario de una tarea.
    Lo separo en este archivo para usarlo en "añadir" y luego en "modificar".
    Si hay errores, old() recupera lo que escribió el usuario.
    @author  Jeferson Javier Tuqueres Quishpe
    @date    02/12/2026
    @version 1.0
--}}
@php
    // Si estoy modificando, $tarea tiene datos. Si estoy añadiendo, está vacía.
    $tarea = $tarea ?? null;
    $fecha = $tarea?->fecha_realizacion?->format('d/m/Y');
@endphp

<div class="fila">
    <div class="campo @error('nif_cif') con-error @enderror">
        <label for="nif_cif">NIF / CIF *</label>
        <input type="text" id="nif_cif" name="nif_cif" value="{{ old('nif_cif', $tarea?->nif_cif) }}">
        @error('nif_cif') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo @error('persona_contacto') con-error @enderror">
        <label for="persona_contacto">Persona de contacto *</label>
        <input type="text" id="persona_contacto" name="persona_contacto" value="{{ old('persona_contacto', $tarea?->persona_contacto) }}">
        @error('persona_contacto') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="fila">
    <div class="campo @error('telefono') con-error @enderror">
        <label for="telefono">Teléfono *</label>
        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $tarea?->telefono) }}">
        @error('telefono') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo @error('email') con-error @enderror">
        <label for="email">Correo electrónico *</label>
        <input type="text" id="email" name="email" value="{{ old('email', $tarea?->email) }}">
        @error('email') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="campo @error('descripcion') con-error @enderror">
    <label for="descripcion">Descripción *</label>
    <textarea id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $tarea?->descripcion) }}</textarea>
    @error('descripcion') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="campo @error('direccion') con-error @enderror">
    <label for="direccion">Dirección</label>
    <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $tarea?->direccion) }}">
    @error('direccion') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="fila">
    <div class="campo @error('poblacion') con-error @enderror">
        <label for="poblacion">Población</label>
        <input type="text" id="poblacion" name="poblacion" value="{{ old('poblacion', $tarea?->poblacion) }}">
        @error('poblacion') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo @error('codigo_postal') con-error @enderror">
        <label for="codigo_postal">Código postal</label>
        <input type="text" id="codigo_postal" name="codigo_postal" value="{{ old('codigo_postal', $tarea?->codigo_postal) }}">
        @error('codigo_postal') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo @error('provincia') con-error @enderror">
        <label for="provincia">Provincia *</label>
        <select id="provincia" name="provincia">
            <option value="">-- Elige --</option>
            @foreach (config('bunglebuild.provincias') as $codigo => $nombre)
                <option value="{{ $codigo }}" @selected((string) old('provincia', $tarea?->provincia) === (string) $codigo)>
                    {{ $nombre }}
                </option>
            @endforeach
        </select>
        @error('provincia') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="fila">
    <div class="campo @error('operario') con-error @enderror">
        <label for="operario">Operario encargado *</label>
        <select id="operario" name="operario">
            <option value="">-- Elige --</option>
            @foreach (config('bunglebuild.operarios') as $operario)
                <option value="{{ $operario }}" @selected(old('operario', $tarea?->operario) === $operario)>{{ $operario }}</option>
            @endforeach
        </select>
        @error('operario') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo @error('estado') con-error @enderror">
        <label for="estado">Estado *</label>
        <select id="estado" name="estado">
            @foreach (config('bunglebuild.estados') as $codigo => $nombre)
                <option value="{{ $codigo }}" @selected(old('estado', $tarea?->estado ?? 'P') === $codigo)>{{ $nombre }}</option>
            @endforeach
        </select>
        @error('estado') <span class="error">{{ $message }}</span> @enderror
    </div>
    <div class="campo @error('fecha_realizacion') con-error @enderror">
        <label for="fecha_realizacion">Fecha de realización * (dd/mm/aaaa)</label>
        <input type="text" id="fecha_realizacion" name="fecha_realizacion" value="{{ old('fecha_realizacion', $fecha) }}">
        @error('fecha_realizacion') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>

<div class="campo">
    <label for="anotaciones_anteriores">Anotaciones anteriores</label>
    <textarea id="anotaciones_anteriores" name="anotaciones_anteriores" rows="3">{{ old('anotaciones_anteriores', $tarea?->anotaciones_anteriores) }}</textarea>
</div>
