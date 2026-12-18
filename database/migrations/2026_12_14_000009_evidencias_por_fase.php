<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Paso 9: soportes de las fases de validación (p. ej. el pilotaje exploratorio). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evidencias', function (Blueprint $t) {
            $t->foreignId('fase_id')->nullable()->after('juez_id')->constrained('fases_validacion')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('evidencias', fn (Blueprint $t) => $t->dropConstrainedForeignId('fase_id'));
    }
};
