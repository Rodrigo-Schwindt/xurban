<?php

namespace App\Livewire\Zona;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\ListaPrecio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.zone')]
class Precios extends Component
{
    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            return redirect()->route('home');
        }
    }

    public function descargar(int $id)
    {
        $lista = ListaPrecio::where('publicado', true)->findOrFail($id);
        return Storage::disk('public')->download($lista->archivo_path, $lista->archivo_nombre);
    }

    public function render()
    {
        $listas = ListaPrecio::where('publicado', true)
            ->orderBy('orden')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.zona.precios', compact('listas'));
    }
}
