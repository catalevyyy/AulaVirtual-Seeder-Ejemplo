@extends('layouts.app')

@section('title', 'Crear Nueva Materia')

@section('content')

    <style>
        /* Estilos básicos (Asegúrate de que tus estilos coincidan con layouts.app) */
        .form-container { max-width: 600px; margin: 40px auto; padding: 25px; background-color: var(--color-card); border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); }
        h1 { color: var(--color-text); font-size: 1.8rem; margin-bottom: 25px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="text"] { width: 100%; padding: 10px; border: 1px solid #444; border-radius: 4px; background-color: #333; color: var(--color-text); box-sizing: border-box; }
        .btn-submit { background-color: var(--color-accent); color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; width: 100%; }
        .error-message { color: #ff6b6b; font-size: 0.9em; margin-top: 5px; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; }
    </style>

    <div class="form-container">
        <h1>Registrar Nueva Materia</h1>

        <form action="{{ route('materias.store') }}" method="POST">
            @csrf  

            <div class="form-group">
                <label for="nombre">Nombre de la Materia:</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre') }}" required>
                @error('nombre')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="codigo">Código (Ej: MATE101):</label>
                <input type="text" name="codigo" id="codigo" value="{{ old('codigo') }}" required>
                @error('codigo')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción (Opcional):</label>
                <input type="text" name="descripcion" id="descripcion" value="{{ old('descripcion') }}">
                @error('descripcion')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Materia</button>
        </form>

        <a href="{{ route('materias.index') }}" class="btn-back">← Volver al Listado</a>
    </div>

@endsection