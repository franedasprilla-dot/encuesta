<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Paso 1: usuarios del sistema y bitácora de auditoría.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('usuario', 60)->unique();
            $t->string('email')->nullable();
            $t->string('password');
            // admin: todo, incluida la tabla de identidad; investigador: todo menos identidad; consulta: solo lectura
            $t->enum('rol', ['admin', 'investigador', 'consulta'])->default('investigador');
            $t->boolean('activo')->default(true);
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('auditoria', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('accion', 60);
            $t->string('entidad', 60)->nullable();
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->text('detalle')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['entidad', 'entidad_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria');
        Schema::dropIfExists('users');
    }
};
