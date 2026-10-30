<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ListaPrecio extends Model
{
    protected $table = 'lista_precios';

    protected $fillable = [
        'nombre', 'archivo_path', 'archivo_nombre', 'publicado', 'orden',
    ];

    protected $casts = [
        'publicado' => 'boolean',
    ];

    public function getFormatoAttribute(): string
    {
        $ext = pathinfo($this->archivo_nombre ?: $this->archivo_path, PATHINFO_EXTENSION);
        return $ext ? strtoupper($ext) : '—';
    }

    public function getPesoAttribute(): string
    {
        if (! $this->archivo_path || ! Storage::disk('public')->exists($this->archivo_path)) {
            return '—';
        }

        $bytes = Storage::disk('public')->size($this->archivo_path);

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.') . 'mb';
        }
        return number_format($bytes / 1024, 0, ',', '.') . 'kb';
    }

    public function getUrlAttribute(): ?string
    {
        return $this->archivo_path ? Storage::url($this->archivo_path) : null;
    }
}
