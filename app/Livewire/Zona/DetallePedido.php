<?php

namespace App\Livewire\Zona;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.zone')]
class DetallePedido extends Component
{
    public Pedido $pedido;

    public function mount(int $id)
    {
        if (! Auth::guard('cliente')->check()) {
            return redirect()->route('home');
        }

        $this->pedido = Pedido::with('items.producto')
            ->where('cliente_id', Auth::guard('cliente')->id())
            ->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.zona.detalle-pedido');
    }
}
