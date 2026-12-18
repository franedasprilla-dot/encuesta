<?php

namespace Database\Seeders;

use App\Models\Dictamen;
use App\Models\DocumentoSoporte;
use Illuminate\Database\Seeder;

/** Borradores de los documentos que pide el dictamen CEI-UNADE-2026-5 (no sobrescribe los ya editados). */
class DocumentosSoporteSeeder extends Seeder
{
    public function run(): void
    {
        $d = Dictamen::where('folio', 'CEI-UNADE-2026-5')->firstOrFail();
        $cond = fn (int $n) => $d->condiciones()->where('numero', $n)->value('id');
        $docs = [
            ['PPD-01', 2, 'Plan de protección de datos personales', null, $this->plan()],
            ['ACS-01', 1, 'Acta de supresión de registros de menores de edad', null, $this->actaSupresion()],
            ['CNF-EC01', 5, 'Confirmación de usos autorizados (EC-01)', 'Luis Gerardo Morales Alzate', $this->confirmacion('EC-01a y EC-01b', 'Luis Gerardo Morales Alzate', '16 de noviembre de 2026')],
            ['CNF-EC02', 5, 'Confirmación de usos autorizados (EC-02)', 'Hugo Montenegro Manyoma', $this->confirmacion('EC-02', 'Hugo Montenegro Manyoma', '17 de noviembre de 2026')],
            ['RAT-SAB01', 5, 'Ratificación escrita del consentimiento (SAB-01)', 'Sabedora (SAB-01)', $this->ratificacionSabedora()],
            ['ACD-01', 7, 'Acta de destrucción de listados y formularios del pilotaje', null, $this->actaDestruccion()],
        ];
        foreach ($docs as $i => [$codigo, $n, $titulo, $dest, $texto]) {
            DocumentoSoporte::firstOrCreate(['codigo' => $codigo], [
                'condicion_id' => $cond($n), 'titulo' => $titulo, 'destinatario' => $dest, 'contenido' => $texto, 'orden' => $i + 1,
            ]);
        }
    }

