<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteCategoriaDescuento extends Model
{
    protected $table = 'cliente_categoria_descuento';

    protected $fillable = [
        'cliente_id', 'product_category_id',
        'descuento1', 'descuento2', 'descuento3',
    ];

    protected $casts = [
        'descuento1' => 'decimal:2',
        'descuento2' => 'decimal:2',
        'descuento3' => 'decimal:2',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function categoria()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
}
