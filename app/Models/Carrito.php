<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    protected $table = 'carrito';

    protected $fillable = [
        'cliente_id', 'producto_id', 'cantidad', 'precio_unitario',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function producto()
    {
        return $this->belongsTo(Product::class);
    }

    /** Suma $cantidad del producto al pedido del distribuidor (o crea el ítem). Precio en USD. */
    public static function agregar(int $clienteId, Product $producto, int $cantidad): self
    {
        $item = static::firstOrNew(['cliente_id' => $clienteId, 'producto_id' => $producto->id]);
        $item->cantidad = ($item->exists ? $item->cantidad : 0) + max(1, $cantidad);
        $item->precio_unitario = $producto->precio_usd ?? 0;
        $item->save();

        return $item;
    }
}
