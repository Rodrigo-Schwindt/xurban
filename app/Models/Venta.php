<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** Compra de la tienda pública (consumidor final, sin cuenta) */
class Venta extends Model
{
    public const ESTADOS = [
        'pendiente_pago' => 'Pendiente de pago',
        'pagada'         => 'Pagada',
        'en_preparacion' => 'En preparación',
        'enviada'        => 'Enviada / lista para retirar',
        'entregada'      => 'Entregada',
        'cancelada'      => 'Cancelada',
    ];

    public const FORMAS_PAGO = [
        'mercadopago'   => 'Mercado Pago',
        'transferencia' => 'Transferencia bancaria',
    ];

    protected $fillable = [
        'comprador_id', 'numero', 'token', 'nombre', 'cuit', 'email', 'celular', 'direccion', 'localidad', 'provincia',
        'codigo_postal', 'mensaje', 'entrega_direccion', 'entrega_localidad', 'entrega_provincia',
        'entrega_codigo_postal', 'envio_tipo', 'envio_detalle', 'envio_costo', 'forma_pago', 'subtotal',
        'total', 'estado', 'mp_preference_id', 'mp_payment_id', 'mp_status', 'pagada_at',
    ];

    protected $casts = [
        'envio_costo' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
        'pagada_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Venta $venta) {
            $venta->token ??= Str::random(40);
            $venta->numero ??= 'W' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
        });
    }

    public function items()
    {
        return $this->hasMany(VentaItem::class);
    }

    public function getEstadoLabelAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    public function getFormaPagoLabelAttribute(): string
    {
        return self::FORMAS_PAGO[$this->forma_pago] ?? $this->forma_pago;
    }

    public function marcarPagada(?string $paymentId = null, ?string $status = 'approved'): void
    {
        $this->forceFill([
            'estado' => $this->estado === 'pendiente_pago' ? 'pagada' : $this->estado,
            'mp_payment_id' => $paymentId ?? $this->mp_payment_id,
            'mp_status' => $status,
            'pagada_at' => $this->pagada_at ?? now(),
        ])->save();
    }
}
