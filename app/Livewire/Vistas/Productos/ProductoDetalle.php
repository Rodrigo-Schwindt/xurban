<?php

namespace App\Livewire\Vistas\Productos;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** Ficha de producto (frames "… B" del Figma) */
#[Layout('layouts.public')]
class ProductoDetalle extends Component
{
    public Product $product;

    public function mount($id)
    {
        // Solo productos visibles: en fatan cualquier producto oculto se podía abrir por URL
        $this->product = Product::visible()
            ->with(['category.parent.parent.parent.parent', 'images', 'characteristics', 'features'])
            ->findOrFail($id);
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
