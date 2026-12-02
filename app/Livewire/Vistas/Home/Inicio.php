<?php

namespace App\Livewire\Vistas\Home;

use App\Models\LineaVida;
use App\Models\Novedades;
use App\Models\Pagina;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Sliders;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class Inicio extends Component
{
    public function render()
    {
        $home = Pagina::slug('home');

        // Grilla "Nuestras categorías": las marcadas como destacadas en el admin
        $categorias = ProductCategory::visible()->destacadas()->ordered()->get();

        // Sección de productos: la categoría elegida en el admin (por defecto, la primera raíz con precio online)
        $categoriaDestacada = ProductCategory::visible()->find($home->extra('categoria_destacada_id'))
            ?? ProductCategory::visible()->roots()->ordered()->get()->first(fn ($c) => ! $c->solicitar_cotizacion);

        $destacados = collect();
        if ($categoriaDestacada) {
            $destacados = Product::visible()
                ->whereIn('product_category_id', $categoriaDestacada->descendantIds(true))
                ->with(['images', 'category.parent.parent.parent.parent'])
                ->orderByDesc('destacado')
                ->ordered()
                ->take(4)
                ->get();
        }

        return view('livewire.vistas.home.inicio', [
            'home'               => $home,
            'sliders'            => Sliders::orderByOrden()->get(),
            'categorias'         => $categorias,
            'lineas'             => LineaVida::visible()->destacadas()->ordered()->get(),
            'categoriaDestacada' => $categoriaDestacada,
            'destacados'         => $destacados,
            'novedades'          => Novedades::with('novcategories')
                ->orderByDesc('destacado')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }
}
