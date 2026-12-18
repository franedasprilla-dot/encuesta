<?php

namespace Database\Seeders;

use App\Models\Aplicacion;
use App\Models\Guia;
use App\Models\Instrumento;
use App\Models\Juez;
use App\Models\RegistroCampo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Carga el contenido del apartado 3.3 de la tesis (versión «v2 dictamen CEI»):
 * instrucciones, escala Likert 1–5, 13 dimensiones y 50 ítems, fases de validación,
 * revisores y jueces, las tres guías cualitativas y el inventario de campo (Apéndice J).
 */
class InstrumentoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $ins = Instrumento::create([
                'nombre' => 'Cuestionario sobre museos, patrimonio cultural y participación juvenil en Buenaventura',
                'version' => '2026',
                'objetivo' => 'Analizar la relación entre la gestión museológica, la apropiación cultural, la identidad cultural y la participación juvenil en el Distrito de Buenaventura.',
                'instrucciones' => "El siguiente cuestionario busca conocer tu opinión sobre los museos, el patrimonio cultural y la participación juvenil en Buenaventura.\nNo existen respuestas correctas o incorrectas. Responde con sinceridad.\nMarca una sola opción según tu nivel de acuerdo con cada afirmación.",
                'estado' => 'aplicacion',
            ]);

            foreach ([1 => 'Totalmente en desacuerdo', 2 => 'En desacuerdo', 3 => 'Ni de acuerdo ni en desacuerdo', 4 => 'De acuerdo', 5 => 'Totalmente de acuerdo'] as $v => $e) {
                $ins->escala()->create(['valor' => $v, 'etiqueta' => $e]);
            }

            $estructura = [
                ['A', 'Sección A', 'Variable independiente: modelo de gestión museológica y museográfica', [
                    ['A1', 'Museología social y participativa', null, [
                        'MSP1' => 'Los jóvenes deberían participar en la planeación y diseño de los museos de Buenaventura.',
                        'MSP2' => 'Me gustaría que el museo tuviera espacios donde los jóvenes puedan opinar y tomar decisiones.',
                        'MSP3' => 'Las comunidades afrodescendientes deben participar activamente en la construcción del museo.',
                        'MSP4' => 'El museo debe reconocer y valorar los saberes tradicionales de la comunidad local.',
                    ]],
                    ['A2', 'Educación patrimonial y cultural', null, [
                        'EPC1' => 'El museo puede ser un espacio importante para aprender sobre la cultura de Buenaventura.',
                        'EPC2' => 'Los contenidos del museo deberían ser claros y comprensibles para los jóvenes.',
                        'EPC3' => 'Visitar un museo me ayudaría a conocer mejor la historia de mi territorio.',
                        'EPC4' => 'El museo debería trabajar de forma articulada con colegios y universidades del distrito.',
                    ]],
                    ['A3', 'Museografía situada y decolonial', null, [
                        'MSD1' => 'El museo debe representar con respeto la identidad afrodescendiente de Buenaventura.',
                        'MSD2' => 'Los objetos del museo deben explicar su significado dentro de la vida cotidiana de la comunidad.',
                        'MSD3' => 'El museo no debería contar la historia solo desde una visión externa o europea.',
                        'MSD4' => 'El museo debe narrar la historia desde la voz y la experiencia de la comunidad local.',
                    ]],
                    ['A4', 'Innovación tecnológica y mediación cultural', null, [
                        'ITM1' => 'Me interesaría visitar un museo que utilice tecnologías interactivas.',
                        'ITM2' => 'La realidad aumentada o los recursos digitales harían más interesante el aprendizaje en el museo.',
                        'ITM3' => 'El uso de tecnología motivaría a más jóvenes a visitar el museo.',
                        'ITM4' => 'Los recursos digitales ayudan a comprender mejor la cultura local.',
                    ]],
                    ['A5', 'Gestión institucional y gobernanza', null, [
                        'GIG1' => 'Es importante que el museo tenga una organización clara y bien administrada.',
                        'GIG2' => 'El museo debería trabajar de manera articulada con instituciones culturales y educativas.',
                        'GIG3' => 'La comunidad debería participar en las decisiones importantes del museo.',
                        'GIG4' => 'El museo debe informar de manera transparente sobre sus actividades y proyectos.',
                    ]],
                    ['A6', 'Sostenibilidad del sistema museológico', null, [
                        'SSM1' => 'El museo debe contar con recursos suficientes para mantenerse en el tiempo.',
                        'SSM2' => 'El museo debería promover el cuidado del medio ambiente.',
                        'SSM3' => 'Es importante que el museo funcione de manera permanente y continua.',
                        'SSM4' => 'El museo debe generar beneficios culturales y sociales para la comunidad.',
                    ]],
                ]],
                ['B', 'Sección B', 'Variables dependientes: apropiación cultural, participación juvenil, identidad cultural, sostenibilidad cultural y legitimidad social', [
                    ['B1.1', 'Reconocimiento y valoración del patrimonio', 'B1. Apropiación cultural', [
                        'AC1' => 'Conozco el patrimonio cultural de Buenaventura.',
                        'AC2' => 'Valoro los objetos históricos y culturales de mi territorio.',
                        'AC3' => 'Las tradiciones orales, danzas y festividades locales son importantes para mí.',
                    ]],
                    ['B1.2', 'Sentido de pertenencia cultural', 'B1. Apropiación cultural', [
                        'AC4' => 'Me siento identificado(a) con la cultura de Buenaventura.',
                        'AC5' => 'Me siento orgulloso(a) de la identidad cultural de mi territorio.',
                    ]],
                    ['B1.3', 'Uso y apropiación simbólica del museo', 'B1. Apropiación cultural', [
                        'AC6' => 'Me gustaría visitar con frecuencia el museo de Buenaventura.',
                        'AC7' => 'Considero el museo como un espacio importante para la vida cultural de la comunidad.',
                    ]],
                    ['B2', 'Participación juvenil', null, [
                        'PJ1' => 'Participo en actividades culturales realizadas en el distrito.',
                        'PJ2' => 'Me interesaría participar en actividades organizadas por el museo.',
                        'PJ3' => 'Creo que los jóvenes pueden influir en las decisiones de los museos locales.',
                        'PJ4' => 'Me gustaría participar en la creación de contenidos culturales para el museo.',
                        'PJ5' => 'Me siento motivado(a) a involucrarme en proyectos culturales de mi territorio.',
                    ]],
                    ['B3', 'Identidad cultural', null, [
                        'IC1' => 'Reconozco mis raíces culturales afrodescendientes.',
                        'IC2' => 'Valoro las prácticas culturales tradicionales de mi comunidad.',
                        'IC3' => 'Conozco la historia local de Buenaventura.',
                        'IC4' => 'La memoria ancestral es importante para mi identidad personal.',
                        'IC5' => 'Me interesa aprender de los mayores y portadores de tradición de mi comunidad.',
                    ]],
                    ['B4', 'Sostenibilidad cultural', null, [
                        'SC1' => 'Es importante mantener vivas las tradiciones culturales en el tiempo.',
                        'SC2' => 'El museo puede ayudar a preservar la cultura local.',
                        'SC3' => 'La cultura está relacionada con el cuidado del territorio y la naturaleza.',
                        'SC4' => 'La comunidad debe cuidar y proteger el museo como un bien colectivo.',
                    ]],
                    ['B5', 'Legitimidad social del museo', null, [
                        'LS1' => 'Confío en que el museo represente adecuadamente a la comunidad de Buenaventura.',
                        'LS2' => 'El discurso del museo debe ser creíble y respetuoso con la historia local.',
                        'LS3' => 'El museo debe representar de forma justa a todos los grupos sociales del territorio.',
                        'LS4' => 'El museo debe dar voz a comunidades históricamente excluidas.',
                        'LS5' => 'Me sentiría cómodo(a) defendiendo la existencia del museo en mi comunidad.',
                    ]],
                ]],
            ];

            foreach ($estructura as $os => [$cod, $nom, $var, $dims]) {
                $sec = $ins->secciones()->create(['codigo' => $cod, 'nombre' => $nom, 'variable' => $var, 'orden' => $os + 1]);
                foreach ($dims as $od => [$dc, $dn, $constructo, $items]) {
                    $dim = $sec->dimensiones()->create(['codigo' => $dc, 'nombre' => $dn, 'constructo' => $constructo, 'orden' => $od + 1]);
                    $oi = 0;
                    foreach ($items as $ic => $txt) {
                        $dim->items()->create(['codigo' => $ic, 'enunciado' => $txt, 'orden' => ++$oi, 'sensible' => $dc === 'B3']);
                    }
                }
            }

            // ---- Método de validación (cuatro fases) ----
            $fases = [
                [1, 'Versión preliminar desde la matriz de operacionalización', 'Cada dimensión teórica representada por ítems observables, coherentes con las hipótesis y el modelo teórico estructural. Incluye pilotaje exploratorio con 30 jóvenes de 16 a 23 años (agosto–septiembre de 2025); sus respuestas no forman parte de la base analizada.', '2025-08-01', '2025-09-30', 'completada'],
                [2, 'Revisión por docentes y juicio de expertos', 'Cinco docentes revisaron claridad, pertinencia y coherencia (feb.–mar. 2026). Dos jueces expertos externos valoraron las 13 dimensiones en claridad, coherencia y pertinencia (escala 1–4) entre el 16 y el 18 de marzo de 2026; con sus valoraciones se calcula la V de Aiken.', '2026-02-01', '2026-03-18', 'completada'],
                [3, 'Aplicación digital y depuración', 'Aplicación digital y remota (WhatsApp, correo electrónico y otros canales) entre el 15 de marzo y abril de 2026. Revisión uno por uno de los cuestionarios según los criterios de inclusión del apartado 3.2.4.', '2026-03-15', '2026-04-30', 'completada'],
                [4, 'Evaluación psicométrica', 'Confiabilidad interna (alfa de Cronbach y omega de McDonald), componentes principales y conglomerados jerárquicos, y análisis factorial confirmatorio de 13 factores correlacionados (máxima verosimilitud).', null, null, 'completada'],
            ];
            foreach ($fases as [$n, $t, $d, $fi, $ff, $e]) {
                $ins->fases()->create(['numero' => $n, 'titulo' => $t, 'descripcion' => $d, 'fecha_inicio' => $fi, 'fecha_fin' => $ff, 'estado' => $e]);
            }

            $docentes = [
                ['Waldis Natalia Conrado', 'Magíster en Gerencia y Prácticas del Desarrollo', 'Universidad del Pacífico — directora del programa Tecnología en Gestión Hotelera y Turística'],
                ['Eliecer Candelo Viáfara', 'Magíster en Educación e Interculturalidad', 'Universidad del Pacífico'],
                ['Edgar Eduardo Castillo Rodríguez', 'Magíster en Mercadeo y Turismo', 'Universidad del Pacífico'],
                ['Jhon Edier Lerma Riascos', 'Ingeniero industrial, magíster en Gerencia Turística', 'Universidad del Pacífico — programa de Negocios Internacionales'],
                ['Juan Manuel Hurtado Angulo', 'Ingeniero de sistemas, magíster en Ingeniería de Software', 'Universidad del Pacífico — programa de Ingeniería de Sistemas'],
            ];
            foreach ($docentes as [$n, $f, $i]) {
                Juez::create(['instrumento_id' => $ins->id, 'tipo' => 'docente_revisor', 'nombre' => $n, 'formacion' => $f, 'institucion' => $i, 'constancia_firmada' => true]);
            }
            foreach ([
                ['Félix Suárez Reyes', 'Doctor', 'Universidad Tecnológica del Chocó'],
                ['Martha Cecilia Posso Rosero', 'Magíster en Estudios Culturales', 'Universidad del Pacífico y Universidad del Valle'],
            ] as [$n, $f, $i]) {
                Juez::create(['instrumento_id' => $ins->id, 'tipo' => 'juez_experto', 'nombre' => $n, 'formacion' => $f, 'institucion' => $i,
                    'fecha_valoracion' => '2026-03-18', 'concepto' => 'Aplicable', 'constancia_firmada' => true,
                    'observaciones' => 'Valoraciones individuales por dimensión pendientes de digitar desde las constancias (Apéndice H).']);
            }

            // ---- Aplicación de referencia (para la base seudonimizada) ----
            Aplicacion::create([
                'instrumento_id' => $ins->id,
                'nombre' => 'Aplicación digital marzo–abril 2026 (base seudonimizada)',
                'modalidad' => 'digital',
                'canales' => 'Grupos de WhatsApp, correo electrónico y otros canales digitales',
                'fecha_inicio' => '2026-03-15', 'fecha_fin' => '2026-04-30',
                'estado' => 'cerrada',
                'edad_minima' => 18, 'edad_maxima' => 28, 'admite_menores' => false,
                'prefijo_codigo' => 'EVN',
                'consentimiento' => self::consentimiento(),
                'notas' => 'Recolección ya realizada. Los 54 participantes de 14 a 17 años y los 3 menores de 14 o con edad inválida se excluyeron y suprimieron (dictamen CEI-UNADE-2026-5, condición 1; Ley 1581 de 2012, art. 7). Esta app solo guarda la base seudonimizada.',
            ]);

            $this->guias();
            $this->registrosCampo();
        });
    }

    public static function consentimiento(): string
    {
        return <<<'TXT'
Te invitamos a participar en una investigación doctoral sobre museos, patrimonio cultural y participación juvenil en Buenaventura, que estudia la relación entre la gestión de los museos, la apropiación cultural, la identidad cultural y la participación de los jóvenes del Distrito.

Procedimiento y duración: responderás un cuestionario de 50 afirmaciones con una escala de 1 a 5. Toma entre 10 y 15 minutos.
Riesgos y beneficios: el riesgo es mínimo; algunas afirmaciones tratan sobre identidad y raíces afrodescendientes, que son datos sensibles (Ley 1581 de 2012, art. 5). Responder esas afirmaciones es facultativo. No recibirás un pago; los resultados se devolverán a la comunidad.
Confidencialidad: tus respuestas se guardan con un código (seudónimo), separadas de cualquier dato de identificación, y se usan solo con fines académicos. Se conservan como máximo 24 meses y luego se destruyen con acta.
Voluntariedad: puedes retirarte en cualquier momento, sin consecuencia alguna, y pedir la supresión de tus datos indicando tu código.
Menores de edad (14 a 17 años): se requiere la autorización de la madre, el padre o el representante legal, además de tu asentimiento. Sin esa autorización verificada, tus respuestas no se analizan.
Contacto: el investigador (doctorando) y el Comité de Ética en Investigación pueden atender tus dudas por los datos de contacto indicados abajo.
TXT;
    }

    private function guias(): void
    {
        $guias = [
            ['G1', 'Grupo focal con expertos institucionales',
                'Funcionarios culturales, directivos de museos, gestores institucionales, responsables de políticas culturales y educativas, representantes de entidades públicas o privadas del sector cultural.',
                'Analizar las condiciones institucionales, los modelos de gestión museológica y la viabilidad social, educativa y administrativa de un Plan Integral de Gestión Museológica orientado a la juventud de Buenaventura.',
                'Consentimiento informado, confidencialidad institucional, uso académico de la información.', [
                    'Rol institucional del museo' => [
                        ['¿Cómo concibe actualmente la institución el papel del museo en la educación cultural de los jóvenes?', '¿Qué funciones educativas cumple hoy el museo en el distrito?'],
                        ['¿Considera que el museo es visto más como un espacio cultural o educativo?', '¿Qué limitaciones institucionales afectan este rol?']],
                    'Gestión museológica y gobernanza' => [
                        ['¿Qué modelo de gestión museológica predomina actualmente en Buenaventura?', '¿Cómo se toman las decisiones estratégicas en los museos?'],
                        ['¿Existe participación real de la comunidad y de los jóvenes en estas decisiones?', '¿Qué cambios serían necesarios para avanzar hacia una gestión más participativa?']],
                    'Articulación interinstitucional' => [
                        ['¿Cómo se articulan actualmente los museos con el sector educativo y comunitario?', '¿Qué experiencias de trabajo conjunto han sido significativas?'],
                        ['¿Qué obstáculos dificultan una articulación sostenida?', '¿Qué alianzas serían estratégicas para fortalecer la educación patrimonial?']],
                    'Sostenibilidad y viabilidad' => [
                        ['¿Cuáles son los principales retos financieros y operativos de los museos en Buenaventura?', '¿Qué condiciones serían necesarias para la sostenibilidad de un plan museológico integral?'],
                        ['¿Cómo evalúa la viabilidad institucional de una propuesta con enfoque decolonial?', '¿Qué riesgos y oportunidades identifica?']],
                ]],
            ['G2', 'Grupo focal con expertos comunitarios',
                'Líderes comunitarios, portadores de tradición, sabedores ancestrales, artistas locales, integrantes de colectivos culturales afrodescendientes.',
                'Comprender las percepciones comunitarias sobre el museo, el patrimonio vivo y la participación cultural, desde una perspectiva de memoria, identidad y justicia cultural.',
                'Respeto cultural, reconocimiento de saberes, lenguaje inclusivo, devolución de resultados a la comunidad.', [
                    'Patrimonio, memoria e identidad' => [
                        ['¿Qué significa para ustedes el patrimonio cultural de Buenaventura?', '¿Cómo se transmite la memoria y la tradición en la comunidad?'],
                        ['¿Qué saberes considera que no han sido reconocidos institucionalmente?', '¿Qué papel juegan los jóvenes en esta transmisión cultural?']],
                    'Museo y comunidad' => [
                        ['¿Cómo perciben el museo: como un espacio propio o ajeno?', '¿El museo ha representado adecuadamente la historia y cultura local?'],
                        ['¿Se han sentido escuchados o incluidos en procesos museales?', '¿Qué experiencias han sido positivas o negativas?']],
                    'Participación comunitaria' => [
                        ['¿Cómo debería participar la comunidad en la construcción del museo?', '¿Qué formas de participación consideran legítimas y necesarias?'],
                        ['¿Qué riesgos existen de folclorización o exclusión cultural?', '¿Cómo evitar una mirada colonial del patrimonio?']],
                    'Expectativas frente a un museo decolonial' => [
                        ['¿Cómo imaginan un museo construido desde la comunidad?', '¿Qué valores debería promover un museo para los jóvenes?'],
                        ['¿Qué cambios serían prioritarios?', '¿Qué no debería repetir un museo en Buenaventura?']],
                ]],
            ['G3', 'Grupo focal con expertos educativos',
                'Docentes, investigadores, formadores, mediadores culturales, educadores populares, profesionales en educación y cultura.',
                'Analizar el potencial educativo del museo como espacio de aprendizaje, mediación cultural y formación identitaria juvenil.',
                'Consentimiento informado, enfoque pedagógico crítico, uso académico de la información.', [
                    'Educación patrimonial' => [
                        ['¿Cómo entiende la educación patrimonial en contextos como Buenaventura?', '¿Qué aprendizajes puede generar el museo en los jóvenes?'],
                        ['¿Qué diferencia existe entre visitar un museo y aprender en un museo?', '¿Qué competencias culturales se desarrollan?']],
                    'Museo, escuela y juventud' => [
                        ['¿Cómo se relacionan actualmente el museo y la escuela?', '¿Qué papel puede jugar el museo en la educación formal y no formal?'],
                        ['¿Cómo involucrar a jóvenes que no suelen asistir a museos?', '¿Qué metodologías serían más pertinentes?']],
                    'Mediación cultural y tecnologías' => [
                        ['¿Qué estrategias de mediación cultural resultan más efectivas con jóvenes?', '¿Qué potencial tienen las tecnologías interactivas en la educación patrimonial?'],
                        ['¿Qué riesgos existen en el uso acrítico de tecnología?', '¿Cómo asegurar pertinencia cultural y pedagógica?']],
                    'Impacto educativo e identitario' => [
                        ['¿Cómo puede el museo fortalecer la identidad cultural juvenil?', '¿Qué transformaciones educativas podría generar un enfoque decolonial?'],
                        ['¿Qué indicadores permitirían evaluar este impacto?', '¿Qué recomendaciones haría para el diseño del plan museológico?']],
                ]],
        ];
        foreach ($guias as $og => [$cod, $nom, $perfil, $obj, $etica, $cats]) {
            $g = Guia::create(['codigo' => $cod, 'nombre' => $nom, 'tecnica' => 'Grupo focal (aplicada como entrevista semiestructurada individual)',
                'perfil' => $perfil, 'objetivo' => $obj, 'tiempo_estimado' => '90–120 minutos', 'consideraciones_eticas' => $etica, 'orden' => $og + 1]);
            $oc = 0;
            foreach ($cats as $cn => [$principales, $repreguntas]) {
                $c = $g->categorias()->create(['nombre' => $cn, 'orden' => ++$oc]);
                $op = 0;
                foreach ($principales as $t) $c->preguntas()->create(['tipo' => 'principal', 'texto' => $t, 'orden' => ++$op]);
                foreach ($repreguntas as $t) $c->preguntas()->create(['tipo' => 'repregunta', 'texto' => $t, 'orden' => ++$op]);
            }
        }
    }

    private function registrosCampo(): void
    {
        $g1 = Guia::where('codigo', 'G1')->value('id');
        $g2 = Guia::where('codigo', 'G2')->value('id');
        $reg = [
            ['EC-01a', null, 'Luis Gerardo Morales Alzate', 'Historiador y escritor', true, '2024-11-28', null, 'Conversatorio «Contemos Historias», Universidad del Pacífico', '8 fotografías con fecha de captura', 'No aplica', 'Constancia (Fig. H20): nombre, fotografías y cita como comunicación personal', 'conservado', false, 'Sin codificación temática (registro fotográfico)', 'Contexto del conversatorio (Figuras J1 y J2); no sustenta hallazgos'],
            ['EC-01b', $g1, 'Luis Gerardo Morales Alzate', 'Historiador y escritor', true, '2025-11-10', null, 'Entrevista semiestructurada', 'Audio y transcripción automática', 'Editada (Apéndice K)', 'Constancia (Fig. H20)', 'conservado', true, 'Gestión institucional; representación comunitaria; participación; identidad afrodescendiente; pertenencia territorial; mediación cultural; educación patrimonial', 'Los siete hallazgos de la Tabla 11'],
            ['EC-02', $g1, 'Hugo Montenegro Manyoma', 'Historiador y gestor cultural', true, '2026-10-03', null, 'Entrevista semiestructurada', 'Audio y transcripción automática parcial', 'Editada, con fragmentos ininteligibles (Apéndice K)', 'Constancia (Fig. H19)', 'conservado', true, 'Gestión institucional; representación comunitaria; identidad afrodescendiente; pertenencia territorial; mediación cultural; participación', 'Brecha entre museo esperado y vivido; identidad cultural como eje; tecnología y participación'],
            ['EC-03', $g1, 'José Luis Moreno Sinisterra', 'Gestor cultural', true, '2026-10-06', null, 'Entrevista semiestructurada', 'Audio y transcripción automática', 'Editada (Apéndice K)', 'Constancia (Fig. H18)', 'conservado', true, 'Gestión institucional; representación comunitaria; participación', 'Brecha entre museo esperado y vivido; participación juvenil; sostenibilidad del sistema museológico'],
            ['SAB-01', $g2, 'Sabedora (sin nombre)', 'Sabedora y gestora cultural de la zona rural del Distrito', false, '2026-02-12', null, 'Diálogo', 'Síntesis del investigador; fotografías no publicadas', 'No aplica (sin audio)', 'Autorización verbal; sin ratificación escrita (se cita solo por código)', 'conservado', true, 'Identidad afrodescendiente; pertenencia territorial', 'Identidad cultural como eje (síntesis del investigador, sin citas textuales ni nombre)'],
            ['TCC', null, '8 estudiantes de 4.º semestre', 'Tecnología en Gestión Hotelera y Turística', false, null, 'Feb.–mar. 2026', 'Taller de co-creación (actividad curricular)', 'Prototipo 3D, prototipo físico, fotografías y videos', 'No aplica', 'Autorizaciones (Figs. H10 a H17)', 'conservado', true, 'Participación; mediación cultural', 'Participación juvenil; tecnología y participación'],
            ['NR-2024', null, 'Trabajo de campo en zona rural', null, false, null, '2024', 'Registros, grabaciones y fotografías', 'Perdido durante desplazamientos fluviales y marítimos', 'No aplica', 'No aplica', 'no_recuperable', false, null, 'No se reconstruye ni se usa como evidencia'],
            ['NR-2026', null, 'Diálogo con un historiador', 'Historiador (sin autorización escrita para ser nombrado)', false, null, '2026', 'Diálogo', 'Grabación de calidad insuficiente para una transcripción fiable', 'No aplica', 'Sin autorización escrita', 'no_recuperable', false, null, 'No se usa como evidencia'],
        ];
        foreach ($reg as [$cod, $gid, $part, $perfil, $nombreOk, $fecha, $ftxt, $tec, $sop, $trans, $aut, $estado, $evid, $cats, $uso]) {
            RegistroCampo::create([
                'codigo' => $cod, 'guia_id' => $gid, 'participante' => $part, 'perfil' => $perfil, 'nombre_autorizado' => $nombreOk,
                'fecha' => $fecha, 'fecha_texto' => $ftxt, 'tecnica' => $tec, 'soporte' => $sop, 'transcripcion' => $trans,
                'autorizacion' => $aut, 'estado' => $estado, 'evidencia' => $evid, 'categorias_aplicadas' => $cats, 'uso_analitico' => $uso,
            ]);
        }
    }
}
