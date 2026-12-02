<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->boolean('destacado')->default(false)->after('visible');
        });

        // Las que hoy aparecen en la grilla de la home (raíces visibles) quedan destacadas.
        DB::table('product_categories')
            ->whereNull('parent_id')
            ->where('visible', true)
            ->update(['destacado' => true]);
    }

    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn('destacado');
        });
    }
};
