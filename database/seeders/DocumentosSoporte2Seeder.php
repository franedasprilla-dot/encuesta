<?php

namespace Database\Seeders;

use App\Models\Dictamen;
use App\Models\DocumentoSoporte;
use App\Models\RegistroCampo;
use Illuminate\Database\Seeder;

/** Formatos de soporte de las condiciones 3, 4, 6, 8 y 9 y carta de respuesta (no sobrescribe los editados). */
class DocumentosSoporte2Seeder extends Seeder
{
    public function run(): void
    {
        $d = Dictamen::where('folio', 'CEI-UNADE-2026-5')->firstOrFail();
        $cond = fn (int $n) => $d->condiciones()->where('numero', $n)->value('id');
        $docs = [
            ['COR-03', 3, 'Relación de correcciones: caracterización de los datos', $this->cor03()],
            ['AVP-01', 4, 'Oficio de remisión del aviso posterior al Comité', $this->avp01()],
            ['AVP-02', 4, 'Constancia de difusión del aviso posterior', $this->avp02()],
            ['TCC-01', 6, 'Revisión de autorizaciones y del sitio web del taller de co-creación', $this->tcc01()],
            ['DIA-01', 8, 'Declaración de uso de herramientas digitales e inteligencia artificial', $this->dia01()],
            ['RIN-01', 8, 'Reporte del incidente de seguridad de 2024', $this->rin01()],
            ['LIM-01', 9, 'Relación de correcciones de la tesis: limitaciones y coherencia documental', $this->lim01()],
            ['CRC-01', null, 'Carta de respuesta al Comité de Ética', $this->crc01()],
        ];
        $orden = (int) DocumentoSoporte::max('orden');
        foreach ($docs as [$codigo, $n, $titulo, $texto]) {
            DocumentoSoporte::firstOrCreate(['codigo' => $codigo], [
                'condicion_id' => $n ? $cond($n) : null, 'titulo' => $titulo, 'contenido' => $texto, 'orden' => ++$orden,
            ]);
        }
        // Condición 8: la tesis (§3.3.1) identifica la herramienta de transcripción.
        RegistroCampo::whereIn('codigo', ['EC-01b', 'EC-02', 'EC-03'])->whereNull('herramienta_transcripcion')
            ->update(['herramienta_transcripcion' => 'Transcripción instantánea y notificaciones de sonido (Google, v. 5.0), teléfono Android; revisión y edición manual (tesis §3.3.1)']);
    }

    private function cor03(): string
    {
        return <<<'TXT'
# Relación de correcciones: caracterización de los datos

En atención a la condición 3 del dictamen, se sustituyeron las referencias a un cuestionario «anónimo» por la descripción real del tratamiento (datos identificables seudonimizados mediante códigos) y se reconoció el tratamiento de datos sensibles.

## 1. Correcciones en la tesis
| Ubicación | Texto anterior | Texto corregido (versión actual) |
| §3.3.1, consideraciones éticas | [texto anterior, p. ej. «cuestionario anónimo»] | «El formulario recogía datos de identificación (nombre, domicilio, número de documento y firma), por lo que el cuestionario no fue anónimo, y opiniones sobre identidad y raíces afrodescendientes (ítem IC1, entre otros), que constituyen datos sensibles según el artículo 5 de la Ley 1581 de 2012.» |
| §3.3.1, consideraciones éticas | [texto anterior] | «Los datos de identificación se separaron de las respuestas: la base de análisis es seudonimizada, con códigos EVN-001 a EVN-492, y la tabla de correspondencia se conserva aparte, con acceso restringido al investigador.» |
| [otra ubicación, si la hay] | [texto anterior] | [texto corregido] |

## 2. Correcciones en la solicitud de evaluación ética
| Apartado de la solicitud | Texto anterior | Texto corregido |
| [apartado] | [texto anterior] | [texto corregido] |
| [apartado] | [texto anterior] | [texto corregido] |

## 3. Verificación
[ ] Se revisó la tesis completa y no quedan menciones a un cuestionario «anónimo».
[ ] Se revisó la solicitud corregida y no quedan menciones a un cuestionario «anónimo».
[ ] La tesis reconoce expresamente el tratamiento de datos sensibles (origen étnico).

FIRMA: Efrén Venté Noviteño · Investigador
TXT;
    }

