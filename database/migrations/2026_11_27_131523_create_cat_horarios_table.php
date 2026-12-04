<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cat_horarios', function (Blueprint $table) {
            $table->bigIncrements('id_horario');

            $table->unsignedBigInteger('id_restaurante');

            $table->string('dia_semana', 10);
            $table->time('hora_apertura')->nullable();
            $table->time('hora_cierre')->nullable();
            $table->boolean('cerrado')->default(false);

            $table->foreign('id_restaurante')
                ->references('id_restaurante')
                ->on('cat_restaurante')
                ->onDelete('cascade');

            $table->unique(['id_restaurante', 'dia_semana']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cat_horarios');
    }
};