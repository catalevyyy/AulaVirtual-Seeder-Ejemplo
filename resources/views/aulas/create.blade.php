@extends('layouts.app')

@section('title', 'Crear Nueva Aula')

@section('content')

    <style>
        /* Estilos (omitidos para ser concisos, usa los estilos previos) */
        .form-container { max-width: 600px; margin: 40px auto; padding: 25px; background-color: var(--color-card); border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); }
        h1 { color: var(--color-text); font-size: 1.8rem; margin-bottom: 25px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        .form-container input[type="text"], .form-container select { width: 100%; padding: 10px; border: 1px solid #444; border-radius: 4px; background-color: #333; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        .btn-submit { background-color: var(--color-accent); color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; transition: color 0.2s; }
        .error-message { color: #ff6b6b; font-size: 0.9em; margin-top: 5px; }
    </style>

    <div class="form-container">
        <h1>Registrar Nueva Aula</h1>

        <form action="{{ route('aulas.store') }}" method="POST">
            @csrf  

            <div class="form-group">
                <label for="nombre">Nombre del Aula:</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required>
                @error('nombre')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="ubicacion">Ubicación (Opcional - Ej: Piso 1):</label>
                <input type="text" name="ubicacion" id="ubicacion" value="{{ old('ubicacion') }}">
                @error('ubicacion')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="estado">Estado Actual:</label>
                <select name="estado" id="estado" required>
                    <option value="">Seleccione el estado</option>
                    <option value="Disponible" {{ old('estado') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="Ocupada" {{ old('estado') == 'Ocupada' ? 'selected' : '' }}>Ocupada</option>
                    <option value="Mantenimiento" {{ old('estado') == 'Mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                </select>
                @error('estado')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Aula</button>
        </form>

        <a href="{{ route('aulas.index') }}" class="btn-back">← Volver al Listado</a>
    </div>

@endsection