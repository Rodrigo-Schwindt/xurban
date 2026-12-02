<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Compradores de la tienda online (público / consumidor final). No son distribuidores (tabla clientes):
 * ingresan desde el ícono de usuario del header para poder llenar el carrito y comprar.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compradores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email')->unique();
            $table->string('celular', 50)->nullable();
            $table->string('password');
            // Datos de facturación/envío de la última compra (se precargan en el checkout)
            $table->string('cuit', 20)->nullable();
            $table->string('direccion')->nullable();
            $table->string('localidad')->nullable();
            $table->string('provincia')->nullable();
            $table->string('codigo_postal', 12)->nullable();
            // Carrito guardado en la cuenta: {product_id: cantidad}
            $table->json('carrito')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('compradores_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->foreignId('comprador_id')->nullable()->after('id')->constrained('compradores')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('comprador_id');
        });
        Schema::dropIfExists('compradores_password_reset_tokens');
        Schema::dropIfExists('compradores');
    }
};
