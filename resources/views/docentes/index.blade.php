@extends('layouts.app')

@section('title', 'Gestión de Docentes')

@section('content')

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
            <h1>Listado de Docentes</h1>
            <a href="{{ route('docentes.create') }}" class="btn-create">Registrar Nuevo Docente</a>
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
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>DNI</th>
                        <th>Materia Asignada</th>
                        <th class="actions-column">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($docentes as $docente)
                        <tr>
                            <td>{{ $docente->id }}</td>
                            <td>{{ $docente->nombre }}</td>
                            <td>{{ $docente->apellido }}</td>
                            <td>{{ $docente->dni }}</td>
                            
                            {{-- LA CORRECCIÓN CLAVE: Usamos la relación 'materia' del modelo Docente --}}
                            <td>{{ $docente->materia->nombre ?? 'N/A' }}</td>
                            
                            <td class="actions-column">
                                <a href="{{ route('docentes.edit', $docente) }}" class="btn-action btn-edit">Editar</a>
                                
                                <form action="{{ route('docentes.destroy', $docente) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de que desea eliminar a este docente?');">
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
        
        {{-- Nota: El error Undefined variable $materias no afectaba a esta tabla, pero la variable es útil si necesitas un filtro o listado de todas las materias. --}}
        
    </div>
@endsection