<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** El orden de las listas de precios pasa a ser alfanumérico (1, 2, 10… o AA, AB…), como el resto del admin */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lista_precios', function (Blueprint $table) {
            $table->string('orden', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('lista_precios', function (Blueprint $table) {
            $table->integer('orden')->nullable()->change();
        });
    }
};
