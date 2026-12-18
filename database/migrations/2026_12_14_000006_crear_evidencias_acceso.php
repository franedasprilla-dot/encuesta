<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 6: evidencia de cómo accedieron los participantes (encuesta y trabajo de campo),
 * incluida la recolección ya cerrada que se hizo en la plataforma del estudio.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aplicaciones', function (Blueprint $t) {
            $t->string('plataforma')->nullable()->after('canales');      // dónde se respondió
            $t->string('enlace_original', 500)->nullable()->after('plataforma'); // enlace que recibieron los participantes
            $t->text('procedimiento_acceso')->nullable()->after('enlace_original'); // pasos que siguió el participante
            $t->json('embudo')->nullable()->after('procedimiento_acceso');  // [{etapa, n}] depuración de registros
        });

        Schema::table('registros_campo', function (Blueprint $t) {
            $t->text('convocatoria')->nullable()->after('autorizacion'); // cómo se contactó y accedió el participante
        });

        Schema::create('evidencias', function (Blueprint $t) {
            $t->id();
            $t->foreignId('aplicacion_id')->nullable()->constrained('aplicaciones')->cascadeOnDelete();
            $t->foreignId('registro_id')->nullable()->constrained('registros_campo')->cascadeOnDelete();
            $t->string('tipo', 40);          // captura_formulario, convocatoria, reporte_plataforma, consentimiento, constancia, otro
            $t->string('titulo');
            $t->text('descripcion')->nullable();
            $t->date('fecha')->nullable();
            $t->string('referencia')->nullable(); // p. ej. «Apéndice D, Figura D1»
            $t->string('archivo')->nullable();     // ruta en storage/app/private/evidencias
            $t->string('archivo_nombre')->nullable();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evidencias');
        Schema::table('registros_campo', fn (Blueprint $t) => $t->dropColumn('convocatoria'));
        Schema::table('aplicaciones', fn (Blueprint $t) => $t->dropColumn(['plataforma', 'enlace_original', 'procedimiento_acceso', 'embudo']));
    }
};
