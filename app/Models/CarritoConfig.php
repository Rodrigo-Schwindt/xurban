<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarritoConfig extends Model
{
    protected $table = 'carrito_config';

    protected $fillable = [
        'informacion', 'escribenos', 'info_pagos_titulo', 'info_pagos',
        'contado', 'transferencia', 'corriente',
        'iva', 'tipos_entrega', 'formas_pago',
        'tienda_envio_gratis_desde', 'tienda_retiro', 'tienda_info_transferencia',
    ];

    protected $casts = [
        'tipos_entrega' => 'array',
        'formas_pago'   => 'array',
        'tienda_retiro' => 'boolean',
        'tienda_envio_gratis_desde' => 'decimal:2',
    ];
}
