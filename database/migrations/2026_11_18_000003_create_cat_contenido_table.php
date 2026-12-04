<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cat_contenido', function (Blueprint $table) {
            $table->id('id_contenido');
            $table->foreignId('id_seccion')
                ->constrained('cat_secciones', 'id_seccion')
                ->cascadeOnDelete();
            $table->string('titulo', 150);
            $table->longText('contenido');
            $table->boolean('estatus')->default(true);
            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cat_contenido');
    }
};
