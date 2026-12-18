<?php

namespace Database\Seeders;

use App\Models\Evidencia;
use App\Models\FaseValidacion;
use App\Models\Fragmento;
use App\Models\Guia;
use App\Models\RegistroCampo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Completa la app con lo que faltaba frente al informe «memoria-patrimonio-buenaventura-informe.md»,
 * tomando siempre el texto de la tesis (fuente autorizada) y no el del informe:
 *  - Pilotaje exploratorio (Apéndice I): ficha, distribución, autorizaciones y Figuras I1–I5.
 *  - Fragmentos de las entrevistas EC-01b, EC-02 y EC-03 con el texto exacto del Apéndice K.
 *  - Pauta de 7 bloques (Juicio de Expertos6.pdf), registrada como guía G4 sin preguntas literales.
 * No se cargan cédulas, fechas de nacimiento ni otros datos personales del informe.
 * Uso: TESIS_MEDIA=<carpeta word/media> php artisan db:seed --class=ComplementoInformeSeeder
 */
class ComplementoInformeSeeder extends Seeder
{
    public function run(): void
    {
        $this->pilotaje();
        $this->fragmentos();
        $this->pautaEc02();
    }

    private function pilotaje(): void
    {
        $f = FaseValidacion::where('numero', 1)->firstOrFail();
        $f->update(['descripcion' => 'Cada dimensión teórica representada por ítems observables, coherentes con las hipótesis y el modelo teórico estructural. '
            .'Incluye el pilotaje exploratorio (agosto–septiembre de 2025, Apéndice I) con 30 jóvenes de 16 a 23 años: 12 estudiantes de grado 11 de la Institución Educativa San Vicente (16 a 19 años), '
            .'12 estudiantes del programa de Turismo de la Universidad del Pacífico (18 a 22 años) y 6 integrantes de asociaciones culturales y sociales, entre ellas la Fundación PSP (19 a 23 años). '
            .'Fue presencial, con preguntas de sondeo y una conversación grupal sobre la comprensión de las preguntas (no fue un grupo focal). '
            .'Se reformularon las dimensiones de innovación tecnológica y mediación cultural, gestión institucional y gobernanza, participación juvenil y sentido de pertenencia cultural (Tabla I3). '
            .'Las respuestas del pilotaje no forman parte de la base analizada. Limitación ética reconocida (§5.3): los estudiantes de 16 y 17 años participaron con asentimiento verbal, sin autorización escrita de sus acudientes; '
            .'las autorizaciones institucionales fueron verbales y se ratificaron por escrito el 17 de noviembre de 2026.']);

        $soportes = [
            ['ref' => 'Apéndice I, Tablas I1 e I2', 'tipo' => 'otro', 'titulo' => 'Ficha técnica y distribución de los participantes del pilotaje',
             'desc' => 'Periodo: agosto y septiembre de 2025. Modalidad presencial. 30 participantes: IE San Vicente, grado 11 (12; 16–19 años); Universidad del Pacífico, Turismo (12; 18–22 años); asociaciones culturales y sociales, incl. Fundación PSP (6; 19–23 años). Respaldo: hojas de respuesta y fotografías parciales; los listados con datos de identificación se destruirán con acta.'],
            ['ref' => 'Apéndice I, autorización 1', 'tipo' => 'constancia', 'fecha' => '2026-11-17', 'titulo' => 'Ratificación escrita de la autorización: Institución Educativa San Vicente (Coordinación Académica)',
             'desc' => 'Ratifica la actividad con 12 estudiantes de grado 11 (16 a 19 años), agosto–septiembre de 2025. Autorización inicial verbal.'],
            ['ref' => 'Apéndice I, autorización 2', 'tipo' => 'constancia', 'fecha' => '2026-11-17', 'titulo' => 'Ratificación escrita de la autorización: Fundación PSP (Dirección)',
             'desc' => 'Ratifica la participación voluntaria de 6 jóvenes de 19 a 23 años en las sesiones exploratorias. Autorización inicial verbal.'],
            ['ref' => 'Apéndice I, autorización 3', 'tipo' => 'constancia', 'fecha' => '2026-11-17', 'titulo' => 'Ratificación escrita de la autorización: Universidad del Pacífico (Dirección del programa de Tecnología en Gestión Hotelera y Turística)',
             'desc' => 'Ratifica el pilotaje con 12 estudiantes y certifica las tres sesiones del taller de co-creación del prototipo «Museo 3D: Mitos y Leyendas del Pacífico» (febrero–marzo de 2026). Autorización inicial verbal.'],
            ['ref' => 'Apéndice I.6', 'tipo' => 'otro', 'titulo' => 'Acta de cierre del pilotaje', 'desc' => '30 jóvenes de 16 a 23 años; dificultades y ajustes del instrumento.'],
            ['ref' => 'Apéndice I, Figura I1', 'tipo' => 'otro', 'img' => 'image48.jpeg', 'titulo' => 'Conversación grupal del pilotaje con estudiantes de la Universidad del Pacífico (rostros ocultos)'],
            ['ref' => 'Apéndice I, Figura I2', 'tipo' => 'otro', 'img' => 'image49.jpeg', 'titulo' => 'Sesión del pilotaje con estudiantes del programa de Turismo de la Universidad del Pacífico (rostros ocultos)'],
            ['ref' => 'Apéndice I, Figura I3', 'tipo' => 'otro', 'img' => 'image50.jpeg', 'titulo' => 'Visita al museo aeroespacial de la Fuerza Aeroespacial Colombiana, Bogotá (fase exploratoria)'],
            ['ref' => 'Apéndice I, Figura I4', 'tipo' => 'otro', 'img' => 'image51.jpeg', 'titulo' => 'Visita al Museo Casa de Moneda, Banco de la República, Bogotá (fase exploratoria)'],
            ['ref' => 'Apéndice I, Figura I5', 'tipo' => 'otro', 'img' => 'image52.jpeg', 'titulo' => 'Recorrido por la colección del Museo Casa de Moneda, Bogotá (fase exploratoria)'],
        ];
        $media = rtrim((string) env('TESIS_MEDIA', ''), '/\\');
        foreach ($soportes as $s) {
            $e = Evidencia::updateOrCreate(['fase_id' => $f->id, 'referencia' => $s['ref']],
                ['tipo' => $s['tipo'], 'titulo' => $s['titulo'], 'descripcion' => $s['desc'] ?? null, 'fecha' => $s['fecha'] ?? null]);
            if (! empty($s['img']) && is_file($origen = $media.DIRECTORY_SEPARATOR.$s['img'])) {
                $fig = trim(strrchr($s['ref'], ' '));
                $destino = "evidencias/tesis_figura_{$fig}.jpeg";
                Storage::disk('local')->put($destino, file_get_contents($origen));
                $e->update(['archivo' => $destino, 'archivo_nombre' => "Figura {$fig}.jpeg"]);
            }
        }
    }

