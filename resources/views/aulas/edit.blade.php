@extends('layouts.app')

@section('title', 'Editar Aula: ' . $aula->nombre)

@section('content')

    <style>
        /* Estilos generales del formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="text"], input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="text"]:focus, input[type="number"]:focus, select:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: #007bff; /* Color para edición */ color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; margin-top: 10px;}
        .btn-submit:hover { background-color: #0056b3; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Editar Aula: {{ $aula->nombre }}</h1>

    <div class="form-wrapper">
        {{-- Formulario que apunta a la función UPDATE y usa el método PUT --}}
        <form action="{{ route('aulas.update', $aula) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nombre">Nombre del Aula:</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $aula->nombre) }}" required>
                @error('nombre') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="ubicacion">Ubicación:</label>
                <input type="text" id="ubicacion" name="ubicacion" value="{{ old('ubicacion', $aula->ubicacion) }}" required>
                @error('ubicacion') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="capacidad">Capacidad:</label>
                <input type="number" id="capacidad" name="capacidad" value="{{ old('capacidad', $aula->capacidad) }}" required min="1">
                @error('capacidad') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="tipo">Tipo:</label>
                <select id="tipo" name="tipo" required>
                    <option value="teorica" {{ old('tipo', $aula->tipo) == 'teorica' ? 'selected' : '' }}>Teórica</option>
                    <option value="laboratorio" {{ old('tipo', $aula->tipo) == 'laboratorio' ? 'selected' : '' }}>Laboratorio</option>
                </select>
                @error('tipo') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="estado">Estado:</label>
                <select id="estado" name="estado" required>
                    <option value="disponible" {{ old('estado', $aula->estado) == 'disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="ocupada" {{ old('estado', $aula->estado) == 'ocupada' ? 'selected' : '' }}>Ocupada</option>
                    <option value="mantenimiento" {{ old('estado', $aula->estado) == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                </select>
                @error('estado') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('aulas.index') }}" class="btn-back">← Volver al Listado</a>
    </p>
@endsection