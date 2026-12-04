<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {
            $table->string('solicitud', 20)
                ->default('pendiente')
                ->after('estatus');
        });

        // Los restaurantes que ya existían se consideran solicitudes aprobadas.
        DB::table('cat_restaurante')->update([
            'solicitud' => 'aprobado',
        ]);
    }

    public function down(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {
            $table->dropColumn('solicitud');
        });
    }
};