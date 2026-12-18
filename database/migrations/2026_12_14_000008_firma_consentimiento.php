<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Paso 8: fecha de la firma electrónica y procedencia del registro de consentimiento. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participantes', function (Blueprint $t) {
            $t->dateTime('firma_at')->nullable()->after('consentimiento_at');
            $t->string('consentimiento_fuente', 500)->nullable()->after('firma_at');
        });
    }

    public function down(): void
    {
        Schema::table('participantes', fn (Blueprint $t) => $t->dropColumn(['firma_at', 'consentimiento_fuente']));
    }
};