    private function avp01(): string
    {
        return <<<'TXT'
# Oficio de remisión del aviso posterior a los participantes

[Ciudad], [fecha]

Señores
**Comité de Ética en Investigación**
Universidad Americana de Europa (UNADE)

**Asunto:** Remisión del aviso posterior a los participantes de la encuesta para su revisión previa (dictamen CEI-UNADE-2026-5, condición 4).

Respetados miembros del Comité:

En cumplimiento de la condición 4 del dictamen CEI-UNADE-2026-5, someto a su revisión, antes de difundirlo, el aviso dirigido a las personas que respondieron la «Encuesta sobre museología, patrimonio cultural e identidad» entre el 15 de marzo y el 30 de abril de 2026.

El aviso contiene:
- el texto íntegro del consentimiento aplicado en la plataforma;
- la información omitida: procedimientos, duración, riesgos, beneficios y carácter facultativo de las respuestas sobre datos sensibles;
- mi condición de doctorando;
- mis datos de contacto y los del Comité;
- el procedimiento para solicitar la supresión de los datos.

Una vez aprobado, el aviso se difundirá por los mismos canales de captación: [grupos de WhatsApp / listas de correo]. Remitiré la constancia de difusión (formato AVP-02).

Anexo: Aviso a los participantes (versión del [fecha]).

Atentamente,

FIRMA: Efrén Venté Noviteño · Doctorando en Educación, UNADE
TXT;
    }

    private function avp02(): string
    {
        return <<<'TXT'
# Constancia de difusión del aviso posterior

El investigador **Efrén Venté Noviteño** deja constancia de que el aviso a los participantes de la encuesta, aprobado por el Comité de Ética en Investigación el [fecha de aprobación], se difundió por los mismos canales utilizados para la captación, así:

## 1. Difusión
| Canal | Grupo o lista | Fecha de envío | N.º de destinatarios | Captura adjunta |
| WhatsApp | [nombre del grupo] | [fecha] | [n] | [Sí / No] |
| WhatsApp | [nombre del grupo] | [fecha] | [n] | [Sí / No] |
| Correo electrónico | [lista] | [fecha] | [n] | [Sí / No] |
| [Otro canal] | [detalle] | [fecha] | [n] | [Sí / No] |

## 2. Verificaciones
[ ] El texto difundido es idéntico al aprobado por el Comité.
[ ] Las capturas adjuntas muestran la fecha del envío y ocultan los nombres y números de los miembros de los grupos.
[ ] Se habilitó el correo de contacto para recibir solicitudes de supresión.

## 3. Solicitudes recibidas tras la difusión
| Fecha | Tipo de solicitud | Atendida el |
| [fecha] | [supresión / información / otra] | [fecha] |

Anexos: capturas de pantalla de cada envío.

FIRMA: Efrén Venté Noviteño · Investigador
TXT;
    }

    private function tcc01(): string
    {
        $filas = '';
        foreach (range(10, 17) as $i => $f) {
            $filas .= '| Estudiante '.($i + 1)." | H{$f} | [rostro visible / no identificable / ambas] | [Sí / No] | [opción aplicada] | [programa] |\n";
        }
        return <<<TXT
# Revisión de autorizaciones y del sitio web del taller de co-creación

En atención a la condición 6 del dictamen, se revisaron las ocho autorizaciones de uso de imagen y de productos del taller de co-creación (Apéndice H, Figuras H10 a H17) y el sitio web del prototipo.

## 1. Descripción del taller en la tesis
La tesis (§3.3.1, «Conflicto de interés») lo describe así: «El taller se desarrolló dentro de una asignatura calificada por el propio investigador; por ello se describe como actividad curricular y no se atribuye a los estudiantes la condición de participantes de investigación.»
[ ] La descripción del Apéndice J y de las demás secciones es coherente con ese texto.

## 2. Revisión de las autorizaciones
Regla aplicada: cuando una autorización tiene casillas contradictorias, se aplica la opción más protectora (rostro no identificable y sin nombre).

| Autorización | Figura | Casillas marcadas sobre la imagen | ¿Contradictorias? | Opción aplicada | Programa académico |
{$filas}
**Programa del estudiante que figura en Ingeniería de Sistemas (Figura H10):** [aclaración: error de diligenciamiento / estudiante de otro programa inscrito en la asignatura / otra].

## 3. Revisión del sitio web del prototipo
- Dirección revisada: [URL del museo virtual]
- Fecha de la revisión: [fecha]

[ ] El sitio no muestra fotografías ni videos de estudiantes.
[ ] El sitio no muestra nombres de estudiantes sin su autorización.
[ ] Los créditos respetan lo autorizado por cada estudiante.
[ ] Se retiró del sitio el siguiente material: [detalle o «ninguno»].

Anexo: capturas del sitio con la fecha de la revisión.

FIRMA: Efrén Venté Noviteño · Investigador
TXT;
    }

