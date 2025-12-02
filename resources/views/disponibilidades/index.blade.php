@extends('layouts.app')

@section('title', 'Disponibilidad de Docentes')

@section('content')
    {{-- (Mismo código de estilos) --}}
    <style>
        /* Estilos generales */
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        h1 { color: var(--color-text); font-size: 2rem; margin: 0; }
        .btn-create { background-color: var(--color-accent); color: var(--color-dark); padding: 10px 18px; border-radius: 5px; text-decoration: none; font-weight: bold; transition: background-color 0.2s; }
        .btn-create:hover { background-color: var(--color-accent-hover); }

        /* Estilos de la tabla */
        .table-wrapper { background-color: var(--color-card); padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .data-table th, .data-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #333; color: var(--color-light-gray); }
        .data-table th { background-color: #333; color: var(--color-text); font-weight: bold; }
        .data-table tr:hover { background-color: #2a2a2a; }

        /* Estilos de Acciones */
        .actions-column { width: 1%; white-space: nowrap; }
        .btn-action { padding: 8px 12px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; transition: background-color 0.2s; text-decoration: none; display: inline-block; margin-right: 5px;}
        .btn-edit { background-color: #007bff; color: white; }
        .btn-edit:hover { background-color: #0056b3; }
        .btn-delete { background-color: #dc3545; color: white; }
        .btn-delete:hover { background-color: #c82333; }

        /* Mensajes */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; font-weight: bold; }
        .alert-success { background-color: #4CAF50; color: white; }
        .alert-error { background-color: #f44336; color: white; }
    </style>

    <div class="container">
        <div class="header">
            <h1>Disponibilidad de Docentes</h1>
            <a href="{{ route('disponibilidades.create') }}" class="btn-create">Añadir Bloque de Disponibilidad</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Docente</th>
                        <th>Día</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th class="actions-column">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($disponibilidades as $disponibilidad)
                        <tr>
                            <td>{{ $disponibilidad->id }}</td>
                            <td>{{ $disponibilidad->docente->nombre ?? 'N/A' }} {{ $disponibilidad->docente->apellido ?? '' }}</td>
                            <td>{{ $disponibilidad->dia }}</td>
                            <td>{{ \Carbon\Carbon::parse($disponibilidad->horaInicio)->format('H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($disponibilidad->horaFin)->format('H:i') }}</td>
                            <td class="actions-column">
                                {{-- BOTÓN DE EDITAR AÑADIDO Y ACTIVADO --}}
                                <a href="{{ route('disponibilidades.edit', $disponibilidad) }}" class="btn-action btn-edit">Editar</a>
                                
                                {{-- BOTÓN DE ELIMINAR --}}
                                <form action="{{ route('disponibilidades.destroy', $disponibilidad) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de que desea eliminar esta disponibilidad?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection