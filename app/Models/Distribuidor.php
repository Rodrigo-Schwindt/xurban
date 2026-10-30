<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distribuidor extends Model
{
    protected $table = 'distribuidores';

    protected $fillable = [
        'nombre', 'direccion', 'localidad', 'provincia', 'telefono', 'email', 'web',
        'lat', 'lng', 'orden', 'visible',
    ];

    protected $casts = [
        'visible' => 'boolean',
        'lat' => 'float',
        'lng' => 'float',
    ];

    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByRaw("CAST(orden AS CHAR) ASC")->orderBy('nombre');
    }

    public function getWebUrlAttribute(): ?string
    {
        if (! $this->web) {
            return null;
        }

        return preg_match('#^https?://#i', $this->web) ? $this->web : 'https://' . $this->web;
    }
}
