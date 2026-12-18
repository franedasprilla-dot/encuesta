<?php

namespace Database\Seeders;

use App\Models\Aplicacion;
use App\Models\ConservacionDato;
use App\Models\Dictamen;
use App\Models\Evidencia;
use App\Models\FaseValidacion;
use App\Models\Fragmento;
use App\Models\RegistroCampo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Registra el dictamen CEI-UNADE-2026-5 (pendiente de corrección) y su seguimiento.
 * Uso: DICTAMEN_PDF=<ruta del PDF> php artisan db:seed --class=DictamenSeeder
 */
class DictamenSeeder extends Seeder
{
    public function run(): void
    {
        $d = Dictamen::updateOrCreate(['folio' => 'CEI-UNADE-2026-5'], [
            'fecha_emision' => '2026-12-02', 'resultado' => 'pendiente_correccion', 'riesgo' => 'moderado',
            'plazo_dias_habiles' => 20, 'autoriza_recoleccion' => false,
            'resumen' => "Dictamen inicial, revisión ordinaria. No constituye aval ético ni aprueba o convalida la recolección ya realizada (nov. 2024 – oct. 2026); se refiere a la custodia, el análisis, el uso en la tesis y la difusión de los datos ya recogidos.\n"
                ."No se autoriza ninguna nueva actividad de recolección, incluidas entrevistas de confirmación, sin dictamen favorable previo. Los datos de los 48 menores sin autorización del representante y de los 3 registros de menores de 14 años o con edad inválida no pueden seguir tratándose.\n"
                ."Plazo: 20 días hábiles desde la notificación; verificación en todo caso antes de la sustentación. Registre la fecha de notificación para calcular el límite.\n"
                ."Nota: el apartado XIII y la resolución TERCERO hablan de «condiciones 1 a 11», pero el apartado IX enumera 9; conviene pedir aclaración al Comité.",
        ]);
        $pdf = env('DICTAMEN_PDF');
        if ($pdf && is_file($pdf) && ! $d->archivo) {
            $ruta = 'dictamenes/CEI-UNADE-2026-5.pdf';
            Storage::disk('local')->put($ruta, file_get_contents($pdf));
            $d->update(['archivo' => $ruta, 'archivo_nombre' => 'Dictamen_20_dias.pdf (transcripción de trabajo, documento no oficial)']);
        }

        $condiciones = [
            1 => ['Menores sin autorización del representante', 'en_curso',
                "Excluir del análisis, resultados, tablas, figuras, anexos y bases a los 48 participantes de 14 a 17 años sin datos del representante y a los 3 registros de menores de 14 años o con edad inválida; presentar el análisis principal con n = 368; suprimir esos registros de la plataforma y de todas las copias y aportar acta de supresión. Explicar cómo se verificó la autorización de los 6 casos restantes y reportarlos solo de forma agregada.",
                "En esta app: la base importada no contiene registros de menores (362 válidos de 18 a 28 años y 130 de contraste). El análisis usa n = 362, más restrictivo que el n = 368 que admite el Comité, porque excluye también a los 6 menores con datos del representante.\nPendiente: suprimir los 48 + 3 registros en vente5.com.co (incluido el reporte «Rango de 14 a 18» del módulo de reportes) y en todas las copias (participantes.csv, respuestas.csv, archivo clave), adjuntar el acta de supresión y explicar la verificación de los 6 casos restantes."],
            2 => ['Plan de protección de datos corregido y unificado', 'pendiente',
                "Precisar: responsable del tratamiento; plataforma (proveedor, ubicación de los servidores y terceros con acceso); separación de los datos de identificación (nombre, domicilio, documento, firma) respecto de las respuestas; plazo de conservación por tipo de dato, con un máximo de 24 meses para la encuesta; medidas de seguridad (cifrado y copias de respaldo); personas con acceso, sin acceso del jurado a datos personales; y destrucción con acta.",
                "Apoyos de la app: base seudonimizada con códigos EVN; datos de identidad (solo de aplicaciones nuevas) cifrados y visibles únicamente para el administrador; el rol «consulta» (jurado) no ve datos personales; registro de plazos y actas en «Conservación, supresión y destrucción».\nPendiente: redactar el plan, identificar el proveedor y los servidores de vente5.com.co y adjuntarlo aquí."],
            3 => ['Corrección de la caracterización de los datos', 'pendiente',
                "Sustituir en la solicitud y en la tesis las referencias a un cuestionario «anónimo» por la descripción real (datos identificables seudonimizados mediante códigos) y reconocer el tratamiento de datos sensibles (origen étnico).",
                "La app ya describe la base como seudonimizada y marca como sensibles las afirmaciones de identidad cultural (B3). Pendiente: corregir la solicitud y la tesis."],
            4 => ['Aviso posterior a los participantes de la encuesta', 'pendiente',
                "Elaborar y someter al Comité, antes de difundirlo, un aviso con el texto íntegro del consentimiento, la información omitida (procedimientos, duración, riesgos, beneficios, carácter facultativo de las respuestas sobre datos sensibles), la condición de doctorando del investigador, sus datos de contacto y el procedimiento para pedir la supresión de datos. Difundirlo por los mismos canales de captación.",
                "Hay un borrador en la sección «Aviso posterior». Falta completar el texto íntegro del consentimiento exportado de la plataforma y los datos de contacto, someterlo al Comité y, una vez aprobado, difundirlo."],
            5 => ['Componente cualitativo: ratificaciones', 'en_curso',
                "(a) Aportar la ratificación escrita de la sabedora (SAB-01); si no se obtiene antes de la sustentación, suprimir su nombre y cualquier imagen que permita identificarla. (b) Confirmar con firma y fecha las casillas de las ratificaciones de EC-01 y EC-02 rellenadas después de la firma inicial, o limitar el uso a lo marcado al firmar. (c) Retirar del Apéndice F el nombre de Juan Pablo Romero Rentería y la mención de «entrevista» con los jueces expertos, salvo autorización escrita.",
                "En esta app: SAB-01 figura sin nombre y sin imágenes; EC-01a, EC-01b y EC-02 están «por confirmar» y sus fragmentos no se pueden citar textualmente hasta registrar la ratificación; el nombre del literal (c) no figura en la app. Pendiente: obtener las confirmaciones firmadas y corregir el Apéndice F."],
            6 => ['Taller de co-creación', 'pendiente',
                "Describir el taller en la tesis como actividad curricular cuyos productos e imágenes se usan con autorización posterior; aplicar la opción más protectora en las autorizaciones con casillas contradictorias; aclarar el programa del estudiante que figura en Ingeniería de Sistemas; y confirmar que el sitio web del prototipo no muestra datos ni imágenes de estudiantes sin su autorización.",
                "La app registra el taller (TCC) como actividad curricular, sin nombres de estudiantes. Pendiente: corrección de la tesis, aclaración del programa (autorización de la Figura H10) y revisión del sitio web del prototipo."],
            7 => ['Pilotaje con menores', 'pendiente',
                "No publicar imágenes de los estudiantes de la I. E. San Vicente; aclarar qué «formularios y listados» se conservan y, si contienen datos de identificación, destruirlos con acta; aportar las preguntas de sondeo aplicadas.",
                "La app no contiene imágenes de estudiantes de San Vicente (las Figuras I1 e I2 son de la Universidad del Pacífico, con rostros ocultos). Pendiente: adjuntar las preguntas de sondeo (Método de validación → Fase 1) y el acta de destrucción de los listados (sección «Conservación»)."],
            8 => ['Herramientas digitales e IA', 'pendiente',
                "Identificar la herramienta de reconocimiento automático de voz usada; si se subieron grabaciones a plataformas externas o de IA, informar de las condiciones y de la eliminación de los archivos en ellas (PUIA-01, apdos. XIII y XIV) e incluir en la tesis la declaración de uso de IA (PUIA-01, apdo. X). Incluye el reporte de incidente por la pérdida del computador en 2024.",
                "Cada registro de trabajo de campo tiene ahora el campo «Herramienta de transcripción automática / IA». Pendiente: completarlo en EC-01b, EC-02 y EC-03, adjuntar la declaración de uso de IA y el reporte del incidente de 2024 (registro NR-2024)."],
            9 => ['Limitaciones y coherencia documental', 'pendiente',
                "Incorporar en la tesis (§3.3 y §5.3) que la evaluación ética fue posterior al trabajo de campo y que este dictamen no constituye aprobación previa, junto con las omisiones de consentimiento del pilotaje; aclarar las incoherencias de la observación 1.3 (nivel Maestría/Doctorado, fechas de las constancias, «cuatro expertos», «2 sabedores», constancias docentes reemitidas) y el uso de «observación participante» y «diálogo grupal».",
                "Pendiente: corrección de la tesis. En la app los datos ya figuran con 2 jueces expertos, 5 docentes revisores y 1 sabedora."],
        ];
        foreach ($condiciones as $n => [$titulo, $estado, $desc, $resp]) {
            $c = $d->condiciones()->firstOrNew(['numero' => $n]);
            $c->fill(['titulo' => $titulo, 'descripcion' => $desc]);
            if (! $c->exists) $c->fill(['estado' => $estado, 'respuesta' => $resp]);
            $c->save();
        }
        // Anexos que no tienen formato propio (los demás se soportan con DocumentosSoporte*Seeder)
        $docs = [4 => ['Aviso posterior aprobado por el Comité'], 9 => ['Solicitud de evaluación ética corregida']];
        foreach ($docs as $n => $lista) {
            $c = $d->condiciones()->where('numero', $n)->first();
            foreach ($lista as $t) Evidencia::firstOrCreate(['condicion_id' => $c->id, 'titulo' => $t], ['tipo' => 'constancia', 'referencia' => "Dictamen, condición {$n}"]);
        }

        $app = Aplicacion::orderBy('id')->first();
        $d->aviso()->firstOrCreate([], ['aplicacion_id' => $app?->id, 'estado' => 'borrador', 'canales' => $app?->canales, 'texto' => $this->aviso($app)]);

        $cons = [
            ['Respuestas seudonimizadas de la encuesta (base de la tesis y de esta app)', false, 'Esta app (MySQL local) y archivo base_seudonimizada_tesis_EVN.xlsx', 'Investigador', '24 meses desde el cierre de la aplicación', '2028-04-30', 'conservado'],
            ['Registros de los 48 menores sin autorización y de los 3 menores de 14 años o con edad inválida', true, 'vente5.com.co (incluido el reporte «Rango de 14 a 18»), participantes.csv, respuestas.csv y copias', 'Investigador', 'Supresión inmediata (dictamen, cond. 1)', null, 'por_suprimir'],
            ['Datos de identificación de la encuesta (nombre, domicilio, documento, firma)', true, 'vente5.com.co y participantes.csv', 'Investigador', 'Separar de las respuestas y destruir tras el tiempo indispensable (cond. 2)', null, 'por_suprimir'],
            ['Archivo clave código EVN – identificador de la plataforma', true, 'CONFIDENCIAL_clave_y_supresion_EVN.xlsx', 'Investigador', 'Hasta atender solicitudes de supresión y cerrar el estudio', null, 'conservado'],
            ['Listados y formularios del pilotaje', true, 'Archivo físico del investigador', 'Investigador', 'Destruir con acta si contienen datos de identificación (cond. 7)', null, 'por_suprimir'],
            ['Grabaciones y transcripciones de las entrevistas', true, 'Archivo del investigador', 'Investigador', 'Por unificar: 24 meses (consentimiento) frente a 5 años (ratificaciones); cond. 2', null, 'conservado'],
        ];
        foreach ($cons as $i => [$dato, $id, $ubi, $resp, $plazo, $fecha, $estado]) {
            ConservacionDato::firstOrCreate(['dato' => $dato], ['identifica' => $id, 'ubicacion' => $ubi, 'responsable' => $resp, 'plazo' => $plazo, 'fecha_prevista' => $fecha, 'estado' => $estado, 'orden' => $i + 1]);
        }

        // Ratificaciones del componente cualitativo
        $rat = ['EC-03' => 'ratificada', 'EC-01a' => 'por_confirmar', 'EC-01b' => 'por_confirmar', 'EC-02' => 'por_confirmar', 'SAB-01' => 'sin_ratificacion'];
        foreach (RegistroCampo::all() as $r) $r->update(['ratificacion' => $rat[$r->codigo] ?? 'no_aplica']);
        // Los fragmentos conservan lo autorizado; solo serán citables cuando el registro quede ratificado.
        Fragmento::where('ubicacion', 'like', 'Apéndice K.%')->update(['cita_autorizada' => true]);

        // Preguntas de sondeo del pilotaje (cond. 7)
        if ($f = FaseValidacion::where('numero', 1)->first()) {
            Evidencia::firstOrCreate(['fase_id' => $f->id, 'referencia' => 'Dictamen, condición 7'], ['tipo' => 'otro', 'titulo' => 'Preguntas de sondeo aplicadas en el pilotaje', 'descripcion' => 'El Comité pide aportarlas; el Apéndice I no las reproduce.']);
        }
    }

