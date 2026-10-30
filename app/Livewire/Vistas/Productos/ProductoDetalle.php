<?php

namespace App\Livewire\Vistas\Productos;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Product;

#[Layout('layouts.public')]
class ProductoDetalle extends Component
{
    public Product $product;

    public function mount($id)
    {
        $this->product = Product::with(['category.parent.parent.parent.parent', 'images', 'characteristics'])->findOrFail($id);
    }

    public function render()
    {
        $related = Product::with(['images', 'category.parent.parent.parent.parent'])
            ->visible()
            ->where('product_category_id', $this->product->product_category_id)
            ->where('id', '!=', $this->product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('livewire.vistas.productos.producto-detalle', compact('related'));
    }
}
