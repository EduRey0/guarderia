<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guardería</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Guardería</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/abonos/create') }}">Abonos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/alergias/create') }}">Alergias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/baja_ninios/create') }}">Baja de niños</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/centro_educativo/create') }}">Centros Educativos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/familiares/create') }}">Familiares</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/ingredientes/create') }}">Ingredientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/menus/create') }}">Menús</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="{{ url('/ninios/create') }}">Niños</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/parentescos/create') }}">Parentescos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/personas/create') }}">Personas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/platos/create') }}">Platos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/registro_comidas/create') }}">Registros de Comidas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/registro_cuentas/create') }}">Registros de Cuentas</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>