    private function plan(): string
    {
        return <<<'TXT'
# Plan de protección de datos personales

**Proyecto:** Educación patrimonial, identidad cultural y museología social en jóvenes de Buenaventura. Bases para un Plan Integral de Gestión Museológica y Museográfica desde un enfoque decolonial.
**Investigador:** Efrén Venté Noviteño, doctorando en Educación (UNADE). **Directora de tesis:** Dra. Juana Soledad Arriaga Rendón.
**Marco normativo:** Ley 1581 de 2012 y Decreto 1377 de 2013 (Colombia); Reglamento General de Protección de Datos (UE) 2016/679, en lo aplicable a UNADE; dictamen CEI-UNADE-2026-5, condición 2.
**Versión:** 1 · [fecha]

## 1. Responsable y encargados del tratamiento
- **Responsable del tratamiento:** [Efrén Venté Noviteño, como investigador / UNADE — confirmar con la universidad quién asume la responsabilidad].
- **Contacto para ejercer derechos:** [correo del investigador] · [teléfono].
- **Encargado (plataforma de captura):** vente5.com.co. Proveedor de alojamiento: [nombre del proveedor de hosting]. Ubicación de los servidores: [país / ciudad]. Terceros con acceso técnico: [administrador del sitio / ninguno].
- **Directora de tesis y Comité de Ética:** acceden solo a información seudonimizada o agregada.

## 2. Inventario de datos
| Dato | Origen | Identifica | Finalidad | Dónde se guarda |
| Respuestas al cuestionario (50 ítems, escala 1–5) | Encuesta digital mar.–abr. 2026 | No (código EVN) | Análisis estadístico de la tesis | App local de gestión y base_seudonimizada_tesis_EVN.xlsx |
| Edad, grupo de edad, sexo, nivel educativo | Encuesta, Sección A | No por sí solos | Caracterización de la muestra | Igual que las respuestas |
| Nombre, domicilio, número de documento, firma electrónica | Pasos 1 a 3 de la plataforma | Sí | Consentimiento y control de duplicados | vente5.com.co y participantes.csv |
| Respuestas sobre identidad étnica (B3) | Encuesta | Dato sensible | Dimensión de identidad cultural | Igual que las respuestas; respuesta facultativa |
| Archivo clave código EVN – identificador | Elaborado por el investigador | Sí (indirecto) | Atender solicitudes de supresión | CONFIDENCIAL_clave_y_supresion_EVN.xlsx |
| Audios, transcripciones y fotografías de entrevistas | Trabajo de campo cualitativo | Sí | Análisis cualitativo | Archivo del investigador |
| Listados del pilotaje | Pilotaje ago.–sep. 2025 | [Sí / No — verificar] | Registro de asistencia | Archivo físico del investigador |

## 3. Separación de los datos de identificación
- Las respuestas se analizan con un código seudónimo (EVN-001…), nunca con el nombre o el documento.
- Los datos de identificación (nombre, domicilio, documento, firma) se conservan separados de las respuestas y no se incluyen en la tesis, sus anexos ni en las bases que se entregan al jurado.
- El archivo clave que une código e identificador se guarda cifrado, en un medio distinto de la base de respuestas, y solo lo abre el investigador.
- En la app de gestión los datos de identidad de aplicaciones nuevas se guardan cifrados y solo los ve el perfil Administrador.

## 4. Datos sensibles
Las afirmaciones sobre origen étnico e identidad afrodescendiente son datos sensibles (Ley 1581, art. 5). Su respuesta fue y es facultativa; se analizan solo de forma agregada y no se publican resultados que permitan identificar a una persona.

## 5. Menores de edad
Se excluyen del análisis y se suprimen los registros de los 48 participantes de 14 a 17 años sin autorización del representante y los 3 registros de menores de 14 años o con edad inválida (Acta ACS-01). Los 6 menores con datos del representante se reportan solo de forma agregada; [explicar cómo se verificó la autorización].

## 6. Plazos de conservación
| Dato | Plazo | Al vencer |
| Respuestas seudonimizadas de la encuesta | 24 meses desde el cierre (hasta el 30/04/2028) | Destrucción con acta o anonimización irreversible |
| Datos de identificación de la encuesta | Hasta separar y verificar la base (máximo [fecha]) | Destrucción con acta |
| Registros de menores sin autorización | Supresión inmediata | Acta ACS-01 |
| Archivo clave | Hasta cerrar el estudio y atender solicitudes de supresión | Destrucción con acta |
| Audios y transcripciones de entrevistas | [24 meses / 5 años — unificar con lo firmado por los entrevistados] | Destrucción con acta |
| Listados del pilotaje | Destrucción inmediata si identifican | Acta ACD-01 |

## 7. Medidas de seguridad
- Equipo del investigador con contraseña y disco cifrado ([BitLocker / otro]).
- La app de gestión funciona en el equipo local, con usuarios, contraseñas, perfiles (Administrador, Investigador, Consulta) y registro de auditoría de cada acción.
- Datos de identidad cifrados (AES-256) dentro de la app; la llave de cifrado se guarda aparte.
- Copias de respaldo: [frecuencia], en [medio], cifradas. Nunca en servicios públicos sin cifrar.
- Las grabaciones no se suben a plataformas externas de transcripción o IA sin informar a los participantes (condición 8).
- Incidente previo: pérdida de un computador en 2024 (véase el reporte de incidente). Medidas adoptadas: [describir].

## 8. Personas con acceso
| Persona | Acceso |
| Investigador | Todos los datos |
| Directora de tesis | Base seudonimizada y resultados agregados |
| Jurado | Solo resultados agregados y la base seudonimizada si la solicita; nunca datos personales |
| Comité de Ética | Documentación del procedimiento; datos personales solo si lo requiere para verificar |

## 9. Derechos de los titulares
Cualquier participante puede conocer, actualizar, rectificar o pedir la supresión de sus datos y retirar su participación sin consecuencia alguna, escribiendo a [correo del investigador]. La respuesta se dará en un máximo de 15 días hábiles. El aviso posterior a los participantes informa este procedimiento.

## 10. Destrucción
Al vencer cada plazo, los datos se borran de forma segura (borrado permanente en la plataforma, eliminación de copias y vaciado de papelera; trituración del papel) y se levanta un acta con fecha, datos destruidos, medio y firma del investigador y de un testigo.

FIRMA: Efrén Venté Noviteño · Investigador
FIRMA: Dra. Juana Soledad Arriaga Rendón · Directora de tesis
TXT;
    }

