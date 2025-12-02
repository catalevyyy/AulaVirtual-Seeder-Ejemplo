@extends('layouts.app')

@section('title', 'Editar Mueble/Equipo: ' . $mueble->tipo)

@section('content')

    <style>
        /* Estilos generales del formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="text"], input[type="number"], select, textarea { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="text"]:focus, input[type="number"]:focus, select:focus, textarea:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: #007bff; /* Color para edición */ color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; margin-top: 10px;}
        .btn-submit:hover { background-color: #0056b3; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Editar Mueble/Equipo ID: {{ $mueble->id }}</h1>

    <div class="form-wrapper">
        <form action="{{ route('muebles.update', $mueble) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="aula_id">Aula Asignada:</label>
                <select id="aula_id" name="aula_id" required>
                    @foreach ($aulas as $aula)
                        <option value="{{ $aula->id }}" {{ old('aula_id', $mueble->aula_id) == $aula->id ? 'selected' : '' }}>
                            {{ $aula->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('aula_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="tipo">Tipo (Ej: Silla, Escritorio, Proyector):</label>
                <input type="text" id="tipo" name="tipo" value="{{ old('tipo', $mueble->tipo) }}" required>
                @error('tipo') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción (Opcional):</label>
                <textarea id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $mueble->descripcion) }}</textarea>
                @error('descripcion') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', $mueble->cantidad) }}" required min="1">
                @error('cantidad') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="estadoConservacion">Estado de Conservación:</label>
                <select id="estadoConservacion" name="estadoConservacion" required>
                    <option value="bueno" {{ old('estadoConservacion', $mueble->estadoConservacion) == 'bueno' ? 'selected' : '' }}>Bueno</option>
                    <option value="regular" {{ old('estadoConservacion', $mueble->estadoConservacion) == 'regular' ? 'selected' : '' }}>Regular</option>
                    <option value="malo" {{ old('estadoConservacion', $mueble->estadoConservacion) == 'malo' ? 'selected' : '' }}>Malo</option>
                </select>
                @error('estadoConservacion') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('muebles.index') }}" class="btn-back">← Volver al Listado</a>
    </p>
@endsection