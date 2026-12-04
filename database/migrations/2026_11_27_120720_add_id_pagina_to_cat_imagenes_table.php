<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cat_imagenes', function (Blueprint $table) {
            $table->foreignId('id_pagina')
                ->nullable()
                ->after('id_imagen')
                ->constrained('cat_paginas', 'id_pagina')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cat_imagenes', function (Blueprint $table) {
            $table->dropForeign(['id_pagina']);
            $table->dropColumn('id_pagina');
        });
    }
};
