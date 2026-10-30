<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->foreignId('parent_id')
                ->nullable()
                ->after('id')
                ->constrained('product_categories')
                ->nullOnDelete();
            $table->boolean('solicitar_cotizacion')->default(false)->after('visible');
            $table->text('descripcion')->nullable()->after('solicitar_cotizacion');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->boolean('solicitar_cotizacion')->default(false)->after('destacado');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('solicitar_cotizacion');
        });

        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'solicitar_cotizacion', 'descripcion']);
        });
    }
};
