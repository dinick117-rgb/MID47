
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cat_resenas', function (Blueprint $table) {
            $table->id('id_resena');

            $table->unsignedBigInteger('id_restaurante');
            $table->unsignedBigInteger('id_usuario');

            $table->string('titulo', 100);
            $table->text('comentario');
            $table->unsignedTinyInteger('calificacion');

            $table->boolean('estatus')->default(true);

            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamp('fecha_actualizacion')
                ->useCurrent()
                ->useCurrentOnUpdate();

            $table->foreign('id_restaurante')
                ->references('id_restaurante')
                ->on('cat_restaurante');

            $table->foreign('id_usuario')
                ->references('id_usuario')
                ->on('cat_usuarios');

            $table->unique(['id_usuario', 'id_restaurante']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cat_resenas');
    }
};
