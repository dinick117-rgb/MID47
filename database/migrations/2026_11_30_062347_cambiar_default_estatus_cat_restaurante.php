<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {
            $table->boolean('estatus')->default(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('cat_restaurante', function (Blueprint $table) {
            $table->boolean('estatus')->default(true)->change();
        });
    }
};