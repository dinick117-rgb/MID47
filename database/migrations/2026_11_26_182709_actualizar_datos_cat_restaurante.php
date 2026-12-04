
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {

            $table->renameColumn('resena', 'descripcion');

            $table->string('direccion', 255)->change();

            $table->string('telefono', 20)->nullable();

            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('tiktok')->nullable();

            $table->decimal('latitud', 10, 7);
            $table->decimal('longitud', 10, 7);

        });
    }

    public function down(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {

            $table->renameColumn('descripcion', 'resena');

            $table->string('direccion')->change();

            $table->dropColumn([
                'telefono',
                'instagram',
                'facebook',
                'tiktok',
                'latitud',
                'longitud',
            ]);

        });
    }
};
