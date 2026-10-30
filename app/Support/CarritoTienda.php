<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Carrito de la tienda pública (consumidor final). Vive en la sesión: [product_id => cantidad].
 * El carrito de distribuidores es otro (tabla carrito, precios en USD).
 */
class CarritoTienda
{
    private const CLAVE = 'carrito_tienda';
    private const MAX_POR_ITEM = 999;

    public static function items(): array
    {
        return session(self::CLAVE, []);
    }

    public static function agregar(int $productId, int $cantidad = 1): void
    {
        $items = self::items();
        $items[$productId] = min(self::MAX_POR_ITEM, ($items[$productId] ?? 0) + max(1, $cantidad));
        session([self::CLAVE => $items]);
    }

    public static function setCantidad(int $productId, int $cantidad): void
    {
        $items = self::items();
        if ($cantidad < 1) {
            unset($items[$productId]);
        } else {
            $items[$productId] = min(self::MAX_POR_ITEM, $cantidad);
        }
        session([self::CLAVE => $items]);
    }

    public static function quitar(int $productId): void
    {
        self::setCantidad($productId, 0);
    }

    public static function vaciar(): void
    {
        session()->forget(self::CLAVE);
    }

    public static function cantidadTotal(): int
    {
        return array_sum(self::items());
    }

    /**
     * Ítems con producto y precio actuales. Descarta (y limpia) productos que ya no se venden online
     * o se quedaron sin stock, para que nunca se cobre algo que no corresponde.
     *
     * @return Collection<int, array{product: Product, cantidad: int, precio: float, subtotal: float}>
     */
    public static function detalle(): Collection
    {
        $items = self::items();

        if (! $items) {
            return collect();
        }

        $productos = Product::visible()
            ->with(['images', 'category.parent.parent.parent.parent'])
            ->whereIn('id', array_keys($items))
            ->get()
            ->keyBy('id');

        $detalle = collect();
        foreach ($items as $id => $cantidad) {
            $p = $productos->get($id);
            if (! $p || ! $p->vendibleOnline() || ! $p->con_stock) {
                continue;
            }
            $precio = (float) $p->precio;
            $detalle->push(['product' => $p, 'cantidad' => (int) $cantidad, 'precio' => $precio, 'subtotal' => $precio * $cantidad]);
        }

        if ($detalle->count() !== count($items)) {
            session([self::CLAVE => $detalle->mapWithKeys(fn ($i) => [$i['product']->id => $i['cantidad']])->all()]);
        }

        return $detalle;
    }

    public static function subtotal(): float
    {
        return (float) self::detalle()->sum('subtotal');
    }
}
