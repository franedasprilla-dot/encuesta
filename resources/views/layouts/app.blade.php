<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Panel') · Investigación Doctoral EVN</title>
    <link rel="stylesheet" href="{{ asset('assets/app.css') }}?v=1">
</head>
<body>
@php($r = request()->route()?->getName() ?? '')
<div class="app">
    <aside class="lateral">
        <div class="marca">
            <div class="logo">EVN</div>
            <div><b>Gestión de la Investigación Doctoral</b><span>Patrimonio · museos · juventud</span></div>
        </div>
        <ul class="menu">
            <li><a href="{{ route('panel') }}" class="{{ $r === 'panel' ? 'activo' : '' }}">▣ Panel general</a></li>
            <li class="grupo">1. Instrumento, validación y aplicación</li>
            <li><a href="{{ route('instrumento') }}" class="{{ str_starts_with($r, 'instrumento') ? 'activo' : '' }}">☰ Instrumento y escala</a></li>
            <li><a href="{{ route('validacion') }}" class="{{ str_starts_with($r, 'validacion') ? 'activo' : '' }}">✓ Método de validación</a></li>
            <li><a href="{{ route('aplicaciones') }}" class="{{ str_starts_with($r, 'aplicaciones') ? 'activo' : '' }}">➤ Procedimiento de aplicación</a></li>
            <li><a href="{{ route('participantes') }}" class="{{ str_starts_with($r, 'participantes') ? 'activo' : '' }}">◉ Participantes</a></li>
            <li><a href="{{ route('analisis') }}" class="{{ $r === 'analisis' ? 'activo' : '' }}">▤ Análisis psicométrico</a></li>
            <li class="grupo">2. Componente cualitativo</li>
            <li><a href="{{ route('guias') }}" class="{{ str_starts_with($r, 'guias') ? 'activo' : '' }}">❖ Guías cualitativas</a></li>
            <li><a href="{{ route('campo') }}" class="{{ str_starts_with($r, 'campo') ? 'activo' : '' }}">✎ Trabajo de campo</a></li>
            <li class="grupo">3. Ética de la investigación</li>
            <li><a href="{{ route('dictamen') }}" class="{{ str_starts_with($r, 'dictamen') ? 'activo' : '' }}">⚖ Dictamen del Comité</a></li>
            <li class="grupo">Sistema</li>
            @if(auth()->user()->esAdmin())
                <li><a href="{{ route('usuarios') }}" class="{{ $r === 'usuarios' ? 'activo' : '' }}">⚙ Usuarios y auditoría</a></li>
                <li><a href="{{ route('respaldos') }}" class="{{ $r === 'respaldos' ? 'activo' : '' }}">🛟 Copias de seguridad</a></li>
            @endif
            <li><a href="{{ route('cuenta') }}" class="{{ $r === 'cuenta' ? 'activo' : '' }}">☺ Mi cuenta</a></li>
        </ul>
    </aside>
    <main class="principal">
        <div class="cabecera">
            <div>
                @hasSection('miga')<div class="miga">@yield('miga')</div>@endif
                <h1>@yield('titulo')</h1>
                @hasSection('subtitulo')<p>@yield('subtitulo')</p>@endif
            </div>
            <div class="usuario no-imprimir">
                <span>{{ auth()->user()->name }} · {{ etiquetaEstado(auth()->user()->rol) }}</span>
                <form method="post" action="{{ route('salir') }}">@csrf<button class="sec mini">Salir</button></form>
            </div>
        </div>
        @include('partials.mensajes')
        @yield('contenido')
    </main>
</div>
<script src="{{ asset('assets/app.js') }}?v=2"></script>
@stack('scripts')
</body>
</html>
