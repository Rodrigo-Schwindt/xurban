<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Orden de compra que un distribuidor sube como archivo desde la zona privada */
class OrdenCompra extends Model
{
    protected $table = 'ordenes_compra';

    public const ESTADOS = [
        'pendiente'  => 'Pendiente',
        'procesada'  => 'Procesada',
        'rechazada'  => 'Rechazada',
    ];

    protected $fillable = ['cliente_id', 'archivo_path', 'archivo_nombre', 'comentario', 'estado', 'leida_at'];

    protected $casts = ['leida_at' => 'datetime'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
