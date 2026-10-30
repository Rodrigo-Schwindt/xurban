<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactoMensaje extends Model
{
    protected $table = 'contacto_mensajes';

    public const ESTADO_PENDIENTE = 'pendiente';
    public const ESTADO_RESPONDIDO = 'respondido';
    public const ESTADO_DESCARTADO = 'descartado';

    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'message',
        'origen',
        'estado',
        'leida_at',
        'respondida_at',
        'mail_sent_at',
        'mail_error',
    ];

    protected $casts = [
        'leida_at' => 'datetime',
        'respondida_at' => 'datetime',
        'mail_sent_at' => 'datetime',
    ];

    public function scopePendientes($query)
    {
        return $query->where('estado', self::ESTADO_PENDIENTE);
    }

    public function getEstadoLabelAttribute(): string
    {
        return match ($this->estado) {
            self::ESTADO_RESPONDIDO => 'Respondido',
            self::ESTADO_DESCARTADO => 'Descartado',
            default => 'Pendiente',
        };
    }

    public function marcarLeida(): void
    {
        if (! $this->leida_at) {
            $this->forceFill(['leida_at' => now()])->save();
        }
    }
}
