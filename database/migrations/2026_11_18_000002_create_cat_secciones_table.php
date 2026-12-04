<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cat_secciones', function (Blueprint $table) {
            $table->id('id_seccion');
            $table->string('nombre', 100)->unique();
            $table->string('slug', 100)->unique();
            $table->boolean('estatus')->default(true);
            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cat_secciones');
    }
};
