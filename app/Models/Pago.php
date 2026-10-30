<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pago extends Model
{
    protected $table = 'pagos';

    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_REVISADO = 'revisado';
    public const ESTADO_DESCARTADO = 'descartado';

    protected $fillable = [
        'cliente_id',
        'fecha',
        'importe',
        'banco',
        'sucursal',
        'facturas',
        'observaciones',
        'archivo_path',
        'archivo_nombre',
        'archivo_mime',
        'estado',
        'leida_at',
        'revisada_at',
        'mail_sent_at',
        'mail_error',
    ];

    protected $casts = [
        'fecha' => 'date',
        'importe' => 'decimal:2',
        'leida_at' => 'datetime',
        'revisada_at' => 'datetime',
        'mail_sent_at' => 'datetime',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', self::ESTADO_PENDIENTE);
    }

    public function getEstadoLabelAttribute(): string
    {
        return match ($this->estado) {
            self::ESTADO_REVISADO => 'Revisado',
            self::ESTADO_DESCARTADO => 'Descartado',
            default => 'Pendiente',
        };
    }

    public function getArchivoUrlAttribute(): ?string
    {
        return $this->archivo_path ? Storage::disk('public')->url($this->archivo_path) : null;
    }

    public function marcarLeida(): void
    {
        if (! $this->leida_at) {
            $this->forceFill(['leida_at' => now()])->save();
        }
    }
}
