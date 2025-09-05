<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cumplimiento')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-image: url('{{ asset('images/fondo.png')  }}');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
        }

        .navbar-dark.bg-dark {
            background-color: #0C534C !important;
        }

    </style>
    @yield('styles')
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('cumplimiento.create') }}">
            <img src="{{ asset('images/cgm.png') }}" alt="cgm" style="height: 40px;">
        </a>
        <a class="nav-link text-white" href="{{ route('cumplimiento.index') }}">Inteligencia Comercial</a>
    </div>
</nav>
<div class="container">@yield('content')</div>

<footer class="text-center text-white py-3" style="background-color: #0C534C; position: fixed; bottom: 0; width: 100%;">
    © Inteligencia Comercial - CGM Rental | Todos los derechos reservados 2025
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
