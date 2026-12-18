<?php

namespace Database\Seeders;

use App\Models\Aplicacion;
use App\Models\Evidencia;
use App\Models\RegistroCampo;
use Illuminate\Database\Seeder;

/**
 * Evidencia del acceso de los participantes tal como la documenta la tesis
 * (Tabla 3, Apéndices D, E, H y J). Los archivos se adjuntan después desde la app.
 */
class EvidenciasSeeder extends Seeder
{
    public function run(): void
    {
        $app = Aplicacion::orderBy('id')->first();
        if ($app && ! $app->evidencias()->exists()) {
            $app->update([
                'plataforma' => 'Plataforma del estudio (formulario en línea)',
                'procedimiento_acceso' => "1. El participante recibía el enlace al formulario por WhatsApp, correo electrónico u otro canal digital.\n2. Paso 1: consentimiento informado (obligatorio).\n3. Paso 2: información sobre los objetivos del proyecto.\n4. Paso 3: declaración de voluntad con firma electrónica. Sin estos tres pasos no se habilitaba el cuestionario.\n5. Cuestionario de 50 afirmaciones (secciones A y B) con escala Likert 1–5.\n6. Dudas: canales de contacto por correo electrónico y WhatsApp durante el periodo de aplicación.",
                'embudo' => [
                    ['etapa' => 'Registros en la plataforma', 'n' => 551],
                    ['etapa' => 'Sin respuestas al cuestionario', 'n' => 2],
                    ['etapa' => 'Cuestionarios completos (50 ítems)', 'n' => 549],
                    ['etapa' => 'Excluidos: menores de 14 años o edad inválida', 'n' => 3],
                    ['etapa' => 'Mayores de 28 años (contraste, fuera de la muestra)', 'n' => 130],
                    ['etapa' => 'Jóvenes de 14 a 28 años', 'n' => 416],
                    ['etapa' => 'Excluidos: 14 a 17 años sin autorización verificable (suprimidos)', 'n' => 54],
                    ['etapa' => 'Muestra analizada (18 a 28 años)', 'n' => 362],
                ],
            ]);
            $items = [
                ['convocatoria', 'Difusión del enlace por grupos de WhatsApp y correo electrónico', 'Mensaje con el que se compartió el enlace del formulario.', null],
                ['consentimiento', 'Paso 1: consentimiento informado', 'Pantalla del formulario en la plataforma del estudio.', 'Apéndice D, Figura D1'],
                ['captura_formulario', 'Paso 2: información sobre los objetivos del proyecto', null, 'Apéndice D, Figura D2'],
                ['consentimiento', 'Paso 3: declaración de voluntad y firma electrónica', null, 'Apéndice D, Figura D3'],
                ['captura_formulario', 'Sección A del cuestionario en la plataforma (instrucciones, escala y primeras dimensiones)', null, 'Apéndice D, Figura D4'],
                ['reporte_plataforma', 'Reporte de la plataforma: grupo de 19 a 22 años', null, 'Apéndice E, Figura E1'],
                ['reporte_plataforma', 'Reporte de la plataforma: grupo de 23 a 28 años', null, 'Apéndice E, Figura E2'],
                ['reporte_plataforma', 'Reporte de la plataforma: mayores de 28 años (no forman parte de la muestra)', null, 'Apéndice E, Figura E3'],
            ];
            foreach ($items as [$tipo, $titulo, $desc, $ref]) {
                $app->evidencias()->create(['tipo' => $tipo, 'titulo' => $titulo, 'descripcion' => $desc, 'referencia' => $ref]);
            }
        }

        $campo = [
            'EC-01a' => ['Conversatorio «Contemos Historias» realizado en la Universidad del Pacífico.', [['constancia', 'Constancia de participación (nombre, fotografías y cita)', 'Apéndice H, Figura H20'], ['otro', 'Fotografías del conversatorio', 'Apéndice J, Figuras J1 y J2']]],
            'EC-01b' => [null, [['constancia', 'Constancia firmada y ratificación del consentimiento', 'Apéndice H, Figura H20']]],
            'EC-02' => [null, [['constancia', 'Constancia firmada y ratificación del consentimiento', 'Apéndice H, Figura H19']]],
            'EC-03' => [null, [['constancia', 'Constancia firmada y ratificación del consentimiento', 'Apéndice H, Figura H18']]],
            'TCC' => ['Actividad curricular de la asignatura Mercadeo Turístico (Tecnología en Gestión Hotelera y Turística, Universidad del Pacífico): tres sesiones entre febrero y marzo de 2026.', [['constancia', 'Autorizaciones de uso de productos e imágenes de los estudiantes', 'Apéndice H, Figuras H10 a H17']]],
        ];
        foreach ($campo as $codigo => [$conv, $evs]) {
            $r = RegistroCampo::where('codigo', $codigo)->first();
            if (! $r || $r->evidencias()->exists()) continue;
            if ($conv && ! $r->convocatoria) $r->update(['convocatoria' => $conv]);
            foreach ($evs as [$tipo, $titulo, $ref]) $r->evidencias()->create(['tipo' => $tipo, 'titulo' => $titulo, 'referencia' => $ref]);
        }
    }
}
