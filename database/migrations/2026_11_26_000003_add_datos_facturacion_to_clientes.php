<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Datos que el distribuidor completa en "Mis datos" (zona privada) y ve el admin */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->string('condicion_iva', 40)->nullable()->after('cuit');
            $table->string('codigo_postal', 12)->nullable()->after('provincia');
            $table->string('contacto_nombre')->nullable()->after('telefono');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn(['condicion_iva', 'codigo_postal', 'contacto_nombre']);
        });
    }
};
