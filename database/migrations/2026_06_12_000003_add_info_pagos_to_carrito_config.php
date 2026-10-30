<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carrito_config', function (Blueprint $table) {
            if (! Schema::hasColumn('carrito_config', 'info_pagos')) {
                $table->text('info_pagos')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('carrito_config', function (Blueprint $table) {
            $table->dropColumn('info_pagos');
        });
    }
};
