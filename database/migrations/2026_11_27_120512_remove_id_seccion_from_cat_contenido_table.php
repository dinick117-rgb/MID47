<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cat_contenido', function (Blueprint $table) {
            $table->dropForeign(['id_seccion']);
            $table->dropColumn('id_seccion');
        });
    }

    public function down(): void
    {
        Schema::table('cat_contenido', function (Blueprint $table) {
            $table->foreignId('id_seccion')
                ->nullable()
                ->constrained('cat_secciones', 'id_seccion')
                ->cascadeOnDelete();
        });
    }
};
