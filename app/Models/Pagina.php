<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Contenido editable de páginas institucionales, identificado por slug
 * (home, calidad, res-18-25, experiencia-de-usuario…). Lo que no entra en
 * titulo/texto/imagen/video va en "extra" (JSON).
 */
class Pagina extends Model
{
    protected $fillable = ['slug', 'titulo', 'texto', 'imagen', 'video', 'extra'];

    protected $casts = ['extra' => 'array'];

    public static function slug(string $slug): self
    {
        return static::firstOrNew(['slug' => $slug]);
    }

    public function extra(string $key, $default = null)
    {
        return data_get($this->extra, $key, $default);
    }
}
