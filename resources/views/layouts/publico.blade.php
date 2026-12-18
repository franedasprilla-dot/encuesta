<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('titulo', 'Cuestionario')</title>
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}?v=1">
</head>
<body class="publico">
<div class="contenedor">
    @yield('contenido')
</div>
<script src="{{ asset('assets/app.js') }}?v=1"></script>
</body>
</html>
