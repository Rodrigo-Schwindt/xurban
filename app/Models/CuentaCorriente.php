<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CuentaCorriente extends Model
{
    protected $table = 'cuenta_corriente';

    protected $fillable = [
        'cliente_id', 'fecha', 'vencimiento', 'tipo', 'numero_pedido', 'numero_factura',
        'importe', 'haber', 'saldo', 'importe_origen', 'importe_moneda_origen',
        'archivo_path', 'archivo_nombre',
    ];

    protected $casts = [
        'fecha' => 'date',
        'vencimiento' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /** Comprobante con saldo pendiente y vencimiento pasado */
    public function getVencidoAttribute(): bool
    {
        return $this->vencimiento && $this->vencimiento->isPast() && (float) $this->saldo != 0.0;
    }

    public function getUrlAttribute(): ?string
    {
        return $this->archivo_path ? Storage::url($this->archivo_path) : null;
    }
}
