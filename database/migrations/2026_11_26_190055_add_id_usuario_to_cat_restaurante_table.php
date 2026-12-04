<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {
            $table->foreignId('id_usuario')
                ->nullable()
                ->after('id_restaurante')
                ->constrained('cat_usuarios', 'id_usuario')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {
            $table->dropForeign(['id_usuario']);
            $table->dropColumn('id_usuario');
        });
    }
};