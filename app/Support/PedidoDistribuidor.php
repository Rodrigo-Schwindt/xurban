<?php

namespace App\Support;

use App\Models\Carrito;
use App\Models\CarritoConfig;
use App\Models\Cliente;
use Illuminate\Support\Collection;

/**
 * Cálculo del carrito de un distribuidor (USD): precio de lista × descuentos en cascada del cliente,
 * costo de la forma de entrega e IVA discriminado por alícuota de cada producto.
 * Lo usan la vista del carrito y el controller que genera el pedido, así ambos muestran lo mismo.
 */
class PedidoDistribuidor
{
    public static function calcular(Cliente $cliente, ?int $entregaIndex = null): array
    {
        $cliente->loadMissing('categoriaDescuentos');
        $config = CarritoConfig::first();

        $items = Carrito::where('cliente_id', $cliente->id)->with('producto.images')->get()
            ->filter(fn ($i) => $i->producto && $i->producto->vendibleDistribuidor())
            ->values();

        $lineas = collect();
        $subtotalLista = 0.0;
        $subtotal = 0.0;
        $ivas = [];

        foreach ($items as $item) {
            $p = $item->producto;
            $lista = (float) $p->precio_usd;
            $neto = $cliente->precioConDescuento($lista, $p->product_category_id);
            $sub = $neto * $item->cantidad;

            $subtotalLista += $lista * $item->cantidad;
            $subtotal += $sub;
            $alicuota = (string) (float) ($p->iva ?? 21);
            $ivas[$alicuota] = ($ivas[$alicuota] ?? 0) + $sub * ((float) $alicuota / 100);

            $lineas->push([
                'item' => $item, 'producto' => $p, 'lista' => $lista, 'neto' => $neto, 'subtotal' => $sub,
                'descuento' => $cliente->porcentajeDescuento($p->product_category_id),
                'etiqueta' => $cliente->etiquetaDescuento($p->product_category_id),
            ]);
        }

        $tiposEntrega = $config?->tipos_entrega ?? [];
        $entrega = $entregaIndex !== null ? ($tiposEntrega[$entregaIndex] ?? null) : null;
        $costoEntrega = (float) ($entrega['costo'] ?? 0);
        if ($costoEntrega > 0) {
            $ivas['21'] = ($ivas['21'] ?? 0) + $costoEntrega * 0.21;
        }

        ksort($ivas, SORT_NUMERIC);
        $ivaTotal = array_sum($ivas);

        return [
            'lineas'        => $lineas,
            'subtotalLista' => $subtotalLista,
            'descuento'     => max(0, $subtotalLista - $subtotal),
            'subtotal'      => $subtotal,
            'tiposEntrega'  => $tiposEntrega,
            'entrega'       => $entrega,
            'costoEntrega'  => $costoEntrega,
            'ivas'          => $ivas,
            'ivaTotal'      => $ivaTotal,
            'total'         => $subtotal + $costoEntrega + $ivaTotal,
            'config'        => $config,
        ];
    }
}
