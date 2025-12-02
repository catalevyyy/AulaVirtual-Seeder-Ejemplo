@extends('layouts.app')

@section('title', 'Registrar Evento de Foco')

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

    <h1 style="text-align: center;">Registrar Evento de Foco</h1>

    <div class="form-wrapper">
        <form action="{{ route('historial_focos.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="foco_id">Foco Afectado:</label>
                <select id="foco_id" name="foco_id" required>
                    <option value="" disabled selected>Seleccione un Foco</option>
                    {{-- $focos viene del controlador. Asegúrate de tener focos creados primero. --}}
                    @foreach ($focos as $foco)
                        <option value="{{ $foco->id }}" {{ old('foco_id') == $foco->id ? 'selected' : '' }}>
                            ID: {{ $foco->id }} (Serie: {{ $foco->numeroSerie }}, Marca: {{ $foco->marca }})
                        </option>
                    @endforeach
                </select>
                @error('foco_id') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="fecha">Fecha del Evento:</label>
                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" required>
                @error('fecha') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="hora">Hora del Evento:</label>
                <input type="time" id="hora" name="hora" value="{{ old('hora', date('H:i')) }}" step="1" required>
                @error('hora') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="estado">Estado Registrado:</label>
                <select id="estado" name="estado" required>
                    <option value="encendido" {{ old('estado') == 'encendido' ? 'selected' : '' }}>Encendido</option>
                    <option value="apagado" {{ old('estado') == 'apagado' ? 'selected' : '' }}>Apagado</option>
                </select>
                @error('estado') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label for="duracionMinutos">Duración del Estado (Minutos, opcional):</label>
                <input type="number" id="duracionMinutos" name="duracionMinutos" value="{{ old('duracionMinutos') }}" min="0">
                @error('duracionMinutos') <p class="error-message">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-submit">Guardar Historial</button>
        </form>
    </div>

    <p style="text-align: center;">
        <a href="{{ route('historial_focos.index') }}" class="btn-back">← Volver al Historial</a>
    </p>
@endsection