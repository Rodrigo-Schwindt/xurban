<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lineas_vida', function (Blueprint $table) {
            $table->boolean('destacado')->default(false)->after('visible');
        });

        // Las que hoy aparecen en la home (las 3 primeras visibles por orden) quedan destacadas.
        $ids = DB::table('lineas_vida')
            ->where('visible', true)
            ->orderByRaw('CAST(orden AS CHAR) ASC')
            ->orderBy('titulo')
            ->limit(3)
            ->pluck('id');

        DB::table('lineas_vida')->whereIn('id', $ids)->update(['destacado' => true]);
    }

    public function down(): void
    {
        Schema::table('lineas_vida', function (Blueprint $table) {
            $table->dropColumn('destacado');
        });
    }
};
