<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 2: el instrumento (cuestionario Likert): instrucciones, escala, secciones, dimensiones e ítems.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instrumentos', function (Blueprint $t) {
            $t->id();
            $t->string('nombre');
            $t->string('version', 30)->default('1.0');
            $t->text('objetivo')->nullable();
            $t->string('titulo_instrucciones')->default('Instrucciones al encuestado');
            $t->text('instrucciones');
            $t->string('titulo_escala')->default('Escala de respuesta (Likert 1–5)');
            $t->enum('estado', ['borrador', 'validacion', 'aplicacion', 'cerrado'])->default('borrador');
            $t->timestamps();
        });

        Schema::create('escala_opciones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('instrumento_id')->constrained('instrumentos')->cascadeOnDelete();
            $t->unsignedTinyInteger('valor');
            $t->string('etiqueta', 80);
            $t->unique(['instrumento_id', 'valor']);
        });

        Schema::create('secciones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('instrumento_id')->constrained('instrumentos')->cascadeOnDelete();
            $t->string('codigo', 10);
            $t->string('nombre');
            $t->string('variable')->nullable(); // p. ej. «Variable independiente: modelo de gestión museológica»
            $t->unsignedSmallInteger('orden')->default(0);
            $t->unique(['instrumento_id', 'codigo']);
        });

        Schema::create('dimensiones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('seccion_id')->constrained('secciones')->cascadeOnDelete();
            $t->string('codigo', 10);           // A1 … B5.3
            $t->string('nombre');
            $t->string('constructo')->nullable(); // agrupador (p. ej. «Apropiación cultural»)
            $t->unsignedSmallInteger('orden')->default(0);
        });

        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dimension_id')->constrained('dimensiones')->cascadeOnDelete();
            $t->string('codigo', 12)->unique();
            $t->text('enunciado');
            $t->boolean('invertido')->default(false);
            $t->boolean('sensible')->default(false); // dato sensible (Ley 1581, art. 5): respuesta facultativa
            $t->boolean('activo')->default(true);
            $t->unsignedSmallInteger('orden')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
        Schema::dropIfExists('dimensiones');
        Schema::dropIfExists('secciones');
        Schema::dropIfExists('escala_opciones');
        Schema::dropIfExists('instrumentos');
    }
};
