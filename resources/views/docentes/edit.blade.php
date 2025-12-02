@extends('layouts.app')

@section('title', 'Editar Docente: ' . $docente->nombre . ' ' . $docente->apellido)

@section('content')

    <style>
        /* Estilos generales del formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="text"]:focus, input[type="email"]:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: #007bff; /* Color para edición */ color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; margin-top: 10px;}
        .btn-submit:hover { background-color: #0056b3; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Editar Docente: {{ $docente->nombre }} {{ $docente->apellido }}</h1>

    <div class="form-wrapper">
        <form action="{{ route('docentes.update', $docente) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $docente->nombre) }}" required>
                @error('nombre') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" value="{{ old('apellido', $docente->apellido) }}" required>
                @error('apellido') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email', $docente->email) }}" required>
                @error('email') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono (Opcional):</label>
                <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $docente->telefono) }}">
                @error('telefono') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('docentes.index') }}" class="btn-back">← Volver al Listado</a>
    </p>
@endsection