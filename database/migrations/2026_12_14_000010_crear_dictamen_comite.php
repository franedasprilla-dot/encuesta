<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Paso 10: dictamen del Comité de Ética, condiciones, aviso posterior, conservación y ratificaciones. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dictamenes', function (Blueprint $t) {
            $t->id();
            $t->string('folio', 60)->unique();
            $t->date('fecha_emision');
            $t->date('fecha_notificacion')->nullable();
            $t->enum('resultado', ['favorable', 'favorable_condicionado', 'pendiente_correccion', 'no_favorable', 'exento']);
            $t->string('riesgo', 40)->nullable();
            $t->unsignedSmallInteger('plazo_dias_habiles')->nullable();
            $t->date('fecha_limite')->nullable();
            $t->boolean('autoriza_recoleccion')->default(false);
            $t->text('resumen')->nullable();
            $t->string('archivo')->nullable();
            $t->string('archivo_nombre')->nullable();
            $t->timestamps();
        });
        Schema::create('dictamen_condiciones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dictamen_id')->constrained('dictamenes')->cascadeOnDelete();
            $t->unsignedTinyInteger('numero');
            $t->string('titulo');
            $t->text('descripcion');
            $t->enum('estado', ['pendiente', 'en_curso', 'cumplida', 'no_aplica'])->default('pendiente');
            $t->text('respuesta')->nullable();
            $t->date('fecha_cumplimiento')->nullable();
            $t->timestamps();
            $t->unique(['dictamen_id', 'numero']);
        });
        Schema::create('avisos_participantes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dictamen_id')->constrained('dictamenes')->cascadeOnDelete();
            $t->foreignId('aplicacion_id')->nullable()->constrained('aplicaciones')->nullOnDelete();
            $t->longText('texto');
            $t->enum('estado', ['borrador', 'sometido', 'aprobado', 'difundido'])->default('borrador');
            $t->date('sometido_at')->nullable();
            $t->date('aprobado_at')->nullable();
            $t->date('difundido_at')->nullable();
            $t->string('canales')->nullable();
            $t->timestamps();
        });
        Schema::create('conservacion_datos', function (Blueprint $t) {
            $t->id();
            $t->string('dato');
            $t->boolean('identifica')->default(false);
            $t->string('ubicacion')->nullable();
            $t->string('responsable')->nullable();
            $t->string('plazo')->nullable();
            $t->date('fecha_prevista')->nullable();
            $t->enum('estado', ['conservado', 'por_suprimir', 'suprimido'])->default('conservado');
            $t->date('suprimido_at')->nullable();
            $t->text('notas')->nullable();
            $t->unsignedSmallInteger('orden')->default(0);
            $t->timestamps();
        });
        Schema::table('evidencias', function (Blueprint $t) {
            $t->foreignId('condicion_id')->nullable()->after('fase_id')->constrained('dictamen_condiciones')->cascadeOnDelete();
            $t->foreignId('conservacion_id')->nullable()->after('condicion_id')->constrained('conservacion_datos')->cascadeOnDelete();
        });
        Schema::table('registros_campo', function (Blueprint $t) {
            $t->enum('ratificacion', ['ratificada', 'por_confirmar', 'sin_ratificacion', 'no_aplica'])->default('no_aplica')->after('autorizacion');
            $t->string('herramienta_transcripcion')->nullable()->after('transcripcion');
        });
    }

    public function down(): void
    {
        Schema::table('registros_campo', fn (Blueprint $t) => $t->dropColumn(['ratificacion', 'herramienta_transcripcion']));
        Schema::table('evidencias', function (Blueprint $t) {
            $t->dropConstrainedForeignId('conservacion_id');
            $t->dropConstrainedForeignId('condicion_id');
        });
        Schema::dropIfExists('conservacion_datos');
        Schema::dropIfExists('avisos_participantes');
        Schema::dropIfExists('dictamen_condiciones');
        Schema::dropIfExists('dictamenes');
    }
};
