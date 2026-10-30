<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uso extends Model
{
    protected $table = 'usos';

    protected $fillable = ['title', 'orden'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_uso');
    }

    public function scopeOrdered($query)
    {
        return $query->orderByRaw("CAST(orden AS CHAR) ASC")->orderBy('title');
    }
}
