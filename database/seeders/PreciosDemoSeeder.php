<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Precios en USD de demostración para la zona privada (distribuidores), hasta que el ERP mande los reales.
 *
 * Seguro para producción:
 *  - Solo completa productos SIN precio en USD: nunca pisa un precio cargado a mano o por el ERP.
 *  - Es idempotente: correrlo de nuevo no cambia nada (los valores salen del código/título, no al azar).
 *  - No toca el precio en pesos de la tienda pública ni los códigos (las familias de Izajes siguen sin código).
 *  - A una parte de los productos que completa los marca sin stock, para que se vea el semáforo del Figma.
 *
 * Uso:  php artisan db:seed --class=PreciosDemoSeeder --force
 */
class PreciosDemoSeeder extends Seeder
{
    public function run(): void
    {
        $completados = 0;
        $sinStock = 0;

        Product::query()
            ->where(fn ($q) => $q->whereNull('precio_usd')->orWhere('precio_usd', '<=', 0))
            ->orderBy('id')
            ->each(function (Product $p) use (&$completados, &$sinStock) {
                // Número estable por producto: mismo resultado en cada corrida y en cada entorno
                $semilla = crc32(($p->codigo ?: '') . '|' . mb_strtolower(trim($p->title)));

                // Familias (Izajes) más económicas; equipos con código (arneses, etc.) más caros
                [$min, $max] = $p->esFamilia() ? [6, 60] : [35, 140];
                $precio = $min + ($semilla % (($max - $min) * 2 + 1)) / 2; // pasos de USD 0,50

                $datos = ['precio_usd' => round($precio, 2)];

                // ~1 de cada 4 sin stock (punto rojo en la tabla del distribuidor)
                if ($semilla % 4 === 0) {
                    $datos['con_stock'] = false;
                    $sinStock++;
                }

                $p->forceFill($datos)->save();
                $completados++;
            });

        $this->command?->info("Precios demo: {$completados} productos completados ({$sinStock} marcados sin stock). Los que ya tenían precio no se tocaron.");
    }
}
