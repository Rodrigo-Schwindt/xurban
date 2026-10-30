<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Las medidas de bulonería que pedía fatan no aplican a X-Urban: pasan a opcionales */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->decimal('diametro_mm', 10, 2)->nullable()->change();
            $table->decimal('largo_mm', 10, 2)->nullable()->change();
            $table->string('calidad_material', 120)->nullable()->change();
            $table->string('terminacion_superficial', 120)->nullable()->change();
            $table->string('empresa')->nullable()->after('celular');
        });
    }

    public function down(): void
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            $table->dropColumn('empresa');
        });
    }
};
