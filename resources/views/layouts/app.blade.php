<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Guardería Feliz</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(135deg, #FFE5EC, #E0F7FA);
            font-family: 'Nunito', sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .login-title {
            font-weight: 700;
            color: #444;
            text-align: center;
            margin-bottom: 10px;
        }

        .login-subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
        }

        .btn-primary {
            background-color: #FF8FAB;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #FB6F92;
        }

        .logo {
            width: 70px;
            display: block;
            margin: 0 auto 15px;
        }

        .footer-text {
            text-align: center;
            font-size: 13px;
            color: #aaa;
            margin-top: 15px;
        }
    </style>
</head>

<body>
<div id="app">
    <main class="login-container">
        <div class="login-card">

            <!-- Logo -->

            <h3 class="login-title">Bienvenido</h3>
            <p class="login-subtitle">Sistema de Control de Guardería</p>

            @yield('content')

            <p class="footer-text">Cuidamos lo que más amas ❤️</p>
        </div>
    </main>
</div>
</body>
</html>