    private function fragmentos(): void
    {
        $datos = json_decode(file_get_contents(__DIR__.'/data/fragmentos_apendice_k.json'), true);
        Fragmento::where('ubicacion', 'like', 'Apéndice K.%')->delete();
        foreach ($datos as $d) {
            if (mb_strlen($d['texto']) < 100) continue; // saludos de apertura
            $r = RegistroCampo::where('codigo', $d['registro'])->firstOrFail();
            Fragmento::create([
                'registro_id' => $r->id, 'categoria_id' => null, 'categoria_emergente' => $d['seccion'],
                'texto' => $d['texto'], 'ubicacion' => $d['ubicacion'],
                // Dictamen CEI cond. 5b: en EC-01 y EC-02 las casillas de cita se llenaron después de la firma; no citables hasta confirmar.
                'cita_autorizada' => true, // citable solo si el registro queda «ratificado» (Fragmento::citable)
            ]);
        }
    }

    private function pautaEc02(): void
    {
        $g = Guia::updateOrCreate(['codigo' => 'G4'], [
            'nombre' => 'Pauta temática de entrevista en profundidad (7 bloques)',
            'tecnica' => 'Entrevista en profundidad',
            'perfil' => 'Sabedores, historiadores y gestores culturales de Buenaventura',
            'objetivo' => 'Contrastar los hallazgos del estudio con la experiencia de los portadores de tradición y con la fundamentación de la defensa doctoral.',
            'tiempo_estimado' => null,
            'consideraciones_eticas' => 'Consentimiento informado y ratificación escrita para nombrar al entrevistado y publicar la transcripción editada.',
            'orden' => 4,
        ]);
        $bloques = ['Trayectoria y lugar de enunciación', 'Trasegar histórico y cultural', 'Folclor y patrimonio vivo',
            'Museología y museografía en el Pacífico', 'Mirada decolonial', 'Jóvenes, educación patrimonial e identidad', 'Contraste con los hallazgos de la tesis'];
        foreach ($bloques as $i => $b) {
            $g->categorias()->updateOrCreate(['nombre' => 'Bloque '.($i + 1).'. '.$b], ['orden' => $i + 1]);
        }
    }
}
