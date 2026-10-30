<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Alícuota de IVA por producto (el carrito de distribuidores discrimina 10,5% y 21%) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('iva', 5, 2)->default(21)->after('precio_usd');
        });

        Schema::table('pedidos', function (Blueprint $table) {
            $table->json('iva_detalle')->nullable()->after('iva_monto'); // {"10.5": monto, "21": monto}
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', fn (Blueprint $t) => $t->dropColumn('iva_detalle'));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('iva'));
    }
};
