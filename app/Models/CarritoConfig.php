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
    ];

    protected $casts = [
        'tipos_entrega' => 'array',
        'formas_pago'   => 'array',
    ];
}
