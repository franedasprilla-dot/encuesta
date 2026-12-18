<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar · Gestión de la Investigación Doctoral</title>
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}?v=1">
</head>
<body>
<div class="login">
    <form class="caja" method="post" action="/login">
        @csrf
        <div class="marca" style="color:var(--tinta);border-color:var(--linea)">
            <div class="logo">EVN</div>
            <div><b>Gestión de la Investigación Doctoral</b><span class="suave">Educación patrimonial, museos y juventud de Buenaventura</span></div>
        </div>
        @include('partials.mensajes')
        <div class="campo"><label for="usuario">Usuario</label><input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}" autofocus required autocomplete="username"></div>
        <div class="campo"><label for="password">Contraseña</label><input type="password" id="password" name="password" required autocomplete="current-password"></div>
        <label class="check"><input type="checkbox" name="recordar" value="1"> Mantener la sesión iniciada</label>
        <button style="width:100%;justify-content:center;margin-top:.8rem">Ingresar</button>
    </form>
</div>
</body>
</html>
