<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    protected $table = 'cotizaciones';

    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_RESPONDIDA = 'respondida';
    public const ESTADO_DESCARTADA = 'descartada';

    protected $fillable = [
        'cliente_id',
        'product_id',
        'product_category_id',
        'producto_titulo',
        'categoria_titulo',
        'nombre',
        'email',
        'celular',
        'cantidad',
        'diametro_mm',
        'largo_mm',
        'calidad_material',
        'terminacion_superficial',
        'detalle',
        'empresa',
        'estado',
        'leida_at',
        'respondida_at',
        'mail_sent_at',
        'mail_error',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'diametro_mm' => 'decimal:2',
        'largo_mm' => 'decimal:2',
        'leida_at' => 'datetime',
        'respondida_at' => 'datetime',
        'mail_sent_at' => 'datetime',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', self::ESTADO_PENDIENTE);
    }

    public function getEstadoLabelAttribute(): string
    {
        return match ($this->estado) {
            self::ESTADO_RESPONDIDA => 'Respondida',
            self::ESTADO_DESCARTADA => 'Descartada',
            default => 'Pendiente',
        };
    }

    public function getProductoLabelAttribute(): string
    {
        return $this->producto_titulo
            ?: ($this->product?->title ?: 'Cotizacion general');
    }

    public function getCategoriaLabelAttribute(): ?string
    {
        return $this->categoria_titulo
            ?: ($this->category?->fullPath() ?: null);
    }

    public function marcarLeida(): void
    {
        if (! $this->leida_at) {
            $this->forceFill(['leida_at' => now()])->save();
        }
    }
}
