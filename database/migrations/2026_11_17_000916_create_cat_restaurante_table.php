<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cat_restaurante', function (Blueprint $table) {
            $table->id('id_restaurante');
            $table->unsignedBigInteger('id_seccion');
            $table->string('nombre', 150);
            $table->string('fotografia')->nullable();
            $table->text('resena')->nullable();
            $table->string('direccion');
            $table->string('rango_precios', 50);
            $table->text('ubicacion_url');
            $table->timestamps();

            $table->index('id_seccion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cat_restaurante');
    }
};
