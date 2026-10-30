<?php

namespace App\Livewire\Vistas\LineasVida;

use App\Models\LineaVida;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class LineasVidaIndex extends Component
{
    public function render()
    {
        return view('livewire.vistas.lineas-vida.index', [
            'lineas' => LineaVida::visible()->ordered()->get(),
        ]);
    }
}