    private function actaSupresion(): string
    {
        return <<<'TXT'
# Acta de supresión de registros de menores de edad

En [ciudad], el [día] de [mes] de [año], siendo las [hora], el investigador **Efrén Venté Noviteño**, doctorando en Educación de UNADE, en cumplimiento de la condición 1 del dictamen CEI-UNADE-2026-5 del Comité de Ética en Investigación, deja constancia de la supresión de los siguientes registros recogidos en la encuesta digital de marzo–abril de 2026:

## 1. Registros suprimidos
| Grupo | Cantidad | Motivo |
| Participantes de 14 a 17 años sin datos del representante legal | 48 | Sin autorización del representante |
| Participantes menores de 14 años o con edad inválida | 3 | Fuera de la población y sin autorización |
| **Total** | **51** | |

El listado de identificadores suprimidos figura en el anexo, que se imprime aparte desde el archivo clave (hoja «registros_a_suprimir») y no contiene nombres.

## 2. Lugares de los que se suprimieron
[ ] Base de datos de la plataforma vente5.com.co (registros de participantes y respuestas)
[ ] Módulo de reportes de la plataforma (reportes «Rango de menores de 14» y «Rango de 14 a 18»)
[ ] Archivo participantes.csv
[ ] Archivo respuestas.csv
[ ] Copias de respaldo de la plataforma: [ubicación]
[ ] Copias en correo electrónico, memorias USB o almacenamiento en la nube: [detalle]
[ ] Otras copias: [detalle]

## 3. Procedimiento
Los registros se borraron de forma permanente mediante [describir: consulta de borrado en la base de datos / opción de eliminación del panel / borrado seguro de archivos y vaciado de la papelera]. Se verificó después que no aparecen en ninguna consulta ni reporte, con el resultado siguiente: [resultado de la verificación].

## 4. Datos conservados
La base seudonimizada usada en la tesis no contiene registros de menores: el análisis principal se realiza con [368 / 362] participantes de 18 a 28 años. Los 6 menores con datos del representante se reportan solo de forma agregada.

## 5. Archivo clave
Tras la supresión, se eliminaron del archivo clave las filas de los registros suprimidos: [ ] Sí  [ ] No (motivo: [motivo]).

FIRMA: Efrén Venté Noviteño · Investigador responsable
FIRMA: [Nombre] · Testigo / administrador técnico de la plataforma
FIRMA: Dra. Juana Soledad Arriaga Rendón · Visto bueno de la directora de tesis
TXT;
    }

    private function confirmacion(string $registro, string $nombre, string $fecha): string
    {
        return <<<TXT
# Confirmación de los usos autorizados en la ratificación del consentimiento

**Participante:** {$nombre}
**Registro:** {$registro} (entrevista del componente cualitativo)
**Ratificación inicial firmada el:** {$fecha}

Yo, **{$nombre}**, identificado(a) con documento n.º [número], declaro que el {$fecha} firmé la ratificación de mi consentimiento informado para el uso de la entrevista que concedí al investigador Efrén Venté Noviteño, doctorando en Educación de UNADE.

El Comité de Ética en Investigación observó que algunas casillas de ese documento se marcaron después de mi firma. Por eso, con este documento confirmo o rechazo cada uso. Lo que no marque aquí no se usará.

## Usos que autorizo
[ ] **Citas textuales:** autorizo que se citen textualmente fragmentos de mi entrevista en la tesis y en publicaciones académicas derivadas.
[ ] **Aprobación de la transcripción:** he revisado la transcripción de mi entrevista y la apruebo como fiel a lo que dije.
[ ] **Nombre completo:** autorizo que se publique mi nombre completo junto a mis aportes.
[ ] **Solo un código:** prefiero que no se publique mi nombre y que mis aportes se identifiquen solo con un código ({$registro}).

## Declaración
Firmo este documento libremente. Sé que puedo retirar esta autorización en cualquier momento, sin consecuencia alguna, escribiendo a [correo del investigador]. Este documento se limita a confirmar lo ya autorizado: no incluye nuevas preguntas ni una nueva entrevista.

Lugar y fecha: [ciudad], [día] de [mes] de [año]

FIRMA: {$nombre} · Participante
FIRMA: Efrén Venté Noviteño · Investigador
TXT;
    }

