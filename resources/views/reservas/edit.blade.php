@extends('layouts.app')

@section('title', 'Editar Reserva ID: ' . $reserva->id)

@section('content')

    <style>
        /* Estilos generales del formulario (Mismo patrón CSS) */
        .form-wrapper { background-color: var(--color-card); padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4); max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: var(--color-light-gray); }
        input[type="date"], input[type="time"], select { width: 100%; padding: 10px; border: 1px solid #333; border-radius: 4px; background-color: #282828; color: var(--color-text); box-sizing: border-box; transition: border-color 0.2s; }
        input[type="date"]:focus, input[type="time"]:focus, select:focus { border-color: var(--color-accent); outline: none; }
        .btn-submit { background-color: #007bff; /* Color para edición */ color: var(--color-dark); padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; width: 100%; font-size: 1rem; margin-top: 10px;}
        .btn-submit:hover { background-color: #0056b3; }
        .btn-back { display: inline-block; margin-top: 15px; color: var(--color-light-gray); text-decoration: none; font-size: 0.9rem; transition: color 0.2s; }
        .btn-back:hover { color: var(--color-text); }
        .error-message { color: #F44336; font-size: 0.85rem; margin-top: 5px; }
    </style>

    <h1 style="text-align: center;">Editar Reserva ID: {{ $reserva->id }}</h1>

    <div class="form-wrapper">
        <form action="{{ route('reservas.update', $reserva) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="docente_id">Docente:</label>
                <select id="docente_id" name="docente_id" required>
                    @foreach ($docentes as $docente)
                        <option value="{{ $docente->id }}" {{ old('docente_id', $reserva->docente_id) == $docente->id ? 'selected' : '' }}>
                            {{ $docente->nombre }} {{ $docente->apellido }}
                        </option>
                    @endforeach
                </select>
                @error('docente_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="aula_id">Aula:</label>
                <select id="aula_id" name="aula_id" required>
                    @foreach ($aulas as $aula)
                        <option value="{{ $aula->id }}" {{ old('aula_id', $reserva->aula_id) == $aula->id ? 'selected' : '' }}>
                            {{ $aula->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('aula_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="materia_id">Materia:</label>
                <select id="materia_id" name="materia_id" required>
                    @foreach ($materias as $materia)
                        <option value="{{ $materia->id }}" {{ old('materia_id', $reserva->materia_id) == $materia->id ? 'selected' : '' }}>
                            {{ $materia->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('materia_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="fecha">Fecha:</label>
                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $reserva->fecha) }}" required>
                @error('fecha') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="horaInicio">Hora de Inicio:</label>
                <input type="time" id="horaInicio" name="horaInicio" value="{{ old('horaInicio', $reserva->horaInicio) }}" required>
                @error('horaInicio') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="horaFin">Hora de Fin:</label>
                <input type="time" id="horaFin" name="horaFin" value="{{ old('horaFin', $reserva->horaFin) }}" required>
                @error('horaFin') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="estado">Estado:</label>
                <select id="estado" name="estado" required>
                    <option value="pendiente" {{ old('estado', $reserva->estado) == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                    <option value="confirmada" {{ old('estado', $reserva->estado) == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                    <option value="cancelada" {{ old('estado', $reserva->estado) == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                    <option value="finalizada" {{ old('estado', $reserva->estado) == 'finalizada' ? 'selected' : '' }}>Finalizada</option>
                </select>
                @error('estado') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Cambios</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('reservas.index') }}" class="btn-back">← Volver al Listado</a>
    </p>
@endsection