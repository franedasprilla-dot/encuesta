@extends('layouts.app')
@section('titulo', 'Copias de seguridad')
@section('contenido')
@php($ultimo = $lista[0] ?? null)
@php($horas = $ultimo ? (time() - $ultimo['fecha']) / 3600 : null)
<div class="rejilla r3" style="margin-bottom:1rem">
    <div class="kpi"><div class="v" style="color:{{ $ultimo && $horas < 26 ? 'var(--ok)' : 'var(--error)' }}">{{ $ultimo ? date('d/m/Y H:i', $ultimo['fecha']) : 'Nunca' }}</div><div class="e">Último respaldo</div>
        <div class="d">{{ $ultimo ? ($horas < 26 ? 'Al día' : 'Hace más de un día: cree uno ahora') : 'Cree el primero ahora' }}</div></div>
    <div class="kpi"><div class="v">{{ count($lista) }}</div><div class="e">Respaldos guardados</div><div class="d">Se conservan los últimos {{ \App\Services\Respaldo::CONSERVAR }}</div></div>
    <div class="kpi"><div class="v" style="font-size:1.1rem;color:{{ $verificacion && $verificacion['ok'] ? 'var(--ok)' : 'var(--error)' }}">{{ $verificacion ? ($verificacion['ok'] ? '✔ Íntegro' : '✘ Con problemas') : '—' }}</div><div class="e">Verificación del último</div><div class="d">{{ $verificacion['detalle'] ?? '' }}</div></div>
</div>

<div class="tarjeta">
    <div class="titulo"><h2>Respaldos</h2>
        <form method="post" action="{{ route('respaldos.crear') }}" data-confirmar="¿Crear una copia de seguridad ahora? Tarda unos segundos.">@csrf<button>⟳ Crear respaldo ahora</button></form></div>
    <p class="ayuda">Cada respaldo contiene <b>toda la base de datos</b>, <b>todos los archivos de soporte</b> (evidencias, escaneos firmados, dictamen) y el archivo <b>.env con la clave APP_KEY</b>, sin la cual no se pueden descifrar los datos de identidad.
        La app crea uno automáticamente la primera vez que se inicia cada día. Carpeta: <code>{{ $carpeta }}</code></p>
    <table>
        <thead><tr><th>Archivo</th><th>Fecha</th><th class="c">Tamaño</th><th></th></tr></thead>
        <tbody>
        @forelse($lista as $r)
            <tr><td><code>{{ $r['nombre'] }}</code></td><td>{{ date('d/m/Y H:i', $r['fecha']) }}</td><td class="c">{{ number_format($r['tamano'] / 1048576, 1, ',', '.') }} MB</td>
                <td><a class="boton sec mini" href="{{ route('respaldos.descargar', $r['nombre']) }}">⬇ Descargar</a></td></tr>
        @empty
            <tr><td colspan="4" class="suave">Todavía no hay respaldos.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="tarjeta">
    <h2>Recomendaciones</h2>
    <ul>
        <li><b>Copie un respaldo fuera de este computador al menos una vez por semana</b> (memoria USB, disco externo o nube privada). Si el disco del computador falla, los respaldos de esta carpeta se pierden con él.</li>
        <li>Los respaldos son <b>confidenciales</b>: contienen la clave de cifrado y los documentos firmados. No los comparta.</li>
        <li><b>Para restaurar</b> (por ejemplo, en un computador nuevo): en la carpeta <code>sistema_encuesta</code> ejecute
            <code>powershell -ExecutionPolicy Bypass -File restaurar.ps1 -Archivo "ruta\respaldo_….zip"</code> (agregue <code>-RestaurarEnv</code> en un equipo nuevo). Antes de restaurar, el script guarda un respaldo del estado actual.</li>
    </ul>
</div>
@endsection
