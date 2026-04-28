<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guardería</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #0d6efd, #0b5ed7);
            padding-top: 20px;
            color: white;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        /* 🔥 Hover PRO */
        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
            transform: scale(1.05);
            padding-left: 25px;
        }

        /* Contenido */
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        /* Card look */
        .content-box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        /* Scroll sidebar */
        .sidebar {
            overflow-y: auto;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Guardería</h4>

        <a href="{{ url('/abonos') }}">💰 Abonos</a>
        <a href="{{ url('/alergias') }}">🤧 Alergias</a>
        <a href="{{ url('/baja_ninios') }}">📉 Baja de niños</a>
        <a href="{{ url('/centro_educativo') }}">🏫 Centros Educativos</a>
        <a href="{{ url('/familiares') }}">👨‍👩‍👧 Familiares</a>
        <a href="{{ url('/ingredientes') }}">🥦 Ingredientes</a>
        <a href="{{ url('/menus') }}">📋 Menús</a>
        <a href="{{ url('/ninios') }}">🧒 Niños</a>
        <a href="{{ url('/parentescos') }}">🔗 Parentescos</a>
        <a href="{{ url('/personas') }}">👤 Personas</a>
        <a href="{{ url('/platos') }}">🍽️ Platos</a>
        <a href="{{ url('/registro_comidas') }}">🍛 Reg. Comidas</a>
        <a href="{{ url('/registro_cuentas') }}">📊 Reg. Cuentas</a>
    </div>

    <!-- Contenido -->
    <div class="main-content">
        <div class="content-box">
            @yield('content')
        </div>
    </div>

</body>
</html>