<?php

namespace App\Livewire\Vistas\Home;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Sliders;
use App\Models\Product;

#[Layout('layouts.public2')]
class Inicio extends Component
{
    public function render()
    {
        $sliders = Sliders::orderBy('orden')->get();

        $destacados = Product::visible()
            ->where('destacado', true)
            ->with(['images', 'category'])
            ->ordered()
            ->take(8)
            ->get();





        return view('livewire.vistas.home.inicio', [
            'sliders'    => $sliders,
            'destacados' => $destacados,
        ]);
    }
}
