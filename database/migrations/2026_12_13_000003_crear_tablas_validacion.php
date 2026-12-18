<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 3: método de validación: fases, revisores/jueces y valoraciones por dimensión (V de Aiken).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fases_validacion', function (Blueprint $t) {
            $t->id();
            $t->foreignId('instrumento_id')->constrained('instrumentos')->cascadeOnDelete();
            $t->unsignedTinyInteger('numero');
            $t->string('titulo');
            $t->text('descripcion')->nullable();
            $t->date('fecha_inicio')->nullable();
            $t->date('fecha_fin')->nullable();
            $t->enum('estado', ['pendiente', 'en_curso', 'completada'])->default('pendiente');
        });

        Schema::create('jueces', function (Blueprint $t) {
            $t->id();
            $t->foreignId('instrumento_id')->constrained('instrumentos')->cascadeOnDelete();
            $t->enum('tipo', ['docente_revisor', 'juez_experto'])->default('juez_experto');
            $t->string('nombre');
            $t->string('formacion')->nullable();
            $t->string('institucion')->nullable();
            $t->date('fecha_valoracion')->nullable();
            $t->string('concepto', 60)->nullable(); // aplicable / aplicable con ajustes / no aplicable
            $t->boolean('constancia_firmada')->default(false);
            $t->text('observaciones')->nullable();
            $t->timestamps();
        });

        Schema::create('valoraciones_juez', function (Blueprint $t) {
            $t->id();
            $t->foreignId('juez_id')->constrained('jueces')->cascadeOnDelete();
            $t->foreignId('dimension_id')->constrained('dimensiones')->cascadeOnDelete();
            $t->unsignedTinyInteger('claridad')->nullable();
            $t->unsignedTinyInteger('coherencia')->nullable();
            $t->unsignedTinyInteger('pertinencia')->nullable();
            $t->text('observacion')->nullable();
            $t->unique(['juez_id', 'dimension_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('valoraciones_juez');
        Schema::dropIfExists('jueces');
        Schema::dropIfExists('fases_validacion');
    }
};
