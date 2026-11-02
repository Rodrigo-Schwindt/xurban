<?php

namespace App\Livewire\Vistas\Productos;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;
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
            ->limit(3)
            ->get();

        // Si la subcategoría tiene pocos productos se completa con los de la misma categoría principal
        $raiz = $this->product->category;
        while ($raiz?->parent) {
            $raiz = $raiz->parent;
        }
        if ($related->count() < 3 && $raiz) {
            $related = $related->concat(Product::with(['images', 'category.parent.parent.parent.parent'])
                ->visible()
                ->whereIn('product_category_id', $raiz->descendantIds(true))
                ->whereNotIn('id', $related->pluck('id')->push($this->product->id))
                ->inRandomOrder()
                ->limit(3 - $related->count())
                ->get());
        }

        // Un distribuidor logueado ve la ficha dentro de la zona privada y con su precio en USD
        $cliente = Auth::guard('cliente')->user();
        $cliente?->loadMissing('categoriaDescuentos');

        return view('livewire.vistas.productos.producto-detalle', compact('related', 'cliente'))
            ->layout($cliente ? 'layouts.zone' : 'layouts.public')
            ->title($this->product->title . ' | X-Urban');
    }
}
