<?php

namespace App\Livewire\Vistas\Paginas;

use App\Models\Documento;
use App\Models\Pagina;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class CalidadPage extends Component
{
    public function render()
    {
        return view('livewire.vistas.paginas.calidad', [
            'pagina'     => Pagina::slug('calidad'),
            'documentos' => Documento::seccion('calidad')->visible()->ordered()->get(),
        ])->title('Calidad | X-Urban');
    }
}
