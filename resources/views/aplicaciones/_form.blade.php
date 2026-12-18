{{-- $a: Aplicacion|null, $consentimiento: texto por defecto --}}
<form method="post" action="{{ $a ? route('aplicaciones.actualizar', $a) : route('aplicaciones.crear') }}">
    @csrf @if($a) @method('PUT') @endif
    <div class="fila-form">
        <div style="grid-column: span 2"><label>Nombre de la aplicación</label><input type="text" name="nombre" value="{{ old('nombre', $a->nombre ?? '') }}" required placeholder="p. ej. Aplicación digital 2027 – jóvenes 18 a 28"></div>
        <div><label>Modalidad</label><select name="modalidad">@foreach(['digital','presencial','mixta'] as $m)<option value="{{ $m }}" @selected(old('modalidad', $a->modalidad ?? 'digital') === $m)>{{ ucfirst($m) }}</option>@endforeach</select></div>
        <div><label>Estado</label><select name="estado">@foreach(['preparacion','abierta','cerrada'] as $e)<option value="{{ $e }}" @selected(old('estado', $a->estado ?? 'preparacion') === $e)>{{ etiquetaEstado($e) }}</option>@endforeach</select></div>
    </div>
    <div class="fila-form" style="margin-top:.6rem">
        <div style="grid-column: span 2"><label>Canales de difusión</label><input type="text" name="canales" value="{{ old('canales', $a->canales ?? '') }}" placeholder="WhatsApp, correo, aula…"></div>
        <div><label>Fecha de inicio</label><input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $a?->fecha_inicio?->format('Y-m-d')) }}"></div>
        <div><label>Fecha de cierre</label><input type="date" name="fecha_fin" value="{{ old('fecha_fin', $a?->fecha_fin?->format('Y-m-d')) }}"></div>
    </div>
    <div class="fila-form" style="margin-top:.6rem">
        <div><label>Edad mínima</label><input type="number" name="edad_minima" value="{{ old('edad_minima', $a->edad_minima ?? 18) }}" min="14" max="99" required></div>
        <div><label>Edad máxima (muestra principal)</label><input type="number" name="edad_maxima" value="{{ old('edad_maxima', $a->edad_maxima ?? 28) }}" min="14" max="99" required></div>
        <div><label>Prefijo del código</label><input type="text" name="prefijo_codigo" value="{{ old('prefijo_codigo', $a->prefijo_codigo ?? 'EVN') }}" required maxlength="10"></div>
        <div><label class="check" style="margin-top:1.4rem"><input type="checkbox" name="admite_menores" value="1" @checked(old('admite_menores', $a->admite_menores ?? false))> Admite menores (14–17) con autorización del representante</label></div>
    </div>
    <div class="campo" style="margin-top:.6rem"><label>Consentimiento informado <span class="ayuda">(debe informar procedimientos, duración, riesgos, beneficios, carácter facultativo de los datos sensibles, retiro y supresión, y contacto del investigador y del Comité)</span></label>
        <textarea name="consentimiento" rows="9" required>{{ old('consentimiento', $a->consentimiento ?? $consentimiento) }}</textarea></div>
    <div class="campo"><label>Contacto del investigador y del Comité de Ética <span class="ayuda">(obligatorio para abrir la aplicación)</span></label><input type="text" name="contacto" value="{{ old('contacto', $a->contacto ?? '') }}" placeholder="Correo y WhatsApp del investigador; correo del Comité de Ética"></div>
    <h3 style="margin-top:.8rem">Acceso de los participantes (evidencia)</h3>
    <div class="fila-form">
        <div><label>Plataforma donde respondieron</label><input type="text" name="plataforma" value="{{ old('plataforma', $a->plataforma ?? '') }}" placeholder="Esta app / Google Forms / plataforma del estudio"></div>
        <div style="grid-column: span 2"><label>Enlace que recibieron los participantes</label><input type="text" name="enlace_original" value="{{ old('enlace_original', $a->enlace_original ?? '') }}" placeholder="https://…"></div>
    </div>
    <div class="rejilla r2" style="margin-top:.5rem">
        <div class="campo"><label>Pasos que siguió cada participante</label><textarea name="procedimiento_acceso" rows="4">{{ old('procedimiento_acceso', $a->procedimiento_acceso ?? '') }}</textarea></div>
        <div class="campo"><label>Registros y depuración <span class="ayuda">(una etapa por línea: «Etapa | número»)</span></label>
            <textarea name="embudo_texto" rows="4">{{ old('embudo_texto', collect($a->embudo ?? [])->map(fn($f) => $f['etapa'].' | '.$f['n'])->implode("
")) }}</textarea></div>
    </div>
    <div class="campo"><label>Notas internas</label><textarea name="notas" rows="2">{{ old('notas', $a->notas ?? '') }}</textarea></div>
    <button>Guardar aplicación</button>
</form>
