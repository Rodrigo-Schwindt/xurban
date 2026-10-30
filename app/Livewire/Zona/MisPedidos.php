<?php

namespace App\Livewire\Zona;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\Carrito;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.zone')]
class MisPedidos extends Component
{
    use WithPagination;

    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            return redirect()->route('home');
        }

        if (session()->has('toast')) {
            $toast = session('toast');
            $this->dispatch(
                'show-toast',
                message: $toast['message'] ?? '¡Pedido realizado exitosamente!',
                type:    $toast['type'] ?? 'success',
            );
        }
    }

    public function recomprar(int $pedidoId): void
    {
        $pedido = Pedido::with('items.producto')
            ->where('cliente_id', Auth::guard('cliente')->id())
            ->find($pedidoId);

        if (! $pedido) {
            return;
        }

        $clienteId = Auth::guard('cliente')->id();
        $agregados = 0;

        // A precio actual y solo lo que sigue disponible para distribuidores
        foreach ($pedido->items as $item) {
            if ($item->producto && $item->producto->visible && $item->producto->vendibleDistribuidor()) {
                Carrito::agregar($clienteId, $item->producto, (int) $item->cantidad);
                $agregados++;
            }
        }

        if (! $agregados) {
            $this->dispatch('show-toast', ['message' => 'Los productos de ese pedido ya no están disponibles.', 'type' => 'error']);
            return;
        }

        $this->redirectRoute('cliente.carrito', navigate: true);
        session()->flash('toast', ['message' => "Agregamos {$agregados} producto(s) al carrito.", 'type' => 'success']);
        return;
        $this->dispatch('show-toast', ['message' => 'Productos agregados al carrito', 'type' => 'success']);
    }

    public function render()
    {
        $pedidos = Pedido::where('cliente_id', Auth::guard('cliente')->id())
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('livewire.zona.mis-pedidos', compact('pedidos'));
    }
}