    private function aviso(?Aplicacion $app): string
    {
        $enlace = $app?->enlace_original ?: 'la plataforma del estudio';
        return <<<TXT
AVISO A LAS PERSONAS QUE RESPONDIERON LA «ENCUESTA SOBRE MUSEOLOGÍA, PATRIMONIO CULTURAL E IDENTIDAD»

Proyecto: «Educación patrimonial, identidad cultural y museología social en jóvenes de Buenaventura. Bases para un Plan Integral de Gestión Museológica y Museográfica desde un enfoque decolonial».
Investigador: Efrén Venté Noviteño, doctorando (estudiante de doctorado, no doctor) en Educación de la Universidad Americana de Europa (UNADE). Directora de tesis: Dra. Juana Soledad Arriaga Rendón.

¿Por qué recibe este aviso?
Entre el 15 de marzo y el 30 de abril de 2026 usted respondió la encuesta del estudio en {$enlace}. La información que se le dio entonces estaba incompleta y no recibió copia del consentimiento. Por eso le enviamos ahora la información completa.

Texto íntegro del consentimiento que aceptó
[Insertar aquí el texto exportado de la plataforma, pasos 1 a 3, tal como se aplicó.]

Información que faltaba
• Procedimiento y duración: un cuestionario de 50 afirmaciones con una escala de 1 a 5, de 10 a 15 minutos.
• Riesgos: mínimos; algunas afirmaciones tratan sobre identidad y raíces afrodescendientes, que son datos sensibles (Ley 1581 de 2012, art. 5). Responder esas afirmaciones era y es facultativo.
• Beneficios: no hay beneficio directo; los resultados aportan bases para un museo de Buenaventura construido con la comunidad y se devolverán a ella.
• Datos recogidos: además de sus respuestas, el formulario pidió su nombre, domicilio y número de documento. Esos datos no se usan en el análisis: se separaron de las respuestas, que se identifican solo con un código, y se destruirán con acta.
• Menores de edad: los datos de quienes respondieron con menos de 18 años sin autorización de su representante legal se suprimieron y no se usan.
• Conservación: las respuestas seudonimizadas se conservan un máximo de 24 meses.

Sus derechos
Puede conocer, actualizar, rectificar o pedir la supresión de sus datos, y retirar su participación, sin ninguna consecuencia. Para pedirlo, escriba a [correo del investigador] indicando su nombre y la fecha aproximada en que respondió; se le contestará en un plazo máximo de 15 días hábiles.

Contacto
Investigador: [correo y teléfono del investigador].
Comité de Ética en Investigación de UNADE: [correo del Comité].
TXT;
    }
}
