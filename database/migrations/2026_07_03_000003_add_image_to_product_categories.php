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
            $table->string('image')->nullable()->after('descripcion');
        });

        DB::table('product_categories')
            ->where('title', 'ESPARRAGOS B7')
            ->whereNull('image')
            ->update(['image' => 'products/images/prods/esparrago-natural.png']);
    }

    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
