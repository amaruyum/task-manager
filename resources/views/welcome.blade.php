<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h1>Task Manager</h1>
                <p class="lead">Gestión de tareas con roles y permisos</p>
                <hr>
                <a href="{{ route('login') }}" class="btn btn-primary me-2">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="btn btn-outline-primary">Registrarse</a>
            </div>
        </div>
    </div>
</body>
</html>