<?php

namespace App\Livewire\Vistas\Nosotros;

use App\Models\Nosotros;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class NosotrosPage extends Component
{
    public function render()
    {
        return view('livewire.vistas.nosotros.nosotros', [
            'nosotros' => Nosotros::first(),
        ]);
    }
}
