<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 4: procedimiento de aplicación: aplicaciones (cortes de recolección), participantes
 * seudonimizados, respuestas y, aparte, la identidad cifrada (acceso solo del administrador).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aplicaciones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('instrumento_id')->constrained('instrumentos')->cascadeOnDelete();
            $t->string('nombre');
            $t->enum('modalidad', ['digital', 'presencial', 'mixta'])->default('digital');
            $t->string('canales')->nullable(); // WhatsApp, correo, aula…
            $t->date('fecha_inicio')->nullable();
            $t->date('fecha_fin')->nullable();
            $t->enum('estado', ['preparacion', 'abierta', 'cerrada'])->default('preparacion');
            $t->string('token', 40)->unique();
            $t->unsignedTinyInteger('edad_minima')->default(18);
            $t->unsignedTinyInteger('edad_maxima')->default(28);
            $t->boolean('admite_menores')->default(false); // 14–17 con autorización del representante
            $t->text('consentimiento');
            $t->string('contacto')->nullable();
            $t->string('prefijo_codigo', 10)->default('EVN');
            $t->text('notas')->nullable();
            $t->timestamps();
        });

        Schema::create('participantes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('aplicacion_id')->constrained('aplicaciones')->cascadeOnDelete();
            $t->string('codigo', 20)->unique();         // seudónimo EVN-001…
            $t->unsignedTinyInteger('edad')->nullable();
            $t->string('grupo_edad', 10)->nullable();   // 14–17, 18, 19–22, 23–28, >28
            // valido: entra al análisis; contraste: fuera de la muestra principal; pendiente: falta verificar; excluido
            $t->enum('estado', ['valido', 'contraste', 'pendiente', 'excluido'])->default('pendiente');
            $t->string('motivo_estado')->nullable();
            $t->enum('origen', ['web', 'digitado', 'importado'])->default('web');
            $t->timestamp('consentimiento_at')->nullable();
            $t->boolean('acepta_datos_sensibles')->default(false);
            $t->boolean('asentimiento_menor')->default(false);
            $t->enum('autorizacion_representante', ['no_aplica', 'declarada', 'verificada', 'rechazada'])->default('no_aplica');
            $t->timestamp('completado_at')->nullable();
            $t->timestamps();
            $t->index(['aplicacion_id', 'estado']);
        });

        Schema::create('identidades', function (Blueprint $t) {
            $t->id();
            $t->foreignId('participante_id')->unique()->constrained('participantes')->cascadeOnDelete();
            $t->text('nombre')->nullable();                // cifrado
            $t->text('documento')->nullable();             // cifrado
            $t->string('documento_huella', 64)->nullable()->index(); // HMAC para detectar duplicados
            $t->text('contacto')->nullable();              // cifrado
            $t->text('representante_nombre')->nullable();  // cifrado
            $t->text('representante_documento')->nullable(); // cifrado
            $t->text('representante_contacto')->nullable(); // cifrado
            $t->timestamps();
        });

        Schema::create('respuestas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('participante_id')->constrained('participantes')->cascadeOnDelete();
            $t->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $t->unsignedTinyInteger('valor');
            $t->unique(['participante_id', 'item_id']);
            $t->index('item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas');
        Schema::dropIfExists('identidades');
        Schema::dropIfExists('participantes');
        Schema::dropIfExists('aplicaciones');
    }
};
