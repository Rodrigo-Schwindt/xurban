<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'numero_pedido', 'cliente_id', 'forma_pago', 'mensaje',
        'archivo_path', 'archivo_nombre',
        'subtotal', 'descuento_porcentaje', 'descuento_monto',
        'descuento_pago', 'total',
        'tipo_entrega', 'costo_entrega', 'iva_porcentaje', 'iva_monto', 'iva_detalle',
        'fecha_compra', 'fecha_entrega', 'entregado', 'fecha_entregado', 'cancelado',
    ];

    protected $casts = [
        'entregado' => 'boolean',
        'iva_detalle' => 'array',
        'cancelado' => 'boolean',
        'fecha_compra' => 'datetime',
        'fecha_entregado' => 'datetime',
        'fecha_entrega' => 'date',
    ];

    public function getEstadoAttribute(): string
    {
        if ($this->cancelado) {
            return 'cancelado';
        }

        return $this->entregado ? 'entregado' : 'pendiente';
    }

    public function marcarComoEntregado(): void
    {
        $this->update([
            'entregado' => true,
            'fecha_entregado' => now(),
            'fecha_entrega' => $this->fecha_entrega ?? now()->toDateString(),
        ]);
    }

    public static function generarNumeroPedido(): string
    {
        $ultimo = static::max('id') ?? 0;
        return 'P-' . str_pad($ultimo + 1, 6, '0', STR_PAD_LEFT);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function items()
    {
        return $this->hasMany(PedidoItem::class);
    }
}
