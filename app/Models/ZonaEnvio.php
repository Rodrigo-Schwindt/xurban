<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tarifa de envío de la tienda por rango de código postal (parte numérica del CP) */
class ZonaEnvio extends Model
{
    protected $table = 'zonas_envio';

    protected $fillable = ['nombre', 'cp_desde', 'cp_hasta', 'costo', 'demora', 'activo'];

    protected $casts = [
        'costo' => 'decimal:2',
        'activo' => 'boolean',
    ];

    /** "B1824ABC" → 1824, "1414" → 1414 */
    public static function cpNumerico(?string $cp): ?int
    {
        return preg_match('/(\d{4})/', (string) $cp, $m) ? (int) $m[1] : null;
    }

    public static function paraCodigoPostal(?string $cp): ?self
    {
        $numero = self::cpNumerico($cp);

        if ($numero === null) {
            return null;
        }

        // Si hay rangos superpuestos gana el más específico (el más angosto)
        return static::where('activo', true)
            ->where('cp_desde', '<=', $numero)
            ->where('cp_hasta', '>=', $numero)
            ->orderByRaw('cp_hasta - cp_desde')
            ->first();
    }
}
