<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-M">
    <title>Mi Maqueta</title>
</head>
<body style="font-family: sans-serif; padding: 2rem;">

    <h1>Mis Componentes</h1>
    <hr>
    <h3>Componente 1: Alert (Ya funciona)</h3>
    <x-alert type="success" message="¡Componente de alerta funcionando!" />

    <hr style="margin-top: 2rem;">

    <h3>Componente 2: ProfileCard (Ya funciona)</h3>
    <x-profile-card name="Juan Pérez" image-url="https://via.placeholder.com/300x200">
        <p>Desarrollador Web con 5 años de experiencia.</p>
        <a href="#">Ver perfil completo</a>
    </x-profile-card>

    <hr style="margin-top: 2rem;">

    <h3>Componente 3: Button</h3>

    <x-button href="/dashboard" type="primary">
        Ir al Dashboard
    </x-button>
    <x-button href="/logout" type="secondary">
        Cerrar Sesión
    </x-button>
    </body>
</html>
