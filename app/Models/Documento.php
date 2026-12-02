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

    /** Secciones que se administran juntas: la pública (Calidad) por un lado y las de la zona privada por otro */
    public static function seccionesDelGrupo(string $seccion): array
    {
        $privada = self::SECCIONES[$seccion]['privada'] ?? false;

        return array_filter(self::SECCIONES, fn ($s) => $s['privada'] === $privada);
    }

    public static function esPrivada(string $seccion): bool
    {
        return self::SECCIONES[$seccion]['privada'] ?? false;
    }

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
        return $query->orderByOrden()->orderBy('titulo');
    }
}
