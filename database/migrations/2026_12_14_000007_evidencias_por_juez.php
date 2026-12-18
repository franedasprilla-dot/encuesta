<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Paso 7: constancias de validación (docentes y jueces) como evidencias. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evidencias', function (Blueprint $t) {
            $t->foreignId('juez_id')->nullable()->after('registro_id')->constrained('jueces')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('evidencias', function (Blueprint $t) {
            $t->dropConstrainedForeignId('juez_id');
        });
    }
};
