<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'codigo', 'product_category_id', 'title', 'descripcion', 'variantes', 'orden', 'visible', 'destacado',
        'ficha_tecnica', 'instructivo', 'declaracion_jurada', 'certificaciones', 'licencia',
        'solicitar_cotizacion', 'precio', 'precio_usd', 'iva', 'con_stock', 'unidades_por_paquete',
    ];

    protected $casts = [
        'visible' => 'boolean',
        'destacado' => 'boolean',
        'solicitar_cotizacion' => 'boolean',
        'precio' => 'decimal:2',
        'precio_usd' => 'decimal:2',
        'con_stock' => 'boolean',
        'variantes' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderByRaw("CAST(orden AS CHAR) ASC");
    }

    public function coverImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_cover', true);
    }

    public function characteristics()
    {
        return $this->hasMany(ProductCharacteristic::class)->orderByRaw("CAST(orden AS CHAR) ASC");
    }

    public function features()
    {
        return $this->hasMany(ProductFeature::class)->orderByRaw("CAST(orden AS CHAR) ASC");
    }

    public function usos()
    {
        return $this->belongsToMany(Uso::class, 'product_uso');
    }

    /** Archivos descargables de la ficha, en el orden del Figma: campo => etiqueta */
    public const DESCARGAS = [
        'ficha_tecnica'      => 'Ficha técnica',
        'instructivo'        => 'Instructivo',
        'declaracion_jurada' => 'Declaración jurada',
        'certificaciones'    => 'Certificaciones',
        'licencia'           => 'Licencia',
    ];

    public function descargas(): array
    {
        return collect(self::DESCARGAS)
            ->filter(fn ($label, $campo) => filled($this->{$campo}))
            ->map(fn ($label, $campo) => ['campo' => $campo, 'label' => $label, 'url' => \Storage::url($this->{$campo})])
            ->values()
            ->all();
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class);
    }

    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByRaw("CAST(orden AS CHAR) ASC")->orderBy('title');
    }

    public function requiresQuote(): bool
    {
        if ($this->solicitar_cotizacion) {
            return true;
        }

        $category = $this->relationLoaded('category') ? $this->category : $this->category()->first();

        return $category ? $category->requiresQuote() : false;
    }

    /** Se vende en la tienda pública (precio en pesos y no es de "Consultar") */
    public function vendibleOnline(): bool
    {
        return (float) $this->precio > 0 && ! $this->requiresQuote();
    }

    /** Los distribuidores lo pueden pedir desde la zona privada (tiene precio en USD) */
    public function vendibleDistribuidor(): bool
    {
        return (float) $this->precio_usd > 0;
    }

    /**
     * Tabla de variantes lista para mostrar, o null si el producto no es una familia.
     * Agrega "cabecera": las celdas de la primera fila del encabezado, agrupando las columnas consecutivas
     * que comparten "grupo" (ej. "Capacidad nominal (kg)" sobre Tiro D. / Lazo / "U").
     */
    public function tablaVariantes(): ?array
    {
        $columnas = collect($this->variantes['columnas'] ?? [])
            ->map(fn ($c) => [
                'titulo' => trim((string) ($c['titulo'] ?? '')),
                'grupo'  => trim((string) ($c['grupo'] ?? '')) ?: null,
                'ancho'  => (int) ($c['ancho'] ?? 0) ?: null,
            ])
            ->values();
        $filas = collect($this->variantes['filas'] ?? [])
            ->map(fn ($f) => $columnas->keys()->map(fn ($i) => trim((string) ($f[$i] ?? '')))->all())
            ->filter(fn ($f) => collect($f)->filter(fn ($v) => $v !== '')->isNotEmpty())
            ->values();

        if ($columnas->isEmpty() || $filas->isEmpty()) {
            return null;
        }

        $cabecera = [];
        foreach ($columnas as $c) {
            $ultimo = array_key_last($cabecera);
            if ($c['grupo'] && $ultimo !== null && $cabecera[$ultimo]['grupo'] === $c['grupo']) {
                $cabecera[$ultimo]['span']++;
            } else {
                $cabecera[] = ['grupo' => $c['grupo'], 'titulo' => $c['titulo'], 'span' => 1];
            }
        }

        return ['columnas' => $columnas->all(), 'filas' => $filas->all(), 'cabecera' => $cabecera, 'agrupada' => $columnas->contains(fn ($c) => $c['grupo'])];
    }

    /**
     * Familia de productos: tiene columnas de variantes definidas (aunque todavía no tenga filas).
     * Se muestra con la "card categoria" (sin código) y, si tiene filas, con la tabla de variantes.
     */
    public function esFamilia(): bool
    {
        return collect($this->variantes['columnas'] ?? [])->contains(fn ($c) => trim((string) ($c['titulo'] ?? '')) !== '');
    }

    public function getCoverUrlAttribute()
    {
        $cover = $this->images->firstWhere('is_cover', true) ?? $this->images->first();
        return $cover ? \Storage::url($cover->image) : null;
    }
}
