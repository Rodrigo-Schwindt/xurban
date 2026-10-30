<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LineaVida extends Model
{
    protected $table = 'lineas_vida';

    protected $fillable = ['titulo', 'subtitulo', 'descripcion', 'imagen', 'orden', 'visible'];

    protected $casts = ['visible' => 'boolean'];

    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByRaw("CAST(orden AS CHAR) ASC")->orderBy('titulo');
    }
}
