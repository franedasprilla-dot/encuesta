{{-- Explicación de los estados de los participantes. Variable opcional: $conteo (estado => n) --}}
@php($conteo = $conteo ?? collect())
<details id="estados" class="tarjeta editor" style="border-style:solid;background:#fff" {{ ($abierto ?? false) ? 'open' : '' }}>
    <summary style="font-size:.95rem;font-weight:600">¿De dónde salen los estados «Válido», «Contraste», «Pendiente» y «Excluido»?</summary>
    <p style="margin-top:.6rem">El estado indica si el cuestionario entra al análisis principal, según los <b>criterios de inclusión</b> de la tesis
       (apartado 3.2.4): la población del estudio son jóvenes de <b>18 a 28 años</b> del Distrito de Buenaventura.</p>
    <table>
        <thead><tr><th>Estado</th><th class="n">Registros</th><th>Qué significa</th><th>¿Entra al análisis?</th></tr></thead>
        <tbody>
            <tr><td><span class="etq valido">Válido</span></td><td class="n">{{ $conteo['valido'] ?? 0 }}</td>
                <td>Cumple los criterios de inclusión: tiene entre 18 y 28 años (o es menor de 14 a 17 con la autorización del representante verificada).</td>
                <td>Sí: es la <b>muestra principal</b> (n = 362 en la tesis).</td></tr>
            <tr><td><span class="etq contraste">Contraste</span></td><td class="n">{{ $conteo['contraste'] ?? 0 }}</td>
                <td>Respondió el cuestionario pero es <b>mayor de 28 años</b>, es decir, está fuera de la población del estudio. Se conserva para compararlo con la muestra principal.</td>
                <td>No por defecto. Se incluye solo si se marca «Contraste» en Análisis psicométrico.</td></tr>
            <tr><td><span class="etq pendiente">Pendiente</span></td><td class="n">{{ $conteo['pendiente'] ?? 0 }}</td>
                <td>Falta una verificación: un <b>menor de 14 a 17 años</b> cuya autorización del representante aún no se ha verificado, o un cuestionario sin terminar.</td>
                <td>No, hasta que se verifique.</td></tr>
            <tr><td><span class="etq excluido">Excluido</span></td><td class="n">{{ $conteo['excluido'] ?? 0 }}</td>
                <td>No cumple los criterios (por ejemplo, edad inválida o fuera del rango de la aplicación) o el investigador lo excluyó en la depuración.</td>
                <td>No.</td></tr>
        </tbody>
    </table>
    <h3 style="margin-top:1rem">¿Quién asigna el estado?</h3>
    <ul>
        <li><b>Registros importados</b> (origen «Importado»): el estado viene de la <b>hoja del Excel</b> <code>base_seudonimizada_tesis_EVN.xlsx</code> en la que está cada código.
            La hoja <code>muestra_principal_n362</code> se cargó como <b>Válido</b> y la hoja <code>contraste_mayores28_n130</code> como <b>Contraste</b>.
            Esa separación ya estaba hecha en la tesis; por eso los códigos EVN de ambos grupos aparecen intercalados.</li>
        <li><b>Respuestas nuevas</b> (formulario público o formato en papel digitado): la app lo asigna sola según la edad:
            18 a 28 → Válido · más de 28 → Contraste · 14 a 17 → Pendiente · menos de 14 → no puede responder.</li>
        <li><b>El investigador</b> puede cambiarlo en la ficha del participante (sección «Depuración»), escribiendo el motivo. El cambio queda en la auditoría.
            Un menor solo puede quedar «Válido» si la autorización del representante está «Verificada».</li>
    </ul>
    <p class="ayuda">La columna «Motivo» de la lista muestra la razón concreta del estado de cada registro.</p>
</details>
