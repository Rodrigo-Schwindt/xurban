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

        foreach ($pedido->items as $item) {
            if (! $item->producto) {
                continue;
            }

            $existente = Carrito::where('cliente_id', $clienteId)
                ->where('producto_id', $item->producto_id)
                ->first();

            if ($existente) {
                $existente->increment('cantidad', $item->cantidad);
            } else {
                Carrito::create([
                    'cliente_id'      => $clienteId,
                    'producto_id'     => $item->producto_id,
                    'cantidad'        => $item->cantidad,
                    'precio_unitario' => $item->producto->precio ?? 0,
                ]);
            }
        }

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
