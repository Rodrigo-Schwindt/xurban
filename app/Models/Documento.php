<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    /** Secciones donde se listan documentos y si requieren login de distribuidor */
    public const SECCIONES = [
        'calidad'      => ['label' => 'Calidad (público)',                      'privada' => false],
        'certificados' => ['label' => 'Certificados de calidad (zona privada)', 'privada' => true],
        'descargas'    => ['label' => 'Descargas (zona privada)',               'privada' => true],
    ];

    protected $fillable = ['seccion', 'titulo', 'icono', 'archivo', 'orden', 'visible'];

    protected $casts = ['visible' => 'boolean'];

    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    public function scopeSeccion($query, string $seccion)
    {
        return $query->where('seccion', $seccion);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByRaw("CAST(orden AS CHAR) ASC")->orderBy('titulo');
    }
}
