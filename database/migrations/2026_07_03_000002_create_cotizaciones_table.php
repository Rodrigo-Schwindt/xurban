<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('product_category_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->string('producto_titulo')->nullable();
            $table->string('categoria_titulo')->nullable();
            $table->string('nombre');
            $table->string('email');
            $table->string('celular', 80);
            $table->unsignedInteger('cantidad');
            $table->decimal('diametro_mm', 10, 2);
            $table->decimal('largo_mm', 10, 2);
            $table->string('calidad_material', 120);
            $table->string('terminacion_superficial', 120);
            $table->text('detalle')->nullable();
            $table->string('estado', 30)->default('pendiente');
            $table->timestamp('leida_at')->nullable();
            $table->timestamp('respondida_at')->nullable();
            $table->timestamp('mail_sent_at')->nullable();
            $table->text('mail_error')->nullable();
            $table->timestamps();

            $table->index(['estado', 'created_at']);
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};
