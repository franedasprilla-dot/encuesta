@extends('layouts.app')
@section('titulo', 'Participantes')
@section('subtitulo', 'Registros seudonimizados del cuestionario y su estado frente a los criterios de inclusión')
@section('contenido')
<form class="tarjeta fila-form" method="get">
    <div><label>Aplicación</label><select name="aplicacion"><option value="">Todas</option>@foreach($apps as $a)<option value="{{ $a->id }}" @selected(request('aplicacion') == $a->id)>{{ $a->nombre }}</option>@endforeach</select></div>
    <div><label>Estado</label><select name="estado"><option value="">Todos</option>@foreach(['valido','contraste','pendiente','excluido'] as $e)<option value="{{ $e }}" @selected(request('estado') === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
    <div><label>Grupo de edad</label><select name="grupo"><option value="">Todos</option>@foreach($grupos as $g)<option @selected(request('grupo') === $g)>{{ $g }}</option>@endforeach</select></div>
    <div><label>Código</label><input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="EVN-0…"></div>
    <div class="acciones"><button>Filtrar</button><a class="boton sec" href="{{ route('participantes') }}">Limpiar</a></div>
</form>
@include('partials.estados_explicacion', ['conteo' => $conteo])
<div class="tarjeta">
    <div class="titulo"><h2>{{ number_format($parts->total(), 0, ',', '.') }} registros</h2></div>
    <table>
        <thead><tr><th>Código</th><th class="n">Edad</th><th>Grupo</th><th>Aplicación</th><th>Origen</th><th class="n">Respuestas</th><th>Estado</th><th>Motivo</th></tr></thead>
        <tbody>
        @forelse($parts as $p)
            <tr>
                <td><a href="{{ route('participantes.show', $p) }}"><b>{{ $p->codigo }}</b></a></td>
                <td class="n">{{ $p->edad ?? '—' }}</td>
                <td>{{ $p->grupo_edad ?? '—' }}</td>
                <td><small>{{ $p->aplicacion->nombre }}</small></td>
                <td>{{ ucfirst($p->origen) }}</td>
                <td class="n">{{ $p->respuestas_count }} / {{ $totalItems }}</td>
                <td><span class="etq {{ $p->estado }}">{{ etiquetaEstado($p->estado) }}</span></td>
                <td><small>{{ $p->motivo_estado }}</small></td>
            </tr>
        @empty <tr><td colspan="8" class="suave">Sin registros con estos filtros.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $parts->links() }}
</div>
@endsection
