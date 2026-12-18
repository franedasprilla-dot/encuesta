{{-- Enlaces a las constancias firmadas de un juez o docente. Variable: $j --}}
@forelse($j->evidencias as $e)
    @if($e->archivo)<a class="etq valido" style="text-decoration:none" href="{{ route('evidencias.ver', $e) }}" target="_blank" title="{{ $e->titulo }}">📄 {{ $e->referencia ? \Illuminate\Support\Str::after($e->referencia, ', ') : 'Constancia' }}</a>@endif
@empty
    <span class="etq pendiente">Sin constancia adjunta</span>
@endforelse
@if(auth()->user()->puedeEditar())
<details class="editor" style="display:inline-block;border:0;padding:0;margin:0;background:none"><summary style="font-size:.75rem">adjuntar</summary>
    <form method="post" action="{{ route('evidencias.crear') }}" enctype="multipart/form-data" style="min-width:260px">@csrf
        <input type="hidden" name="juez_id" value="{{ $j->id }}"><input type="hidden" name="tipo" value="constancia">
        <div class="campo"><label>Título</label><input type="text" name="titulo" value="Constancia firmada: {{ $j->nombre }}" required></div>
        <div class="campo"><label>Referencia</label><input type="text" name="referencia" placeholder="Apéndice H, Figura H…"></div>
        <input type="file" name="archivo" required>
        <button class="mini" style="margin-top:.3rem">Adjuntar</button>
    </form>
</details>
@endif
