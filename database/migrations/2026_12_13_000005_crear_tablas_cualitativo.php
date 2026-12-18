<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 5: guías cualitativas (categorías, preguntas y repreguntas) y trabajo de campo
 * (inventario de registros y codificación de fragmentos).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guias', function (Blueprint $t) {
            $t->id();
            $t->string('codigo', 10)->unique();
            $t->string('nombre');
            $t->string('tecnica')->default('Grupo focal');
            $t->text('perfil')->nullable();
            $t->text('objetivo')->nullable();
            $t->string('tiempo_estimado', 60)->nullable();
            $t->text('consideraciones_eticas')->nullable();
            $t->unsignedSmallInteger('orden')->default(0);
            $t->timestamps();
        });

        Schema::create('guia_categorias', function (Blueprint $t) {
            $t->id();
            $t->foreignId('guia_id')->constrained('guias')->cascadeOnDelete();
            $t->string('nombre');
            $t->unsignedSmallInteger('orden')->default(0);
        });

        Schema::create('guia_preguntas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('categoria_id')->constrained('guia_categorias')->cascadeOnDelete();
            $t->enum('tipo', ['principal', 'repregunta'])->default('principal');
            $t->text('texto');
            $t->unsignedSmallInteger('orden')->default(0);
        });

        Schema::create('registros_campo', function (Blueprint $t) {
            $t->id();
            $t->string('codigo', 20)->unique();      // EC-01b, SAB-01, TCC…
            $t->foreignId('guia_id')->nullable()->constrained('guias')->nullOnDelete();
            $t->string('participante');              // nombre o descripción (si no hay autorización, solo perfil)
            $t->string('perfil')->nullable();
            $t->boolean('nombre_autorizado')->default(false);
            $t->date('fecha')->nullable();
            $t->string('fecha_texto', 40)->nullable(); // para rangos («Feb.–mar. 2026»)
            $t->string('tecnica');
            $t->string('soporte')->nullable();
            $t->string('transcripcion')->nullable();
            $t->string('autorizacion')->nullable();
            $t->enum('estado', ['conservado', 'no_recuperable'])->default('conservado');
            $t->boolean('evidencia')->default(true);   // se usa como evidencia analítica
            $t->text('categorias_aplicadas')->nullable();
            $t->text('uso_analitico')->nullable();
            $t->text('notas')->nullable();
            $t->timestamps();
        });

        Schema::create('fragmentos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('registro_id')->constrained('registros_campo')->cascadeOnDelete();
            $t->foreignId('categoria_id')->nullable()->constrained('guia_categorias')->nullOnDelete();
            $t->string('categoria_emergente')->nullable();
            $t->text('texto');
            $t->string('ubicacion', 60)->nullable(); // minuto, página…
            $t->boolean('cita_autorizada')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fragmentos');
        Schema::dropIfExists('registros_campo');
        Schema::dropIfExists('guia_preguntas');
        Schema::dropIfExists('guia_categorias');
        Schema::dropIfExists('guias');
    }
};
