@extends('layouts.app')
@section('titulo', 'Mi cuenta')
@section('contenido')
<div class="tarjeta" style="max-width:520px">
    <h2>Cambiar contraseña</h2>
    <form method="post">
        @csrf
        <div class="campo"><label>Contraseña actual</label><input type="password" name="actual" required autocomplete="current-password"></div>
        <div class="campo"><label>Nueva contraseña <span class="ayuda">(mínimo 10 caracteres)</span></label><input type="password" name="password" required minlength="10" autocomplete="new-password"></div>
        <div class="campo"><label>Repita la nueva contraseña</label><input type="password" name="password_confirmation" required autocomplete="new-password"></div>
        <button>Guardar</button>
    </form>
</div>
@endsection
