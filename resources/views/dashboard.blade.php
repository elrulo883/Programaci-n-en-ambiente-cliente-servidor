<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
        }
        .sidebar {
            width: 240px;
            background-color: #2c3e50;
            color: white;
            padding: 20px;
        }
        .sidebar h4 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .sidebar a {
            display: block;
            color: white;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 5px;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #34495e;
        }
        .content {
            flex-grow: 1;
            background-color: #ecf0f1;
            padding: 20px;
        }
        .banner {
            width: 100%;
            height: 250px;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        .banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .title {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
        }
        .subtitle {
            font-size: 1rem;
            color: #555;
        }
    </style>
</head>
<body>

    {{-- MENÚ LATERAL --}}
    <div class="sidebar">
        <h4>Dashboard Raul Andres</h4>
        <a href="/maqueta" class="{{ request()->is('maqueta') ? 'active' : '' }}">Inicio</a>
        <a href="/productos" class="{{ request()->is('productos') ? 'active' : '' }}">Productos</a>
        <a href="/clientes" class="{{ request()->is('clientes') ? 'active' : '' }}">Clientes</a>
        <a href="/reportes" class="{{ request()->is('reportes') ? 'active' : '' }}">Reportes</a>
        <a href="/configuracion" class="{{ request()->is('configuracion') ? 'active' : '' }}">Configuración</a>
    </div>

    {{-- CONTENIDO PRINCIPAL --}}
    <div class="content">

        {{-- Banner con imagen --}}
        <div class="banner">
            {{-- Puedes reemplazar esta URL o usar tu propia imagen en public/images/banner.jpg --}}
            <img src="{{ asset('images/Cabecera.jpg') }}" alt="Banner principal">
        </div>

        {{-- Contenido dinámico según la sección --}}
        <div class="container bg-white p-4 rounded shadow-sm">
            @if ($section == 'Inicio')
                <h1 class="title">Bienvenido al Panel</h1>
                <p class="subtitle">Este es el contenido de la pagina para demostracion de funcionalidad,
                    colocamos un banner del tecnm que contiene logos oficiales, Alumno: Valdez Rodriguez Raul Andres 
                    Ingenieria Informatica, 7B.
                </p>

            @elseif ($section == 'Productos')
                <h1 class="title">Gestión de Productos</h1>
                <p class="subtitle">Aquí puedes listar, crear o editar productos.</p>
                <ul>
                    <li>Producto 1</li>
                    <li>Producto 2</li>
                    <li>Producto 3</li>
                </ul>

            @elseif ($section == 'Clientes')
                <h1 class="title">Listado de Clientes</h1>
                <p class="subtitle">Sección para gestionar tus clientes registrados.</p>
                <ul>
                    <li>Cliente A</li>
                    <li>Cliente B</li>
                    <li>Cliente C</li>
                </ul>

            @elseif ($section == 'Reportes')
                <h1 class="title">Reportes del Sistema</h1>
                <p class="subtitle">Visualiza datos importantes de tu aplicación en gráficos o tablas.</p>
                <p>Ejemplo: Aquí podrías incluir un reporte de ventas o desempeño.</p>

            @elseif ($section == 'Configuración')
                <h1 class="title">Configuración del Sistema</h1>
                <p class="subtitle">Ajusta las opciones del panel, usuarios o apariencia.</p>
                <p>Ejemplo: cambiar el color del tema, idioma o contraseñas.</p>

            @else
                <h1 class="title">Sección no encontrada</h1>
                <p class="subtitle">La página solicitada no existe.</p>
            @endif
        </div>

    </div>

</body>
</html>