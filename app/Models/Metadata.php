<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Metadata extends Model
{
    protected $fillable = [
        'section',
        'keywords',
        'description',
    ];

    public static function getForSection($section)
    {
        return static::where('section', $section)->first();
    }

    public static function getForProduct($productId)
    {
        $metadata = static::where('section', 'producto-' . $productId)->first();

        if ($metadata) {
            return $metadata;
        }

        $producto = Product::with(['category', 'characteristics'])
            ->find($productId);

        if (!$producto) {
            return null;
        }

        $generated = static::fromProduct($producto);

        return static::firstOrCreate(
            ['section' => $generated->section],
            [
                'keywords' => $generated->keywords,
                'description' => $generated->description,
            ]
        );
    }

    public static function getForCategoria($categoriaId)
    {
        return static::where('section', 'categoria-' . $categoriaId)->first();
    }

    public static function getForNovedad($novedadId)
    {
        return static::where('section', 'novedad-' . $novedadId)->first();
    }

    public static function fromProduct(Product $producto): self
    {
        $description = static::cleanText(
            $producto->title
            ?: $producto->codigo
            ?: 'X-Urban - Soluciones integrales para trabajo en altura e izaje.'
        );

        return new static([
            'section' => 'producto-' . $producto->id,
            'keywords' => static::productKeywords($producto),
            'description' => Str::limit($description, 160, ''),
        ]);
    }

    private static function productKeywords(Product $producto): string
    {
        $keywords = collect()
            ->push('X-Urban')
            ->push($producto->codigo)
            ->push($producto->title)
            ->push($producto->category?->title)
            ->merge(static::productCharacteristics($producto))
            ->map(fn($value) => static::cleanText($value))
            ->filter()
            ->unique(fn($value) => Str::lower($value))
            ->values();

        return $keywords->implode(', ');
    }

    private static function productCharacteristics(Product $producto): array
    {
        $characteristics = [];

        foreach ($producto->characteristics as $characteristic) {
            if (filled($characteristic->nombre) && filled($characteristic->valor)) {
                $characteristics[] = trim($characteristic->nombre . ' ' . $characteristic->valor);
            } elseif (filled($characteristic->nombre)) {
                $characteristics[] = $characteristic->nombre;
            } elseif (filled($characteristic->valor)) {
                $characteristics[] = $characteristic->valor;
            }
        }

        return $characteristics;
    }

    private static function cleanText($value): string
    {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text);

        return trim($text ?? '');
    }
}
