<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LineaVida extends Model
{
    protected $table = 'lineas_vida';

    protected $fillable = ['titulo', 'subtitulo', 'descripcion', 'imagen', 'orden', 'visible', 'destacado'];

    protected $casts = ['visible' => 'boolean', 'destacado' => 'boolean'];

    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    public function scopeDestacadas($query)
    {
        return $query->where('destacado', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByOrden()->orderBy('titulo');
    }
}
