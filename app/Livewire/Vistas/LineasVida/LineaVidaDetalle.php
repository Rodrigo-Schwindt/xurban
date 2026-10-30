<?php

namespace App\Livewire\Vistas\LineasVida;

use App\Models\LineaVida;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class LineaVidaDetalle extends Component
{
    public LineaVida $linea;

    public function mount(int $id): void
    {
        $this->linea = LineaVida::visible()->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.vistas.lineas-vida.detalle')
            ->title($this->linea->titulo . ' | Líneas de vida | X-Urban');
    }
}
