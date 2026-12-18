<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('evidencias', fn (Blueprint $t) => $t->char('sha256', 64)->nullable()->after('archivo_nombre'));
    }
    public function down(): void
    {
        Schema::table('evidencias', fn (Blueprint $t) => $t->dropColumn('sha256'));
    }
};
