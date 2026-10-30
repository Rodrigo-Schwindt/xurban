<?php

namespace App\Livewire\Zona;

use App\Models\Documento;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** "Descargas" de la zona privada: documentos cargados en el admin (sección descargas) */
#[Layout('layouts.zone')]
class DescargasZona extends Component
{
    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            return redirect()->route('home');
        }
    }

    public function render()
    {
        return view('livewire.zona.descargas', [
            'documentos' => Documento::seccion('descargas')->visible()->ordered()->get(),
        ])->title('Descargas | Zona privada X-Urban');
    }
}
