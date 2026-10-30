<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Estructura propia de X-Urban (lo que fatan no tenía):
 * ficha de producto ampliada, usos, páginas editables, documentos descargables,
 * distribuidores, líneas de vida y solicitudes de certificado.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('descripcion')->nullable()->after('title');
            $table->string('instructivo')->nullable()->after('ficha_tecnica');
            $table->string('declaracion_jurada')->nullable()->after('instructivo');
            $table->string('certificaciones')->nullable()->after('declaracion_jurada');
            $table->string('licencia')->nullable()->after('certificaciones');
        });

        // Valores de la tabla técnica pueden ser texto o un ícono (ej. Tensor / Terminal)
        Schema::table('product_characteristics', function (Blueprint $table) {
            $table->string('imagen')->nullable()->after('valor');
        });

        // Atributos destacados con ícono (ej. "Enganche dorsal")
        Schema::create('product_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('texto');
            $table->string('icono')->nullable();
            $table->string('orden')->nullable();
            $table->timestamps();
        });

        Schema::create('usos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('orden')->nullable();
            $table->timestamps();
        });

        Schema::create('product_uso', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uso_id')->constrained('usos')->cascadeOnDelete();
            $table->primary(['product_id', 'uso_id']);
        });

        // Textos e imágenes de páginas institucionales (home, calidad, res-18-25, experiencia…)
        Schema::create('paginas', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('titulo')->nullable();
            $table->text('texto')->nullable();
            $table->string('imagen')->nullable();
            $table->string('video')->nullable();
            $table->json('extra')->nullable();
            $table->timestamps();
        });

        // Archivos descargables agrupados por sección (calidad, certificados, descargas)
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('seccion', 40)->index();
            $table->string('titulo');
            $table->string('icono')->nullable();
            $table->string('archivo')->nullable();
            $table->string('orden')->nullable();
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });

        Schema::create('distribuidores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('direccion')->nullable();
            $table->string('localidad')->nullable();
            $table->string('provincia')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->string('web')->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->string('orden')->nullable();
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });

        Schema::create('lineas_vida', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('subtitulo')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('imagen')->nullable();
            $table->string('orden')->nullable();
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });

        Schema::create('solicitudes_certificado', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email');
            $table->string('lote');
            $table->string('remito')->nullable();
            $table->string('estado', 30)->default('pendiente');
            $table->timestamp('respondida_at')->nullable();
            $table->timestamp('mail_sent_at')->nullable();
            $table->text('mail_error')->nullable();
            $table->timestamps();
        });

        // De dónde llegó el mensaje (contacto, línea de vida X…)
        Schema::table('contacto_mensajes', function (Blueprint $table) {
            $table->string('origen')->nullable()->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('contacto_mensajes', fn (Blueprint $t) => $t->dropColumn('origen'));
        Schema::dropIfExists('solicitudes_certificado');
        Schema::dropIfExists('lineas_vida');
        Schema::dropIfExists('distribuidores');
        Schema::dropIfExists('documentos');
        Schema::dropIfExists('paginas');
        Schema::dropIfExists('product_uso');
        Schema::dropIfExists('usos');
        Schema::dropIfExists('product_features');
        Schema::table('product_characteristics', fn (Blueprint $t) => $t->dropColumn('imagen'));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['descripcion', 'instructivo', 'declaracion_jurada', 'certificaciones', 'licencia']));
    }
};
