<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    {{-- (Head y estilos, sin cambios aquí) --}}
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- ... otros meta tags ... --}}
    <title>Smart Campus Management</title>
    <style>
        /* Agregando estilos para el menú lateral (ejemplo básico) */
        :root {
            --color-primary: #121212;
            --color-card: #1e1e1e;
            --color-text: #e0e0e0;
            --color-light-gray: #a0a0a0;
            --color-accent: #00bcd4; /* Azul cian */
            --color-accent-hover: #0097a7;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--color-primary);
            color: var(--color-text);
            margin: 0;
            display: flex;
        }
        
        /* Estilos del Sidebar */
        .sidebar {
            width: 250px;
            background-color: #1a1a1a;
            color: white;
            padding: 20px 0;
            height: 100vh;
            position: fixed;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.5);
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            color: var(--color-accent);
            padding: 0 15px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar li a {
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            color: var(--color-text);
            transition: background-color 0.2s, color 0.2s;
            border-left: 3px solid transparent;
            margin-bottom: 5px;
        }

        .sidebar li a:hover, .sidebar li a.active {
            background-color: var(--color-card);
            color: var(--color-accent);
            border-left: 3px solid var(--color-accent);
        }

        /* Contenido principal */
        .main-content {
            margin-left: 250px; /* Dejar espacio para el sidebar */
            padding: 20px;
            width: calc(100% - 250px);
        }
        
        /* Contenedor general */
        .container { 
            max-width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        /* ... otros estilos genéricos para botones y tablas (mantener los previos) ... */

        .section-title {
            color: var(--color-light-gray);
            font-size: 0.9rem;
            text-transform: uppercase;
            padding: 15px 20px 5px;
            font-weight: bold;
            border-top: 1px solid #333;
            margin-top: 10px;
        }
    </style>
    
</head>
<body>
    {{-- Sidebar/Menú de Navegación --}}
    <div class="sidebar">
        <h2>Smart Campus</h2>
        <ul>
            {{-- SECCIÓN CENTRAL --}}
            <li><a href="/" class="section-title">Inicio/Dashboard</a></li>
            
            <li class="section-title">Gestión Académica</li>
            <li><a href="{{ route('aulas.index') }}">Aulas</a></li>
            <li><a href="{{ route('docentes.index') }}">Docentes</a></li>
            <li><a href="{{ route('materias.index') }}">Materias</a></li>
            <li><a href="{{ route('horarios.index') }}">Horarios Base</a></li>
            <li><a href="{{ route('reservas.index') }}">Reservas de Aula</a></li>

            <li class="section-title">Inventario y Equipos</li>
            <li><a href="{{ route('muebles.index') }}">Mobiliario y Equipos</a></li>
            <li><a href="{{ route('focos.index') }}">Focos Inteligentes</a></li>
            <li><a href="{{ route('aires_acondicionados.index') }}">Aires Acondicionados</a></li>
            <li><a href="{{ route('cortinas.index') }}">Cortinas Inteligentes</a></li>

            <li class="section-title">Informes y Logs</li>
            <li><a href="{{ route('disponibilidades.index') }}">Disponibilidad Docente</a></li>
            <li><a href="{{ route('historial_focos.index') }}">Historial de Focos</a></li>
            <li><a href="{{ route('historial_uso_aires_acondicionados.index') }}">Historial de AC</a></li>

            {{-- Aquí puedes añadir el enlace de Logout si estás usando autenticación Laravel --}}
            {{-- <li class="section-title">Usuario</li>
            <li>
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Cerrar Sesión
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li> --}}
        </ul>
    </div>

    <div class="main-content">
        {{-- Contenido de la página se inyecta aquí --}}
        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>