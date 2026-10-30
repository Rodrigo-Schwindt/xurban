<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'codigo', 'product_category_id', 'title', 'orden', 'visible', 'destacado', 'ficha_tecnica',
        'solicitar_cotizacion', 'precio', 'unidades_por_paquete',
    ];

    protected $casts = [
        'visible' => 'boolean',
        'destacado' => 'boolean',
        'solicitar_cotizacion' => 'boolean',
        'precio' => 'decimal:2',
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

    public function getCoverUrlAttribute()
    {
        $cover = $this->images->firstWhere('is_cover', true) ?? $this->images->first();
        return $cover ? \Storage::url($cover->image) : null;
    }
}
