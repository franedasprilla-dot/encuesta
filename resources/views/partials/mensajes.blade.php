@if(session('aviso'))<div class="alerta aviso">{{ session('aviso') }}</div>@endif
@if(session('ok'))
    <div class="alerta ok">{{ session('ok') }}</div>
@endif
@if($errors->any())
    <div class="alerta error">
        @if($errors->count() === 1){{ $errors->first() }}@else
        <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
    </div>
@endif
