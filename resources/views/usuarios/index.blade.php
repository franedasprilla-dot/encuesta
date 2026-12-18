@extends('layouts.app')
@section('titulo', 'Usuarios y auditoría')
@section('contenido')
<div class="rejilla r2">
<div class="tarjeta">
    <h2>Usuarios</h2>
    <p class="ayuda"><b>Administrador:</b> todo, incluidos datos de identificación, supresión e importación. <b>Investigador:</b> edita instrumento, validación, aplicaciones, depuración y componente cualitativo. <b>Consulta:</b> solo lectura.</p>
    <table>
        <thead><tr><th>Nombre</th><th>Usuario</th><th>Rol</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        @foreach($usuarios as $u)
            <tr><td>{{ $u->name }}@if($u->cargo)<br><small class="suave">{{ $u->cargo }}</small>@endif</td><td>{{ $u->usuario }}</td><td>{{ etiquetaEstado($u->rol) }}</td><td>{!! $u->activo ? '<span class="etq valido">Activo</span>'.($u->debe_cambiar_clave ? ' <span class="etq pendiente">Clave temporal</span>' : '') : '<span class="etq excluido">Inactivo</span>' !!}</td>
                <td><details class="editor"><summary>Editar</summary>@include('usuarios._form', ['u' => $u])</details></td></tr>
        @endforeach
        </tbody>
    </table>
    <details class="editor"><summary>+ Nuevo usuario</summary>@include('usuarios._form', ['u' => null])</details>
</div>
<div class="tarjeta">
    <h2>Últimas acciones</h2>
    <div class="tabla-scroll" style="max-height:520px">
    <table>
        <thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Detalle</th></tr></thead>
        <tbody>
        @foreach($auditoria as $a)
            <tr><td><small>{{ \Illuminate\Support\Carbon::parse($a->created_at)->format('d/m/Y H:i') }}</small></td><td>{{ $a->usuario?->name ?? 'Público' }}</td>
                <td>{{ str_replace('_', ' ', $a->accion) }}@if($a->entidad)<br><small>{{ $a->entidad }} #{{ $a->entidad_id }}</small>@endif</td><td><small>{{ \Illuminate\Support\Str::limit($a->detalle, 90) }}</small></td></tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>
</div>
@endsection
