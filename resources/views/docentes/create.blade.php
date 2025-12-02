@extends('layouts.app')

@section('title', 'Crear Nuevo Docente')

@section('content')

<div class="container mt-4">
    <h1 class="mb-4 text-center">Registrar Nuevo Docente</h1>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('docentes.store') }}" method="POST">
        @csrf  

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre:</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
            @error('nombre')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="apellido" class="form-label">Apellido:</label>
            <input type="text" name="apellido" id="apellido" class="form-control" value="{{ old('apellido') }}" required>
            @error('apellido')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="dni" class="form-label">DNI:</label>
            <input type="number" name="dni" id="dni" class="form-control" value="{{ old('dni') }}" required>
            @error('dni')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="materia_id" class="form-label">Materia Principal a Cargo:</label>
            <select name="materia_id" id="materia_id" class="form-select" required>
                <option value="">Seleccione una Materia</option>
                @foreach($materias as $materia)
                    <option value="{{ $materia->id }}" {{ old('materia_id') == $materia->id ? 'selected' : '' }}>
                        {{ $materia->nombre }}
                    </option>
                @endforeach
            </select>
            @error('materia_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('docentes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>

@endsection
