<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $fillable = ['parent_id', 'title', 'orden', 'visible', 'destacado', 'solicitar_cotizacion', 'descripcion', 'image'];

    protected $casts = [
        'visible' => 'boolean',
        'destacado' => 'boolean',
        'solicitar_cotizacion' => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->ordered();
    }

    public function childrenRecursive()
    {
        return $this->children()->visible()->with('childrenRecursive');
    }

    public function scopeVisible($query)
    {
        return $query->where('visible', true);
    }

    public function scopeDestacadas($query)
    {
        return $query->where('destacado', true);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderByOrden()->orderBy('title');
    }

    public function requiresQuote(): bool
    {
        if ($this->solicitar_cotizacion) {
            return true;
        }

        $parent = $this->relationLoaded('parent') ? $this->parent : $this->parent()->first();

        return $parent ? $parent->requiresQuote() : false;
    }

    public function descendantIds(bool $includeSelf = false): array
    {
        $ids = $includeSelf ? [$this->id] : [];
        $children = $this->relationLoaded('children') ? $this->children : $this->children()->get();

        foreach ($children as $child) {
            $ids = array_merge($ids, $child->descendantIds(true));
        }

        return $ids;
    }

    public function fullPath(string $separator = ' > '): string
    {
        $segments = [$this->title];
        $parent = $this->relationLoaded('parent') ? $this->parent : $this->parent()->first();

        while ($parent) {
            array_unshift($segments, $parent->title);
            $parent = $parent->relationLoaded('parent') ? $parent->parent : $parent->parent()->first();
        }

        return implode($separator, $segments);
    }

    public static function treeOptions(?int $excludeId = null)
    {
        $categories = self::ordered()->with('parent.parent.parent.parent')->get();
        $blockedIds = [];

        if ($excludeId) {
            $excluded = $categories->firstWhere('id', $excludeId);
            if ($excluded) {
                $blockedIds = array_flip($excluded->descendantIds(true));
            }
        }

        $byParent = $categories->groupBy(fn ($category) => (string) ($category->parent_id ?? 0));
        $options = collect();

        $walk = function ($parentId, int $depth) use (&$walk, $byParent, $blockedIds, $options) {
            foreach ($byParent->get((string) ($parentId ?? 0), collect()) as $category) {
                if (isset($blockedIds[$category->id])) {
                    continue;
                }

                $category->tree_label = str_repeat('-- ', $depth) . $category->title;
                $category->depth = $depth;
                $options->push($category);
                $walk($category->id, $depth + 1);
            }
        };

        $walk(null, 0);

        return $options;
    }
}
