<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Paso 11: documentos de soporte (borradores imprimibles y descargables) para atender el dictamen. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos_soporte', function (Blueprint $t) {
            $t->id();
            $t->foreignId('condicion_id')->nullable()->constrained('dictamen_condiciones')->nullOnDelete();
            $t->string('codigo', 30)->unique();
            $t->string('titulo');
            $t->string('destinatario')->nullable();
            $t->longText('contenido');
            $t->enum('estado', ['borrador', 'listo', 'firmado'])->default('borrador');
            $t->unsignedSmallInteger('orden')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('documentos_soporte'); }
};
