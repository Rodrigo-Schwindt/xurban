<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carrito_config', function (Blueprint $table) {
            if (! Schema::hasColumn('carrito_config', 'iva')) {
                $table->decimal('iva', 5, 2)->default(21);
            }
            if (! Schema::hasColumn('carrito_config', 'tipos_entrega')) {
                $table->json('tipos_entrega')->nullable();
            }
        });

        Schema::table('pedidos', function (Blueprint $table) {
            if (! Schema::hasColumn('pedidos', 'tipo_entrega')) {
                $table->string('tipo_entrega')->nullable();
            }
            if (! Schema::hasColumn('pedidos', 'costo_entrega')) {
                $table->decimal('costo_entrega', 10, 2)->default(0);
            }
            if (! Schema::hasColumn('pedidos', 'iva_porcentaje')) {
                $table->decimal('iva_porcentaje', 5, 2)->default(0);
            }
            if (! Schema::hasColumn('pedidos', 'iva_monto')) {
                $table->decimal('iva_monto', 10, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('carrito_config', function (Blueprint $table) {
            $table->dropColumn(['iva', 'tipos_entrega']);
        });

        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['tipo_entrega', 'costo_entrega', 'iva_porcentaje', 'iva_monto']);
        });
    }
};
