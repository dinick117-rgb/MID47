<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cat_contenido', function (Blueprint $table) {
            $table->foreignId('id_pagina')
                ->nullable()
                ->after('id_contenido')
                ->constrained('cat_paginas', 'id_pagina')
                ->restrictOnDelete();
        });

        $idInicio = DB::table('cat_paginas')
            ->where('slug', 'inicio')
            ->value('id_pagina');

        $idSobre = DB::table('cat_paginas')
            ->where('slug', 'sobre-mid')
            ->value('id_pagina');

        DB::table('cat_contenido')
            ->where('id_contenido', 1)
            ->update(['id_pagina' => $idInicio]);

        DB::table('cat_contenido')
            ->where('id_contenido', 2)
            ->update(['id_pagina' => $idSobre]);
    }

    public function down(): void
    {
        Schema::table('cat_contenido', function (Blueprint $table) {
            $table->dropForeign(['id_pagina']);
            $table->dropColumn('id_pagina');
        });
    }
};
