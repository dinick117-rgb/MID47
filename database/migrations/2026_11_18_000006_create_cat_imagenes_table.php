<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cat_imagenes', function (Blueprint $table) {
            $table->id('id_imagen');
            $table->foreignId('id_restaurante')
                ->nullable()
                ->constrained('cat_restaurante', 'id_restaurante')
                ->nullOnDelete();
            $table->string('ruta');
            $table->string('texto_alternativo')->nullable();
            $table->string('uso', 20)->default('restaurante');
            $table->boolean('estatus')->default(true);
            $table->timestamp('fecha_registro')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });

        $fotografias = DB::table('cat_restaurante')
            ->whereNotNull('fotografia')
            ->get(['id_restaurante', 'fotografia', 'nombre', 'fecha_registro']);

        foreach ($fotografias as $fotografia) {
            DB::table('cat_imagenes')->insert([
                'id_restaurante' => $fotografia->id_restaurante,
                'ruta' => $fotografia->fotografia,
                'texto_alternativo' => $fotografia->nombre,
                'uso' => 'restaurante',
                'estatus' => true,
                'fecha_registro' => $fotografia->fecha_registro,
            ]);
        }

        Schema::table('cat_restaurante', function (Blueprint $table) {
            $table->dropColumn('fotografia');
        });
    }

    public function down(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {
            $table->string('fotografia')->nullable();
        });

        $fotografias = DB::table('cat_imagenes')
            ->where('uso', 'restaurante')
            ->whereNotNull('id_restaurante')
            ->orderBy('id_imagen')
            ->get(['id_restaurante', 'ruta']);

        foreach ($fotografias as $fotografia) {
            DB::table('cat_restaurante')
                ->where('id_restaurante', $fotografia->id_restaurante)
                ->whereNull('fotografia')
                ->update(['fotografia' => $fotografia->ruta]);
        }

        Schema::dropIfExists('cat_imagenes');
    }
};
