<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrito_config', function (Blueprint $table) {
            $table->id();
            $table->text('informacion')->nullable();
            $table->text('escribenos')->nullable();
            $table->decimal('contado', 5, 2)->default(0);
            $table->decimal('transferencia', 5, 2)->default(0);
            $table->decimal('corriente', 5, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrito_config');
    }
};
