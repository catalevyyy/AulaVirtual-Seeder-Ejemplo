@extends('layouts.app')

@section('title', 'Editar Historial Foco ID: ' . $historialFoco->id)

@section('content')

    <style>
        /* Estilos generales del formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="date"], input[type="time"], input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="date"]:focus, input[type="time"]:focus, input[type="number"]:focus, select:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: #007bff; /* Color para edición */ color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; margin-top: 10px;}
        .btn-submit:hover { background-color: #0056b3; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Editar Historial de Foco ID: {{ $historialFoco->id }}</h1>

    <div class="form-wrapper">
        <form action="{{ route('historial_focos.update', $historialFoco) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="foco_id">Foco (Número de Serie):</label>
                <select id="foco_id" name="foco_id" required>
                    @foreach ($focos as $foco)
                        <option value="{{ $foco->id }}" {{ old('foco_id', $historialFoco->foco_id) == $foco->id ? 'selected' : '' }}>
                            {{ $foco->numeroSerie }} (Aula: {{ $foco->aula->nombre ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
                @error('foco_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="fecha">Fecha:</label>
                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $historialFoco->fecha) }}" required>
                @error('fecha') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="hora">Hora:</label>
                <input type="time" id="hora" name="hora" value="{{ old('hora', $historialFoco->hora) }}" required>
                @error('hora') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="estado">Estado del Evento:</label>
                <select id="estado" name="estado" required>
                    <option value="encendido" {{ old('estado', $historialFoco->estado) == 'encendido' ? 'selected' : '' }}>Encendido</option>
                    <option value="apagado" {{ old('estado', $historialFoco->estado) == 'apagado' ? 'selected' : '' }}>Apagado</option>
                </select>
                @error('estado') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="duracionMinutos">Duración (Minutos, Opcional):</label>
                <input type="number" id="duracionMinutos" name="duracionMinutos" value="{{ old('duracionMinutos', $historialFoco->duracionMinutos) }}" min="1">
                @error('duracionMinutos') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('historial_focos.index') }}" class="btn-back">← Volver al Listado</a>
    </p>
@endsection