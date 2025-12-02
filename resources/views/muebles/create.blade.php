@extends('layouts.app')

@section('title', 'Registrar Mueble o Equipamiento')

@section('content')

    <style>
        /* Estilos de formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="text"], input[type="number"], select, textarea { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="text"]:focus, input[type="number"]:focus, select:focus, textarea:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: var(--color-accent); color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; }
        .btn-submit:hover { background-color: #e03370; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Registrar Mueble o Equipamiento</h1>

    <div class="form-wrapper">
        <form action="{{ route('muebles.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="aula_id">Asignar a Aula:</label>
                <select id="aula_id" name="aula_id" required>
                    <option value="" disabled selected>Seleccione un Aula</option>
                    {{-- $aulas viene del controlador --}}
                    @foreach ($aulas as $aula)
                        <option value="{{ $aula->id }}" {{ old('aula_id') == $aula->id ? 'selected' : '' }}>
                            {{ $aula->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('aula_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="tipo">Tipo de Mueble/Equipamiento (Ej: Silla, Escritorio, Proyector):</label>
                <input type="text" id="tipo" name="tipo" value="{{ old('tipo') }}" required>
                @error('tipo') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción (Modelo, Material, etc.):</label>
                <textarea id="descripcion" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                @error('descripcion') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad:</label>
                <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', 1) }}" required min="1">
                @error('cantidad') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Mueble</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('muebles.index') }}" class="btn-back">← Volver al Listado</a>
    </p>
@endsection