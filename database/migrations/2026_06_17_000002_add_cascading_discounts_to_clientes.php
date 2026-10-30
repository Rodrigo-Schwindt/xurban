<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->decimal('descuento1', 5, 2)->default(0)->after('descuento');
            $table->decimal('descuento2', 5, 2)->default(0)->after('descuento1');
            $table->decimal('descuento3', 5, 2)->default(0)->after('descuento2');
        });

        // Migrar el descuento actual de cada cliente a su "desc 1"
        DB::table('clientes')->update(['descuento1' => DB::raw('descuento')]);

        Schema::create('cliente_categoria_descuento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('product_category_id')->constrained('product_categories')->cascadeOnDelete();
            $table->decimal('descuento1', 5, 2)->default(0);
            $table->decimal('descuento2', 5, 2)->default(0);
            $table->decimal('descuento3', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['cliente_id', 'product_category_id'], 'ccd_cliente_categoria_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_categoria_descuento');

        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn(['descuento1', 'descuento2', 'descuento3']);
        });
    }
};
