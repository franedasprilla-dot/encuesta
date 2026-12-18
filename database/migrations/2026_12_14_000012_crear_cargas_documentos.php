<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Paso 12: versiones diligenciadas y firmadas de los documentos de soporte (se conservan todas). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documento_cargas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('documento_id')->constrained('documentos_soporte')->cascadeOnDelete();
            $t->string('archivo');
            $t->string('archivo_nombre');
            $t->char('sha256', 64);
            $t->unsignedInteger('tamano');
            $t->date('fecha_firma');
            $t->text('observaciones')->nullable();
            $t->boolean('anulada')->default(false);
            $t->string('motivo_anulacion')->nullable();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('documento_cargas'); }
};