    private function dia01(): string
    {
        return <<<'TXT'
# Declaración de uso de herramientas digitales e inteligencia artificial

Yo, **Efrén Venté Noviteño**, doctorando en Educación de UNADE, en atención a la condición 8 del dictamen CEI-UNADE-2026-5 y a la Política PUIA-01 (apartados X, XIII y XIV), declaro:

## 1. Transcripción de las entrevistas
| Registro | Herramienta | Modo | Revisión |
| EC-01b | Transcripción instantánea y notificaciones de sonido (Google, versión 5.0), teléfono Android | [en línea / sin conexión] | Revisión y edición manual (Apéndice K) |
| EC-02 | Igual | [en línea / sin conexión] | Revisión y edición manual (Apéndice K) |
| EC-03 | Igual | [en línea / sin conexión] | Revisión y edición manual (Apéndice K) |

La aplicación convierte la voz en texto mediante reconocimiento automático y, cuando funciona en línea, procesa el audio en los servicios de reconocimiento de voz de Google (tesis, §3.3.1).

## 2. Plataformas externas
[ ] No se subieron archivos de audio a ninguna plataforma externa de transcripción o de inteligencia artificial.
[ ] Se subieron archivos de audio a: [plataforma], el [fecha]. Condiciones de uso de esa plataforma: [resumen]. Los archivos se eliminaron de ella el [fecha] (se adjunta constancia).

## 3. Uso de inteligencia artificial en la redacción y el análisis
En la revisión final de la tesis se usó un asistente de inteligencia artificial (Claude, de Anthropic) para reproducir y recalcular los análisis estadísticos, regenerar las figuras y revisar la redacción. El investigador verificó los resultados y es responsable del contenido (tesis, §3.3.1).
[ ] No se entregaron al asistente datos de identificación de los participantes.
[ ] La tesis incluye esta declaración conforme al apartado X de la Política PUIA-01.

## 4. Otras herramientas
| Herramienta | Uso | ¿Procesó datos personales? |
| vente5.com.co | Formulario de la encuesta | Sí (véase el plan PPD-01) |
| [herramienta] | [uso] | [Sí / No] |

Lugar y fecha: [ciudad], [fecha]

FIRMA: Efrén Venté Noviteño · Investigador
TXT;
    }

    private function rin01(): string
    {
        return <<<'TXT'
# Reporte del incidente de seguridad de 2024

## 1. Descripción del incidente
- **Fecha aproximada:** [fecha o mes de 2024]
- **Lugar:** desplazamientos fluviales y marítimos en zona rural de Buenaventura (registro NR-2024 del inventario, Apéndice J).
- **Qué ocurrió:** pérdida del computador del investigador y de los archivos del trabajo de campo de 2024.
- **Cómo se detectó:** [descripción]

## 2. Información afectada
| Tipo de información | ¿Contenía datos personales? | ¿Estaba cifrada? | ¿Había copia de respaldo? |
| Registros y notas de campo de 2024 | [Sí / No] | [Sí / No] | [Sí / No] |
| Grabaciones de audio | [Sí / No] | [Sí / No] | [Sí / No] |
| Fotografías | [Sí / No] | [Sí / No] | [Sí / No] |
| [Otros archivos] | [Sí / No] | [Sí / No] | [Sí / No] |

**Personas cuyos datos pudieron verse afectados:** [número aproximado y tipo de participante, o «ninguna identificable»].

## 3. Evaluación del riesgo
[Explicar si el equipo tenía contraseña, si los archivos permitían identificar a personas y qué probabilidad hay de que un tercero acceda a ellos.]

## 4. Medidas adoptadas
[ ] Se notificó la pérdida a: [autoridad / institución / nadie, y por qué].
[ ] El material perdido no se reconstruyó ni se usó como evidencia (tesis, §5.3).
[ ] Desde entonces se aplica: cifrado del disco, contraseña, copias de respaldo fuera del lugar del trabajo de campo ([detalle]).

## 5. Valoración
La pérdida redujo la densidad de la triangulación cualitativa, pero no afecta los análisis de los 362 cuestionarios válidos (tesis, §5.3).

FIRMA: Efrén Venté Noviteño · Investigador
TXT;
    }

