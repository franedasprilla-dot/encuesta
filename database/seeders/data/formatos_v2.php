<?php
// Formatos del dictamen, versión 2 (18/12/2026): datos verificados en la tesis, el dictamen, el archivo clave,
// las autorizaciones H10–H17 y el sitio del prototipo. Lo que va entre [corchetes] es un dato que falta escribir;
// las líneas ____ se llenan a mano al firmar.
$L = '______________________';
$F = 'Buenaventura, ____ de ______________ de 20____';
return [

'PPD-01' => <<<TXT
# Plan de protección de datos personales

**Proyecto:** Educación patrimonial, identidad cultural y museología social en jóvenes de Buenaventura. Bases para un Plan Integral de Gestión Museológica y Museográfica desde un enfoque decolonial.
**Investigador:** Efrén Venté Noviteño, doctorando en Educación (UNADE). **Directora de tesis:** Dra. Juana Soledad Arriaga Rendón.
**Marco normativo:** Ley 1581 de 2012 y Decreto 1377 de 2013 (Colombia); dictamen CEI-UNADE-2026-5, condición 2.
**Versión:** 1 · {$F}

## 1. Responsable y encargados del tratamiento
- **Responsable del tratamiento:** [responsable del tratamiento: el investigador o UNADE].
- **Contacto para ejercer derechos:** [correo del investigador] · [teléfono del investigador].
- **Encargado (plataforma de captura):** vente5.com.co. Proveedor de alojamiento: [proveedor del hosting de vente5.com.co]. Ubicación de los servidores: [país y ciudad de los servidores].
- **Directora de tesis y Comité de Ética:** acceden solo a información seudonimizada o agregada.

## 2. Inventario de datos
| Dato | Origen | Identifica | Finalidad | Dónde se guarda |
| Respuestas al cuestionario (50 ítems, escala 1–5) | Encuesta digital, 15 mar.–30 abr. 2026 | No (código EVN) | Análisis estadístico de la tesis | App local de gestión y base_seudonimizada_tesis_EVN.xlsx |
| Edad y grupo de edad | Encuesta, Sección A | No por sí solos | Caracterización de la muestra | Igual que las respuestas |
| Nombre, domicilio, número de documento, firma electrónica | Pasos 1 a 3 de la plataforma | Sí | Consentimiento y control de duplicados | vente5.com.co y participantes.csv |
| Opiniones sobre identidad y raíces afrodescendientes (ítem IC1, entre otros) | Encuesta | Dato sensible | Dimensión de identidad cultural | Igual que las respuestas |
| Archivo clave código EVN – identificador de la plataforma | Elaborado por el investigador | Sí (indirecto) | Atender solicitudes de retiro o supresión | CONFIDENCIAL_clave_y_supresion_EVN.xlsx |
| Audios, transcripciones y fotografías de entrevistas | Trabajo de campo cualitativo | Sí | Análisis cualitativo | Archivo del investigador |
| Formularios y listados del pilotaje | Pilotaje ago.–sep. 2025 | Véase el acta ACD-01 | Registro de la actividad | Archivo físico del investigador |

## 3. Separación de los datos de identificación
- Las respuestas se analizan con un código seudónimo (EVN-001 a EVN-492), nunca con el nombre o el documento.
- Los datos de identificación (nombre, domicilio, documento, firma) se conservan separados de las respuestas y no se incluyen en la tesis, sus anexos ni en las bases que se entregan al jurado.
- La tabla de correspondencia código–identificador se guarda aparte, con acceso restringido al investigador, solo para atender solicitudes de retiro o supresión.
- En la app de gestión, los datos de identidad de aplicaciones futuras se guardan cifrados y solo los ve el perfil Administrador.

## 4. Datos sensibles
Las opiniones sobre identidad y raíces afrodescendientes son datos sensibles (Ley 1581, art. 5). Se analizan solo de forma agregada y no se publican resultados que permitan identificar a una persona. En aplicaciones futuras su respuesta es facultativa.

## 5. Menores de edad
Los 54 participantes de 14 a 17 años (48 sin datos del representante y 6 con autorización no verificable) se excluyeron de todos los análisis, tablas, figuras y anexos. Sus registros, los 3 de menores de 14 años o con edad inválida y los 2 sin respuestas al cuestionario (59 en total) se suprimen de la plataforma y de todas las copias, con el acta ACS-01. La base analizada no contiene menores: 362 jóvenes de 18 a 28 años.

## 6. Plazos de conservación
| Dato | Plazo | Al vencer |
| Respuestas seudonimizadas de la encuesta | 24 meses desde el cierre (hasta el 30/04/2028) | Destrucción con acta o anonimización irreversible |
| Datos de identificación de la encuesta | Hasta separar y verificar la base | Destrucción con acta |
| Registros de menores y registros inválidos (59) | Supresión inmediata | Acta ACS-01 |
| Archivo clave | Hasta cerrar el estudio y atender solicitudes de supresión (máximo 24 meses) | Destrucción con acta |
| Audios y transcripciones de entrevistas | [ ] 24 meses  [ ] 5 años (unificar con lo firmado por los entrevistados) | Destrucción con acta |
| Formularios y listados del pilotaje con datos de identificación | Destrucción inmediata | Acta ACD-01 |

## 7. Medidas de seguridad
- La app de gestión funciona en el equipo local del investigador, con usuarios, contraseñas, perfiles (Administrador, Investigador, Consulta) y registro de auditoría de cada acción.
- Los datos de identidad se guardan cifrados (AES-256) dentro de la app; la llave de cifrado se guarda aparte.
- Equipo del investigador con contraseña y disco cifrado: [ ] Sí  [ ] No · Herramienta: {$L}
- Copias de respaldo cifradas: frecuencia {$L} · medio {$L}
- Las grabaciones no se suben a plataformas externas de transcripción o IA sin informar a los participantes (declaración DIA-01).
- Incidente previo: pérdida de un computador en 2024 (reporte RIN-01).

## 8. Personas con acceso
| Persona | Acceso |
| Investigador | Todos los datos |
| Directora de tesis | Base seudonimizada y resultados agregados |
| Jurado | Base seudonimizada y copias sin datos personales; nunca datos personales |
| Comité de Ética | Documentación del procedimiento; datos personales solo si los requiere para verificar |

## 9. Derechos de los titulares
Cualquier participante puede conocer, actualizar, rectificar o pedir la supresión de sus datos y retirar su participación sin consecuencia alguna, escribiendo a [correo del investigador]. La respuesta se dará en un máximo de 15 días hábiles. El aviso posterior a los participantes informa este procedimiento.

## 10. Destrucción
Al vencer cada plazo, los datos se borran de forma segura (borrado permanente en la plataforma, eliminación de copias y vaciado de la papelera; trituración del papel) y se levanta un acta con fecha, datos destruidos, medio y firma del investigador y de un testigo.

FIRMA: Efrén Venté Noviteño · Investigador
FIRMA: Dra. Juana Soledad Arriaga Rendón · Directora de tesis
TXT,

'ACS-01' => <<<TXT
# Acta de supresión de registros de menores de edad y registros inválidos

En Buenaventura, el ____ de ______________ de 20____, siendo las ________, el investigador **Efrén Venté Noviteño**, doctorando en Educación de UNADE, en cumplimiento de la condición 1 del dictamen CEI-UNADE-2026-5 del Comité de Ética en Investigación, deja constancia de la supresión de los siguientes registros recogidos en la encuesta digital del 15 de marzo al 30 de abril de 2026:

## 1. Registros suprimidos
| Grupo | Cantidad | Motivo |
| Participantes de 14 a 17 años sin datos del representante legal | 48 | Sin autorización del representante |
| Participantes de 14 a 17 años con campos del representante diligenciados | 6 | Autorización no verificable (en 2 casos se consignaron los datos del propio participante) |
| Participantes menores de 14 años o con edad inválida | 3 | Fuera de la población y sin autorización |
| Registros sin respuestas al cuestionario | 2 | Registro incompleto |
| **Total** | **59** | |

El listado de los 59 identificadores de la plataforma figura en la hoja «registros_a_suprimir» del archivo clave, que se imprime aparte como anexo y no contiene nombres.

## 2. Lugares de los que se suprimieron
[ ] Base de datos de la plataforma vente5.com.co (registros de participantes y respuestas)
[ ] Módulo de reportes de la plataforma (reportes «Rango de menores de 14» y «Rango de 14 a 18»)
[ ] Archivo participantes.csv
[ ] Archivo respuestas.csv
[ ] Copias de respaldo de la plataforma. Ubicación: {$L}
[ ] Copias en correo electrónico, memorias USB o almacenamiento en la nube. Detalle: {$L}
[ ] Otras copias. Detalle: {$L}

## 3. Procedimiento
Los registros se borraron de forma permanente mediante:
[ ] Consulta de borrado en la base de datos de la plataforma
[ ] Opción de eliminación del panel de administración de la plataforma
[ ] Borrado seguro de archivos y vaciado de la papelera
Verificación posterior (consulta o reporte en que se comprobó que ya no aparecen): ________________________________________________________________

## 4. Datos conservados
La base seudonimizada usada en la tesis no contiene registros de menores: el análisis principal se realiza con 362 participantes de 18 a 28 años, y las respuestas de los 130 mayores de 28 años se analizan aparte como información complementaria.

## 5. Archivo clave
Tras la supresión, se eliminaron del archivo clave las filas de los 59 registros suprimidos: [ ] Sí  [ ] No · Motivo: {$L}

FIRMA: Efrén Venté Noviteño · Investigador responsable
FIRMA: Nombre: {$L} · Testigo / administrador técnico de la plataforma
FIRMA: Dra. Juana Soledad Arriaga Rendón · Visto bueno de la directora de tesis
TXT,

'CNF-EC01' => null, 'CNF-EC02' => null, // se ajustan abajo con reemplazos

'RAT-SAB01' => <<<TXT
# Ratificación escrita del consentimiento informado

**Registro:** SAB-01 (diálogo del 12 de febrero de 2026)
**Participante:** {$L}{$L}

Yo, ________________________________________, identificada con documento n.º ____________________, declaro que el 12 de febrero de 2026 participé en un diálogo con el investigador Efrén Venté Noviteño, doctorando en Educación de UNADE, dentro del proyecto «Educación patrimonial, identidad cultural y museología social en jóvenes de Buenaventura», y que di mi autorización de forma verbal.

Se me ha explicado que el propósito del diálogo fue conocer saberes sobre el patrimonio cultural de Buenaventura; que no hubo grabación de audio; que el investigador elaboró una síntesis escrita; que las fotografías no se publican; y que la información se usa solo con fines académicos.

## Ratifico y autorizo
[ ] Ratifico el consentimiento verbal que di el 12 de febrero de 2026.
[ ] Autorizo que la síntesis del diálogo se use en la tesis.
[ ] Autorizo que se publique mi nombre completo.
[ ] Prefiero que mis aportes se identifiquen solo con el código SAB-01.
[ ] Autorizo el uso de fotografías en las que aparezco.
[ ] No autorizo el uso de fotografías en las que aparezco.

Sé que puedo retirar esta autorización en cualquier momento, sin consecuencia alguna, escribiendo a [correo del investigador]. Esta ratificación no incluye nuevas preguntas ni una nueva entrevista.

Lugar y fecha: {$F}

FIRMA: Firma de la participante · SAB-01
FIRMA: Efrén Venté Noviteño · Investigador
TXT,

'ACD-01' => <<<TXT
# Acta de revisión y destrucción de formularios y listados del pilotaje

En Buenaventura, el ____ de ______________ de 20____, el investigador **Efrén Venté Noviteño**, en cumplimiento de la condición 7 del dictamen CEI-UNADE-2026-5 (observación 5.1), deja constancia de la revisión de los formularios y listados del pilotaje exploratorio realizado entre agosto y septiembre de 2025 con 30 jóvenes de 16 a 23 años: 12 estudiantes de grado 11 de la I. E. San Vicente, 12 estudiantes de la Universidad del Pacífico y 6 jóvenes de la Fundación PSP.

## 1. Material revisado
| Documento | Institución | N.º de hojas | ¿Contiene nombres, documentos o firmas? |
| Formularios de preguntas de sondeo | I. E. San Vicente | ______ | [ ] Sí  [ ] No |
| Formularios de preguntas de sondeo | Universidad del Pacífico | ______ | [ ] Sí  [ ] No |
| Formularios de preguntas de sondeo | Fundación PSP | ______ | [ ] Sí  [ ] No |
| Listados de asistencia | I. E. San Vicente | ______ | [ ] Sí  [ ] No |
| Listados de asistencia | Universidad del Pacífico | ______ | [ ] Sí  [ ] No |
| Listados de asistencia | Fundación PSP | ______ | [ ] Sí  [ ] No |

## 2. Material destruido
Se destruyó el material que contenía nombres, documentos, firmas u otros datos de identificación de los participantes, mediante:
[ ] Trituración
[ ] Incineración
[ ] Borrado seguro (archivos digitales)
Antes de la destrucción se conservó, sin datos personales, únicamente el texto de las preguntas de sondeo en blanco y el conteo agregado de participantes.

## 3. Material conservado
[ ] Ninguno, además de lo indicado en el punto 2.
[ ] Otro: ________________________________________________________________

FIRMA: Efrén Venté Noviteño · Investigador
FIRMA: Nombre: {$L} · Testigo
TXT,

'COR-03' => <<<TXT
# Relación de correcciones: caracterización de los datos

En atención a la condición 3 del dictamen, se sustituyó la caracterización de los datos como confidenciales o anónimos por la descripción real del tratamiento (datos identificables seudonimizados mediante códigos) y se reconoció el tratamiento de datos sensibles.

## 1. Correcciones en la tesis
| Ubicación | Texto anterior (versión «TESIS EFREN AJUSTADA») | Texto corregido (versión actual) |
| §3.3.1, consideraciones éticas | «…se preservó la confidencialidad de las respuestas, que se analizaron con códigos asignados a los 551 registros de la plataforma (P001 a P551; los análisis usan solo los 416 códigos de la muestra depurada, sin nombres ni documentos de identidad…» | «El formulario recogía datos de identificación (nombre, domicilio, número de documento y firma), por lo que el cuestionario no fue anónimo, y opiniones sobre identidad y raíces afrodescendientes (ítem IC1, entre otros), que constituyen datos sensibles según el artículo 5 de la Ley 1581 de 2012.» |
| §3.3.1, consideraciones éticas | Sin mención de la separación de los datos de identificación | «Los datos de identificación se separaron de las respuestas: la base de análisis es seudonimizada, con códigos EVN-001 a EVN-492, y la tabla de correspondencia se conserva aparte, con acceso restringido al investigador, solo para atender solicitudes de retiro o supresión.» |

## 2. Correcciones en la solicitud de evaluación ética
| Apartado de la solicitud | Texto anterior | Texto corregido |
| ______________________ | ________________________________ | «Datos identificables seudonimizados mediante códigos (EVN-001 a EVN-492); se tratan datos sensibles (origen étnico).» |
| ______________________ | ________________________________ | ________________________________ |

## 3. Verificación
[ ] Se revisó la tesis completa y no quedan menciones a un cuestionario «anónimo».
[ ] Se revisó la solicitud corregida y no quedan menciones a un cuestionario «anónimo».
[ ] La tesis reconoce expresamente el tratamiento de datos sensibles (origen étnico).

FIRMA: Efrén Venté Noviteño · Investigador
TXT,

'AVP-01' => <<<TXT
# Oficio de remisión del aviso posterior a los participantes

{$F}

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

Una vez aprobado, el aviso se difundirá por los mismos canales de captación: los grupos de WhatsApp y los correos electrónicos por los que se compartió el enlace de la encuesta. Remitiré la constancia de difusión (formato AVP-02).

Anexo: Aviso a los participantes.

Atentamente,

FIRMA: Efrén Venté Noviteño · Doctorando en Educación, UNADE
TXT,

'AVP-02' => <<<TXT
# Constancia de difusión del aviso posterior

El investigador **Efrén Venté Noviteño** deja constancia de que el aviso a los participantes de la encuesta, aprobado por el Comité de Ética en Investigación el ____ de ______________ de 20____, se difundió por los mismos canales utilizados para la captación (grupos de WhatsApp y correos electrónicos), así:

## 1. Difusión
| Canal | Grupo o lista | Fecha de envío | N.º de destinatarios | Captura adjunta |
| WhatsApp | ______________________ | ____/____/______ | ______ | [ ] Sí  [ ] No |
| WhatsApp | ______________________ | ____/____/______ | ______ | [ ] Sí  [ ] No |
| WhatsApp | ______________________ | ____/____/______ | ______ | [ ] Sí  [ ] No |
| Correo electrónico | ______________________ | ____/____/______ | ______ | [ ] Sí  [ ] No |
| Otro: __________ | ______________________ | ____/____/______ | ______ | [ ] Sí  [ ] No |

## 2. Verificaciones
[ ] El texto difundido es idéntico al aprobado por el Comité.
[ ] Las capturas adjuntas muestran la fecha del envío y ocultan los nombres y números de los miembros de los grupos.
[ ] Se habilitó el correo de contacto para recibir solicitudes de supresión.

## 3. Solicitudes recibidas tras la difusión
| Fecha | Tipo de solicitud | Atendida el |
| ____/____/______ | [ ] Supresión  [ ] Información  [ ] Otra | ____/____/______ |
| ____/____/______ | [ ] Supresión  [ ] Información  [ ] Otra | ____/____/______ |

Anexos: capturas de pantalla de cada envío.

FIRMA: Efrén Venté Noviteño · Investigador
TXT,

'TCC-01' => <<<TXT
# Revisión de autorizaciones y del sitio web del taller de co-creación

En atención a la condición 6 del dictamen, se revisaron las ocho autorizaciones de uso académico de imágenes, registros y producciones del taller de co-creación (Apéndice H, Figuras H10 a H17), firmadas en Buenaventura el 20 y el 26 de octubre de 2026, y el sitio web del prototipo.

## 1. Descripción del taller en la tesis
La tesis (§3.3.1, «Conflicto de interés») lo describe así: «El taller se desarrolló dentro de una asignatura calificada por el propio investigador; por ello se describe como actividad curricular y no se atribuye a los estudiantes la condición de participantes de investigación.»
[ ] La descripción del Apéndice G, del Apéndice J y de las demás secciones es coherente con ese texto.

## 2. Revisión de las autorizaciones
Regla aplicada: cuando una autorización tiene casillas contradictorias o en blanco, se aplica la opción más protectora (rostro no identificable; aportes citados solo con código).

| Autorización | Figura | Imagen (casillas marcadas) | Nombre (casillas marcadas) | ¿Contradictoria? | Opción aplicada | Programa escrito en el formulario |
| Estudiante 1 | H10 | Rostro visible | Citar con nombre | No | Rostro visible; con nombre | Ingeniería de Sistemas |
| Estudiante 2 | H11 | Rostro visible | Citar con nombre | No | Rostro visible; con nombre | Gestión Hotelera y Turística |
| Estudiante 3 | H12 | Rostro visible y rostro no identificable | Citar con nombre | **Sí** | **Rostro no identificable**; con nombre | Gestión en Hotelería y Turismo |
| Estudiante 4 | H13 | Rostro visible y rostro no identificable | Citar con nombre | **Sí** | **Rostro no identificable**; con nombre | Gestión Hotelera y Turística |
| Estudiante 5 | H14 | Rostro visible | Citar con nombre | No | Rostro visible; con nombre | T. G. Hotelera y Turística |
| Estudiante 6 | H15 | Rostro visible y rostro no identificable | Ninguna marcada | **Sí** | **Rostro no identificable; solo código** | T. G. H. Turística |
| Estudiante 7 | H16 | Rostro visible | Citar con nombre | No | Rostro visible; con nombre | Gestión en Hotelería y Turismo (5.º semestre) |
| Estudiante 8 | H17 | Rostro no identificable | Citar con nombre | No | Rostro no identificable; con nombre | Tecnología en G. H. Turística (4.º semestre) |

**Resultado:** 3 autorizaciones con casillas contradictorias (H12, H13 y H15) y 1 sin opción de nombre (H15). En la tesis todos los rostros se pixelaron y el nombre de quien no autorizó su cita se omite, lo que equivale a la opción más protectora para las ocho.

**Otras observaciones de la revisión:**
- **Programa (Figura H10):** el formulario dice «Ingeniería de Sistemas». Aclaración: [ ] El estudiante pertenece a Ingeniería de Sistemas y cursó la asignatura de Mercadeo Turístico  [ ] Error de diligenciamiento  [ ] Otra: ______________________
- **Semestre (Figura H16):** el formulario dice 5.º semestre; la tesis habla de 8 estudiantes de 4.º semestre. Aclaración: ______________________
- **Contacto para revocar:** en ninguna de las ocho autorizaciones quedó escrito un correo o teléfono para revocar la autorización (el campo está en blanco o con trazos). Medida: [ ] Se entregará a cada estudiante el correo [correo del investigador]  [ ] Otra: ______________________
- **Texto del formulario:** dice «cuatro tres secciones»; la tesis indica tres sesiones.

## 3. Revisión del sitio web del prototipo
- Dirección revisada: https://museo-lauris.vercel.app/ (citada en el Apéndice G)
- Revisión preliminar en la app de gestión (18/12/2026): el sitio carga 12 imágenes cuyos archivos corresponden a personajes de mitos y leyendas (La Tunda, La Patasola, El Duende, La Madremonte, El Riviel, La Madreagua, El Mohán, El Bambero, La Llorona, La Mula Herrada, La Viuda, El Diablo del Monte); el texto visible no contiene nombres ni créditos de estudiantes.
- Revisión visual del investigador: ____ de ______________ de 20____

[ ] El sitio no muestra fotografías ni videos de estudiantes.
[ ] El sitio no muestra nombres de estudiantes sin su autorización.
[ ] La narración y la música no identifican a estudiantes sin su autorización.
[ ] Se retiró del sitio el siguiente material: ______________________  [ ] Ninguno

Anexo: capturas del sitio con la fecha de la revisión.

FIRMA: Efrén Venté Noviteño · Investigador
TXT,

'DIA-01' => <<<TXT
# Declaración de uso de herramientas digitales e inteligencia artificial

Yo, **Efrén Venté Noviteño**, doctorando en Educación de UNADE, en atención a la condición 8 del dictamen CEI-UNADE-2026-5 y a la Política PUIA-01 (apartados X, XIII y XIV), declaro:

## 1. Transcripción de las entrevistas
| Registro | Fecha | Herramienta | Modo de funcionamiento | Revisión |
| EC-01b | 10 nov. 2025 | Transcripción instantánea y notificaciones de sonido (Google, versión 5.0), teléfono Android | [ ] En línea  [ ] Sin conexión | Revisión y edición manual (Apéndice K) |
| EC-02 | 3 oct. 2026 | Igual | [ ] En línea  [ ] Sin conexión | Revisión y edición manual (Apéndice K) |
| EC-03 | 6 oct. 2026 | Igual | [ ] En línea  [ ] Sin conexión | Revisión y edición manual (Apéndice K) |

La aplicación convierte la voz en texto mediante reconocimiento automático y, cuando funciona en línea, procesa el audio en los servicios de reconocimiento de voz de Google (tesis, §3.3.1).

## 2. Plataformas externas
[ ] No se subieron archivos de audio a ninguna plataforma externa de transcripción o de inteligencia artificial.
[ ] Se subieron archivos de audio a: ______________________ el ____/____/______. Los archivos se eliminaron de ella el ____/____/______ (se adjunta constancia).

## 3. Uso de inteligencia artificial en la redacción y el análisis
En la revisión final de la tesis se usó un asistente de inteligencia artificial (Claude, de Anthropic) para reproducir y recalcular los análisis estadísticos, regenerar las figuras y revisar la redacción. El investigador verificó los resultados y es responsable del contenido (tesis, §3.3.1).
[ ] No se entregaron al asistente datos de identificación de los participantes.
[ ] La tesis incluye esta declaración conforme al apartado X de la Política PUIA-01 (§3.3.1, «Uso de herramientas digitales e inteligencia artificial»).

## 4. Otras herramientas que trataron datos personales
| Herramienta | Uso | ¿Procesó datos personales? |
| vente5.com.co | Formulario de la encuesta | Sí (véase el plan PPD-01) |
| WhatsApp y correo electrónico | Difusión del enlace de la encuesta | Sí (números y correos de los grupos) |
| ______________________ | ______________________ | [ ] Sí  [ ] No |

Lugar y fecha: {$F}

FIRMA: Efrén Venté Noviteño · Investigador
TXT,

'RIN-01' => <<<TXT
# Reporte del incidente de seguridad de 2024

## 1. Descripción del incidente
- **Fecha aproximada:** ______________________ de 2024
- **Lugar:** desplazamientos fluviales y marítimos en zona rural de Buenaventura (registro NR-2024 del inventario, Apéndice J).
- **Qué ocurrió:** pérdida del computador del investigador y de los archivos del trabajo de campo de 2024 (registros, grabaciones y fotografías).
- **Cómo se detectó:** ________________________________________________________________

## 2. Información afectada
| Tipo de información | ¿Contenía datos personales? | ¿Estaba cifrada? | ¿Había copia de respaldo? |
| Registros y notas de campo de 2024 | [ ] Sí  [ ] No | [ ] Sí  [ ] No | [ ] Sí  [ ] No |
| Grabaciones de audio | [ ] Sí  [ ] No | [ ] Sí  [ ] No | [ ] Sí  [ ] No |
| Fotografías | [ ] Sí  [ ] No | [ ] Sí  [ ] No | [ ] Sí  [ ] No |
| Otros: __________________ | [ ] Sí  [ ] No | [ ] Sí  [ ] No | [ ] Sí  [ ] No |

**Personas cuyos datos pudieron verse afectados:** número aproximado ______ · tipo de participante ______________________

## 3. Evaluación del riesgo
- ¿El equipo tenía contraseña? [ ] Sí  [ ] No
- ¿Los archivos permitían identificar a personas? [ ] Sí  [ ] No
- ¿Hay indicios de que un tercero accediera a ellos? [ ] Sí  [ ] No

## 4. Medidas adoptadas
[ ] Se notificó la pérdida a: ______________________  [ ] No se notificó, porque: ______________________
[ ] El material perdido no se reconstruyó ni se usó como evidencia (tesis, §5.3).
[ ] Desde entonces se aplica: cifrado del disco, contraseña y copias de respaldo fuera del lugar del trabajo de campo.

## 5. Valoración
La pérdida redujo la densidad y la amplitud interpretativa de la triangulación cualitativa, pero no afecta los análisis de los 362 cuestionarios válidos (tesis, §5.3).

Lugar y fecha: {$F}

FIRMA: Efrén Venté Noviteño · Investigador
TXT,

'LIM-01' => <<<TXT
# Relación de correcciones de la tesis: limitaciones y coherencia documental

En atención a la condición 9 y a las observaciones 1.2, 1.3 y 5.1 del dictamen CEI-UNADE-2026-5, se relacionan las correcciones incorporadas en la tesis y las aclaraciones solicitadas.

## 1. Limitaciones incorporadas (observación 1.2)
| Exigencia del Comité | Ubicación en la tesis | Texto incorporado (extracto) |
| La evaluación ética fue posterior al trabajo de campo y el dictamen no es una aprobación previa | §3.3.1, «Evaluación ética posterior al trabajo de campo» | «Ese dictamen no aprueba ni convalida retroactivamente la recolección ya realizada y no constituye una aprobación previa.» |
| Igual, en las limitaciones | §5.3, Limitaciones del estudio | «La primera es que la evaluación ética fue posterior al trabajo de campo […] no constituye una aprobación previa ni convalida esa recolección.» |
| Omisiones de consentimiento en el pilotaje | §3.3.1, «Pilotaje y autorizaciones institucionales», y §5.3 | «En el pilotaje participaron estudiantes de 16 y 17 años sin autorización escrita de sus acudientes, con autorizaciones institucionales verbales ratificadas después de la actividad.» |

## 2. Aclaración de las incoherencias (observación 1.3)
| Incoherencia señalada | Aclaración | Ubicación | Estado |
| La solicitud marca el nivel «Maestría» | El estudio corresponde al Doctorado en Educación; se corrige en la solicitud. | Solicitud corregida | [ ] Corregido |
| Constancias de los entrevistados: octubre o noviembre de 2026 | Son dos documentos distintos: las constancias de participación se firmaron el 3 y el 6 de octubre de 2026 (Figuras H18 a H20) y las ratificaciones del consentimiento el 16 y el 17 de noviembre de 2026 (Figuras H21 a H23). | Apéndice H, Tabla H | [ ] Aclarado |
| «Juicio de cuatro expertos» en el informe de la directora | Hubo 2 jueces expertos externos (Dr. Félix Suárez Reyes y Mg. Martha Cecilia Posso Rosero) y 5 docentes revisores de la Universidad del Pacífico. | §3.3.1, Apéndices F y H | [ ] Aclarado |
| «2 sabedores» en el Apéndice F | Participó una sabedora (SAB-01). La versión actual del Apéndice F dice «una sabedora (SAB-01)». | Apéndice F, nota de la Tabla F1 | Corregido |
| Constancias de validación docente reemitidas en noviembre | Las constancias actuales (Figuras H1 a H5) tienen fecha 18 nov. 2026 y señalan el periodo «febrero–marzo de 2026». Motivo de la reemisión: ________________________________________________ | Apéndice H | [ ] Aclarado |

## 3. «Observación participante» y «diálogo grupal» (observación 5.1)
| Término | Aclaración | Ubicación | Estado |
| «Observación participante» | La tesis aclara que en la fase exploratoria hubo observaciones informales, no una observación participante sistemática, y que no se usan como evidencia. | §3.3.2 y Apéndice I | Corregido |
| «Diálogo grupal» en el pilotaje | La versión anterior describía el pilotaje como «preguntas de sondeo sencillas y diálogo grupal»; la versión actual ya no usa esa expresión. | Apéndice I | Corregido |

## 4. Apéndice F (condición 5, literal c)
[ ] Se retiró el nombre de Juan Pablo Romero Rentería (verificado: no aparece en la versión actual de la tesis).
[ ] Se retiró la mención de «entrevista» con los jueces expertos (la versión actual dice «Consulta y juicio de expertos sobre el instrumento»).

FIRMA: Efrén Venté Noviteño · Investigador
FIRMA: Dra. Juana Soledad Arriaga Rendón · Directora de tesis
TXT,
];
