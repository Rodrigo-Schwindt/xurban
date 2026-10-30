<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carrito_config', function (Blueprint $table) {
            if (! Schema::hasColumn('carrito_config', 'formas_pago')) {
                $table->json('formas_pago')->nullable();
            }
        });

        // Migrar las formas de pago fijas existentes al nuevo formato dinámico
        $config = DB::table('carrito_config')->first();
        if ($config && ($config->formas_pago ?? null) === null) {
            $formas = [
                ['nombre' => 'Contado',          'descuento' => (float) ($config->contado ?? 0)],
                ['nombre' => 'Transferencia',    'descuento' => (float) ($config->transferencia ?? 0)],
                ['nombre' => 'Cuenta corriente', 'descuento' => (float) ($config->corriente ?? 0)],
            ];
            DB::table('carrito_config')->where('id', $config->id)->update([
                'formas_pago' => json_encode($formas),
            ]);
        }

        // forma_pago pasa de enum fijo a texto libre (nombre de la forma)
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('forma_pago')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('carrito_config', function (Blueprint $table) {
            $table->dropColumn('formas_pago');
        });

        Schema::table('pedidos', function (Blueprint $table) {
            $table->enum('forma_pago', ['contado', 'transferencia', 'cuenta_corriente'])
                  ->default('contado')->change();
        });
    }
};