    private function ratificacionSabedora(): string
    {
        return <<<'TXT'
# Ratificación escrita del consentimiento informado

**Participante:** [nombre de la sabedora]
**Registro:** SAB-01 (diálogo del 12 de febrero de 2026)

Yo, **[nombre de la sabedora]**, identificada con documento n.º [número], declaro que el 12 de febrero de 2026 participé en un diálogo con el investigador Efrén Venté Noviteño, doctorando en Educación de UNADE, dentro del proyecto «Educación patrimonial, identidad cultural y museología social en jóvenes de Buenaventura», y que di mi autorización de forma verbal.

Se me ha explicado que el propósito del diálogo fue conocer saberes sobre el patrimonio cultural de Buenaventura; que no hubo grabación de audio; que el investigador elaboró una síntesis escrita; que las fotografías no se publican; y que la información se usa solo con fines académicos.

## Ratifico y autorizo
[ ] Ratifico el consentimiento verbal que di el 12 de febrero de 2026.
[ ] Autorizo que la síntesis del diálogo se use en la tesis.
[ ] Autorizo que se publique mi nombre completo.
[ ] Prefiero que mis aportes se identifiquen solo con el código SAB-01.
[ ] Autorizo el uso de fotografías en las que aparezco.
[ ] No autorizo el uso de fotografías en las que aparezco.

Sé que puedo retirar esta autorización en cualquier momento, sin consecuencia alguna, escribiendo a [correo del investigador]. Esta ratificación no incluye nuevas preguntas ni una nueva entrevista.

Lugar y fecha: [ciudad], [día] de [mes] de [año]

FIRMA: [nombre de la sabedora] · Participante
FIRMA: Efrén Venté Noviteño · Investigador
TXT;
    }

    private function actaDestruccion(): string
    {
        return <<<'TXT'
# Acta de destrucción de listados y formularios del pilotaje

En [ciudad], el [día] de [mes] de [año], el investigador **Efrén Venté Noviteño**, en cumplimiento de la condición 7 del dictamen CEI-UNADE-2026-5, deja constancia de la revisión y destrucción de los listados y formularios del pilotaje exploratorio realizado entre agosto y septiembre de 2025 con 30 jóvenes de la I. E. San Vicente, la Universidad del Pacífico y la Fundación PSP.

## 1. Material revisado
| Documento | Institución | N.º de hojas | ¿Contiene datos que identifican? |
| [Listado de asistencia] | [Institución] | [n] | [Sí / No] |
| [Formularios de preguntas de sondeo] | [Institución] | [n] | [Sí / No] |
| [Otro] | [Institución] | [n] | [Sí / No] |

## 2. Material destruido
Se destruyó el material que contenía nombres, documentos, firmas u otros datos de identificación de los participantes, mediante [trituración / incineración / borrado seguro]. Antes de la destrucción se conservó, sin datos personales, únicamente: [las preguntas de sondeo en blanco / el conteo agregado de participantes].

## 3. Material conservado
[Describir lo que se conserva y por qué, o indicar «Ninguno».]

FIRMA: Efrén Venté Noviteño · Investigador
FIRMA: [Nombre] · Testigo
TXT;
    }
}
