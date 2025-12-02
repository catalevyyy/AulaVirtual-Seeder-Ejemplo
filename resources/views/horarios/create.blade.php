@extends('layouts.app')

@section('title', 'Crear Nuevo Horario')

@section('content')

    <style>
        /* Estilos de formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="text"], input[type="time"], select { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="text"]:focus, input[type="time"]:focus, select:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: var(--color-accent); color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; }
        .btn-submit:hover { background-color: #e03370; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Crear Nuevo Horario</h1>

    <div class="form-wrapper">
        <form action="{{ route('horarios.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="dia">Día de la Semana:</label>
                <select id="dia" name="dia" required>
                    <option value="" disabled selected>Seleccione un día</option>
                    @php
                        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
                    @endphp
                    @foreach ($dias as $dia)
                        <option value="{{ $dia }}" {{ old('dia') == $dia ? 'selected' : '' }}>{{ $dia }}</option>
                    @endforeach
                </select>
                @error('dia') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="periodo">Periodo (Ej: 1er Cuatrimestre):</label>
                <input type="text" id="periodo" name="periodo" value="{{ old('periodo') }}" required>
                @error('periodo') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="turno">Turno:</label>
                <select id="turno" name="turno" required>
                    <option value="" disabled selected>Seleccione un turno</option>
                    <option value="Mañana" {{ old('turno') == 'Mañana' ? 'selected' : '' }}>Mañana</option>
                    <option value="Tarde" {{ old('turno') == 'Tarde' ? 'selected' : '' }}>Tarde</option>
                    <option value="Noche" {{ old('turno') == 'Noche' ? 'selected' : '' }}>Noche</option>
                </select>
                @error('turno') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="horaInicio">Hora de Inicio:</label>
                <input type="time" id="horaInicio" name="horaInicio" value="{{ old('horaInicio') }}" required>
                @error('horaInicio') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="horaFin">Hora de Fin:</label>
                <input type="time" id="horaFin" name="horaFin" value="{{ old('horaFin') }}" required>
                @error('horaFin') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Horario</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('horarios.index') }}" class="btn-back">← Volver al Listado</a>
    </p>
@endsection