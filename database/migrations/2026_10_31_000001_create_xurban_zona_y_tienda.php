<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Zona privada (USD, stock, certificados por lote, órdenes de compra, cuenta corriente del Figma)
 * y tienda pública B2C (zonas de envío, ventas con Mercado Pago o transferencia).
 */
return new class extends Migration
{
    public function up(): void
    {
        // "precio" pasa a ser el precio público en pesos; los distribuidores compran a "precio_usd"
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('precio_usd', 12, 2)->nullable()->after('precio');
            $table->boolean('con_stock')->default(true)->after('precio_usd');
        });

        Schema::table('cuenta_corriente', function (Blueprint $table) {
            $table->date('vencimiento')->nullable()->after('fecha');
            $table->string('tipo', 20)->nullable()->after('vencimiento');
            $table->decimal('haber', 14, 2)->nullable()->after('importe');
            $table->decimal('saldo', 14, 2)->nullable()->after('haber');
            $table->decimal('importe_origen', 14, 2)->nullable()->after('saldo');
            $table->decimal('importe_moneda_origen', 14, 2)->nullable()->after('importe_origen');
        });

        Schema::create('certificados_lote', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('codigo', 60)->index();
            $table->string('lote', 100)->index();
            $table->date('fecha')->nullable();
            $table->string('archivo');
            $table->timestamps();
            $table->unique(['codigo', 'lote']);
        });

        Schema::create('ordenes_compra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('archivo_path');
            $table->string('archivo_nombre')->nullable();
            $table->text('comentario')->nullable();
            $table->string('estado', 30)->default('pendiente');
            $table->timestamp('leida_at')->nullable();
            $table->timestamps();
        });

        // ── Tienda pública ──
        Schema::create('zonas_envio', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedInteger('cp_desde');
            $table->unsignedInteger('cp_hasta');
            $table->decimal('costo', 12, 2)->default(0);
            $table->string('demora')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::table('carrito_config', function (Blueprint $table) {
            $table->decimal('tienda_envio_gratis_desde', 12, 2)->nullable();
            $table->boolean('tienda_retiro')->default(true);
            $table->text('tienda_info_transferencia')->nullable();
        });

        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 20)->unique();
            $table->string('token', 40)->unique();      // para ver el estado sin cuenta (link del mail)
            $table->string('nombre');
            $table->string('cuit')->nullable();
            $table->string('email');
            $table->string('celular');
            $table->string('direccion');
            $table->string('localidad');
            $table->string('provincia');
            $table->string('codigo_postal', 12);
            $table->text('mensaje')->nullable();
            $table->string('entrega_direccion')->nullable();
            $table->string('entrega_localidad')->nullable();
            $table->string('entrega_provincia')->nullable();
            $table->string('entrega_codigo_postal', 12)->nullable();
            $table->string('envio_tipo', 20);           // retiro | envio
            $table->string('envio_detalle')->nullable(); // nombre de la zona
            $table->decimal('envio_costo', 12, 2)->default(0);
            $table->string('forma_pago', 20);           // mercadopago | transferencia
            $table->decimal('subtotal', 12, 2);
            $table->decimal('total', 12, 2);
            $table->string('estado', 30)->default('pendiente_pago');
            $table->string('mp_preference_id')->nullable();
            $table->string('mp_payment_id')->nullable();
            $table->string('mp_status')->nullable();
            $table->timestamp('pagada_at')->nullable();
            $table->timestamps();
        });

        Schema::create('venta_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('codigo')->nullable();
            $table->string('titulo');
            $table->unsignedInteger('cantidad');
            $table->decimal('precio_unitario', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venta_items');
        Schema::dropIfExists('ventas');
        Schema::table('carrito_config', fn (Blueprint $t) => $t->dropColumn(['tienda_envio_gratis_desde', 'tienda_retiro', 'tienda_info_transferencia']));
        Schema::dropIfExists('zonas_envio');
        Schema::dropIfExists('ordenes_compra');
        Schema::dropIfExists('certificados_lote');
        Schema::table('cuenta_corriente', fn (Blueprint $t) => $t->dropColumn(['vencimiento', 'tipo', 'haber', 'saldo', 'importe_origen', 'importe_moneda_origen']));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['precio_usd', 'con_stock']));
    }
};
