@extends('layouts.app')

@section('title', 'Registrar Uso de Aire Acondicionado')

@section('content')

    <style>
        /* Estilos de formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="date"], input[type="time"], input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="date"]:focus, input[type="time"]:focus, input[type="number"]:focus, select:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: var(--color-accent); color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; }
        .btn-submit:hover { background-color: #e03370; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Registrar Uso de Aire Acondicionado</h1>

    <div class="form-wrapper">
        <form action="{{ route('historial_uso_aires_acondicionados.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="aire_acondicionado_id">Aire Acondicionado:</label>
                <select id="aire_acondicionado_id" name="aire_acondicionado_id" required>
                    <option value="" disabled selected>Seleccione un Aire Acondicionado</option>
                    {{-- $aires viene del controlador. Asegúrate de tener aires creados primero. --}}
                    @foreach ($aires as $aire)
                        <option value="{{ $aire->id }}" {{ old('aire_acondicionado_id') == $aire->id ? 'selected' : '' }}>
                            ID: {{ $aire->id }} (Serie: {{ $aire->numeroSerie }}, Marca: {{ $aire->marca }})
                        </option>
                    @endforeach
                </select>
                @error('aire_acondicionado_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="fecha">Fecha de Uso:</label>
                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" required>
                @error('fecha') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="horaInicio">Hora de Inicio:</label>
                <input type="time" id="horaInicio" name="horaInicio" value="{{ old('horaInicio', date('H:i')) }}" required>
                @error('horaInicio') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="horaFin">Hora de Fin:</label>
                <input type="time" id="horaFin" name="horaFin" value="{{ old('horaFin', date('H:i')) }}" required>
                @error('horaFin') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="temperatura">Temperatura Registrada (ºC):</label>
                <input type="number" id="temperatura" name="temperatura" value="{{ old('temperatura') }}" required min="16" max="30">
                @error('temperatura') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Historial de Uso</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('historial_uso_aires_acondicionados.index') }}" class="btn-back">← Volver al Historial</a>
    </p>
@endsection