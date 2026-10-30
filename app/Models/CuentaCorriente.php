<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CuentaCorriente extends Model
{
    protected $table = 'cuenta_corriente';

    protected $fillable = [
        'cliente_id', 'fecha', 'numero_pedido', 'numero_factura',
        'importe', 'archivo_path', 'archivo_nombre',
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function getUrlAttribute(): ?string
    {
        return $this->archivo_path ? Storage::url($this->archivo_path) : null;
    }
}
