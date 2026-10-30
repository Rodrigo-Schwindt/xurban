<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudCertificado extends Model
{
    protected $table = 'solicitudes_certificado';

    public const ESTADOS = [
        'pendiente'  => 'Pendiente',
        'respondida' => 'Respondida',
        'archivada'  => 'Archivada',
    ];

    protected $fillable = ['nombre', 'email', 'lote', 'remito', 'estado', 'respondida_at', 'mail_sent_at', 'mail_error'];

    protected $casts = [
        'respondida_at' => 'datetime',
        'mail_sent_at' => 'datetime',
    ];
}