    private function lim01(): string
    {
        return <<<'TXT'
# Relación de correcciones de la tesis: limitaciones y coherencia documental

En atención a la condición 9 y a la observación 1.3 del dictamen CEI-UNADE-2026-5, se relacionan las correcciones incorporadas en la tesis.

## 1. Limitaciones incorporadas
| Exigencia del Comité | Ubicación en la tesis | Texto incorporado (extracto) |
| La evaluación ética fue posterior al trabajo de campo y el dictamen no es una aprobación previa | §3.3.1, «Evaluación ética posterior al trabajo de campo» | «Ese dictamen no aprueba ni convalida retroactivamente la recolección ya realizada y no constituye una aprobación previa.» |
| Igual, en las limitaciones | §5.3, Limitaciones del estudio | «La primera es que la evaluación ética fue posterior al trabajo de campo […] no constituye una aprobación previa ni convalida esa recolección.» |
| Omisiones de consentimiento en el pilotaje | §3.3.1, «Pilotaje y autorizaciones institucionales», y §5.3 | «En el pilotaje participaron estudiantes de 16 y 17 años sin autorización escrita de sus acudientes, con autorizaciones institucionales verbales ratificadas después de la actividad.» |

## 2. Coherencia documental (observación 1.3)
| Inconsistencia señalada | Corrección | Ubicación | Estado |
| Nivel «Maestría» / «Doctorado» en la solicitud | [corrección en la solicitud] | Solicitud, [apartado] | [Corregido / Pendiente] |
| Fechas de las constancias | [explicación de las fechas] | Apéndice H | [Corregido / Pendiente] |
| «Cuatro expertos» | La tesis menciona dos jueces expertos externos y cinco docentes revisores | §3.3.1 y Apéndice H | [Corregido / Pendiente] |
| «2 sabedores» | [número correcto y aclaración] | Apéndice F | [Corregido / Pendiente] |
| Constancias docentes reemitidas | [explicación] | Apéndice H | [Corregido / Pendiente] |
| «Observación participante» | La tesis aclara que fueron observaciones informales, no una observación participante sistemática, y que no se usan como evidencia | §3.3.2, Apéndice I | Corregido |
| «Diálogo grupal» | [aclaración] | [ubicación] | [Corregido / Pendiente] |

## 3. Apéndice F (condición 5, literal c)
[ ] Se retiró el nombre de Juan Pablo Romero Rentería. Verificación: el nombre no aparece en la versión actual de la tesis.
[ ] Se retiró la mención de «entrevista» con los jueces expertos, salvo autorización escrita.

FIRMA: Efrén Venté Noviteño · Investigador
FIRMA: Dra. Juana Soledad Arriaga Rendón · Directora de tesis
TXT;
    }

    private function crc01(): string
    {
        return <<<'TXT'
# Carta de respuesta al dictamen CEI-UNADE-2026-5

[Ciudad], [fecha]

Señores
**Comité de Ética en Investigación**
Universidad Americana de Europa (UNADE)

**Asunto:** Respuesta a las condiciones del dictamen CEI-UNADE-2026-5 (2 de diciembre de 2026).

Respetados miembros del Comité:

En atención al dictamen de la referencia, notificado el [fecha de notificación], presento la respuesta a cada una de sus condiciones. Los documentos de soporte se relacionan en cada condición con su fecha de firma y su huella digital SHA-256, que permite verificar que no se modificaron después de entregarse.

{{CONDICIONES}}

Quedo atento a sus observaciones.

Atentamente,

FIRMA: Efrén Venté Noviteño · Doctorando en Educación, UNADE
FIRMA: Dra. Juana Soledad Arriaga Rendón · Directora de tesis
TXT;
    }
}
