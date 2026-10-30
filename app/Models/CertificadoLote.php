<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Certificado de calidad de un lote de producción (zona privada → Certificados de calidad) */
class CertificadoLote extends Model
{
    protected $table = 'certificados_lote';

    protected $fillable = ['product_id', 'codigo', 'lote', 'fecha', 'archivo'];

    protected $casts = ['fecha' => 'date'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public static function normalizar(?string $valor): string
    {
        return strtoupper(trim(preg_replace('/\s+/', '', (string) $valor)));
    }
}
