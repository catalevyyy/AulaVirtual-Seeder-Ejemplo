@extends('layouts.app')

@section('title', 'Crear Nueva Reserva')

@section('content')

    <style>
        /* Estilos de formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="date"], input[type="time"], select { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="date"]:focus, input[type="time"]:focus, select:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: var(--color-accent); color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; }
        .btn-submit:hover { background-color: #e03370; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Crear Nueva Reserva</h1>

    <div class="form-wrapper">
        <form action="{{ route('reservas.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="docente_id">Docente:</label>
                <select id="docente_id" name="docente_id" required>
                    <option value="" disabled selected>Seleccione un Docente</option>
                    {{-- $docentes viene del controlador. Si está vacío, puede haber un error si no se ha creado un Docente previamente --}}
                    @foreach ($docentes as $docente)
                        <option value="{{ $docente->id }}" {{ old('docente_id') == $docente->id ? 'selected' : '' }}>
                            {{ $docente->nombre }} {{ $docente->apellido }}
                        </option>
                    @endforeach
                </select>
                @error('docente_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="aula_id">Aula a Reservar:</label>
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
                <label for="materia_id">Materia:</label>
                <select id="materia_id" name="materia_id" required>
                    <option value="" disabled selected>Seleccione una Materia</option>
                    {{-- $materias viene del controlador --}}
                    @foreach ($materias as $materia)
                        <option value="{{ $materia->id }}" {{ old('materia_id') == $materia->id ? 'selected' : '' }}>
                            {{ $materia->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('materia_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>
            
            <div class="form-group">
                <label for="fecha">Fecha de la Reserva:</label>
                <input type="date" id="fecha" name="fecha" value="{{ old('fecha') }}" required min="{{ date('Y-m-d') }}">
                @error('fecha') <p class="error-message">{{ $message }}</p> @enderror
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

            <input type="hidden" name="estado" value="pendiente">
            
            <button type="submit" class="btn-submit">Solicitar Reserva</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('reservas.index') }}" class="btn-back">← Volver al Listado</a>
    </p>
@endsection