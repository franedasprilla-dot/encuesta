{{-- Cuestionario Likert reutilizable. Variables: $ins (con escala y secciones.dimensiones.items), $valores (item_id => valor) opcional --}}
@php($valores = $valores ?? [])
@foreach($ins->secciones as $sec)
    <div class="tarjeta">
        <h2>{{ $sec->nombre }}</h2>
        @foreach($sec->dimensiones as $dim)
            @php($its = $dim->items->where('activo', true))
            @continue($its->isEmpty())
            <h3 style="margin-top:1rem;color:var(--primario-2)">
                @if($dim->constructo)<span class="suave" style="font-weight:500">{{ $dim->constructo }} ·</span>@endif
                {{ $dim->nombre }}
            </h3>
            @foreach($its as $it)
                <div class="pregunta" data-sensible="{{ $it->sensible ? 1 : 0 }}">
                    <div class="enunciado"><span class="cod">{{ $it->codigo }}</span>{{ $it->enunciado }}
                        @if($it->sensible)<span class="etq sensible" title="Dato sensible: respuesta facultativa">Facultativa</span>@endif
                    </div>
                    <div class="opciones" role="radiogroup" aria-label="{{ $it->codigo }}">
                        @foreach($ins->escala as $op)
                            <input type="radio" id="r{{ $it->id }}_{{ $op->valor }}" name="r[{{ $it->id }}]" value="{{ $op->valor }}"
                                   @checked((string) old('r.'.$it->id, $valores[$it->id] ?? '') === (string) $op->valor)>
                            <label for="r{{ $it->id }}_{{ $op->valor }}"><b>{{ $op->valor }}</b><span>{{ $op->etiqueta }}</span></label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endforeach
    </div>
@endforeach
