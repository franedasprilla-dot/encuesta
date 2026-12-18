<form method="post" action="{{ $u ? route('usuarios.actualizar', $u) : route('usuarios.crear') }}" style="min-width:260px">
    @csrf @if($u) @method('PUT') @endif
    <div class="campo"><label>Nombre</label><input type="text" name="name" value="{{ $u->name ?? '' }}" required></div>
    <div class="campo"><label>Cargo o papel en el proyecto</label><input type="text" name="cargo" value="{{ $u->cargo ?? '' }}" maxlength="160"></div>
    <div class="campo"><label>Usuario</label><input type="text" name="usuario" value="{{ $u->usuario ?? '' }}" required></div>
    <div class="campo"><label>Correo</label><input type="email" name="email" value="{{ $u->email ?? '' }}"></div>
    <div class="campo"><label>Rol</label><select name="rol">@foreach(['admin','investigador','consulta'] as $r)<option value="{{ $r }}" @selected(($u->rol ?? 'investigador') === $r)>{{ etiquetaEstado($r) }}</option>@endforeach</select></div>
    <div class="campo"><label>{{ $u ? 'Nueva contraseña temporal (opcional)' : 'Contraseña temporal' }} <small class="suave">· la persona deberá cambiarla al ingresar</small></label><input type="password" name="password" minlength="10" autocomplete="new-password" {{ $u ? '' : 'required' }}></div>
    @if($u)<label class="check"><input type="checkbox" name="activo" value="1" @checked($u->activo)> Activo</label>@endif
    <button class="mini">Guardar</button>
</form>
