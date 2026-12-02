<?php

namespace App\Support;

use App\Models\Comprador;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Carrito de la tienda pública (consumidor final): [product_id => cantidad].
 * Para llenarlo hay que ingresar como comprador; con sesión iniciada se guarda en la cuenta
 * (compradores.carrito), así no se pierde al cerrar sesión ni al cambiar de dispositivo.
 * Sin sesión queda en la sesión del navegador (solo por compatibilidad: no se puede agregar sin ingresar).
 * El carrito de distribuidores es otro (tabla carrito, precios en USD).
 */
class CarritoTienda
{
    private const CLAVE = 'carrito_tienda';
    private const MAX_POR_ITEM = 999;

    public static function comprador(): ?Comprador
    {
        return Auth::guard('comprador')->user();
    }

    public static function items(): array
    {
        $comprador = self::comprador();
        $items = $comprador ? ($comprador->carrito ?? []) : session(self::CLAVE, []);

        // JSON guarda las claves como string
        return collect($items)->mapWithKeys(fn ($c, $id) => [(int) $id => (int) $c])->all();
    }

    private static function guardar(array $items): void
    {
        if ($comprador = self::comprador()) {
            $comprador->forceFill(['carrito' => $items ?: null])->save();
        } else {
            session([self::CLAVE => $items]);
        }
    }

    /** Al ingresar: lo que hubiera en el carrito de la sesión se suma al de la cuenta */
    public static function fusionarSesionEnCuenta(): void
    {
        $sesion = session(self::CLAVE, []);
        if (! $sesion || ! self::comprador()) {
            return;
        }

        $items = self::items();
        foreach ($sesion as $id => $cantidad) {
            $items[(int) $id] = min(self::MAX_POR_ITEM, ($items[(int) $id] ?? 0) + (int) $cantidad);
        }
        self::guardar($items);
        session()->forget(self::CLAVE);
    }

    public static function agregar(int $productId, int $cantidad = 1): void
    {
        $items = self::items();
        $items[$productId] = min(self::MAX_POR_ITEM, ($items[$productId] ?? 0) + max(1, $cantidad));
        self::guardar($items);
    }

    public static function setCantidad(int $productId, int $cantidad): void
    {
        $items = self::items();
        if ($cantidad < 1) {
            unset($items[$productId]);
        } else {
            $items[$productId] = min(self::MAX_POR_ITEM, $cantidad);
        }
        self::guardar($items);
    }

    public static function quitar(int $productId): void
    {
        self::setCantidad($productId, 0);
    }

    public static function vaciar(): void
    {
        self::guardar([]);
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
            self::guardar($detalle->mapWithKeys(fn ($i) => [$i['product']->id => $i['cantidad']])->all());
        }

        return $detalle;
    }

    public static function subtotal(): float
    {
        return (float) self::detalle()->sum('subtotal');
    }
}
