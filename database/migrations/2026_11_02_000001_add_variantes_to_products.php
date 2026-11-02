<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla de variantes de una familia de productos (frames "Izajes de cargas B").
 * {"columnas": [{"titulo": "Tiro D.", "grupo": "Capacidad nominal (kg)", "ancho": 138}, ...], "filas": [["81000101-SAG", ...], ...]}
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('variantes')->nullable()->after('descripcion');
        });
    }

    public function down(): void
    {
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('variantes'));
    }
};
