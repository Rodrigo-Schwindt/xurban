<?php

namespace App\Livewire\Zona;

use App\Models\Carrito;
use App\Support\PedidoDistribuidor;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** Carrito del distribuidor ("Carrito (zona privada)" del Figma). El pedido lo genera CarritoController. */
#[Layout('layouts.zone')]
class CarritoZona extends Component
{
    public ?int $tipo_entrega = 0;
    public string $busqueda = '';

    protected $listeners = ['carrito-actualizado' => '$refresh'];

    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            return redirect()->route('home');
        }
    }

    private function item(int $carritoId): ?Carrito
    {
        return Carrito::where('id', $carritoId)->where('cliente_id', Auth::guard('cliente')->id())->first();
    }

    public function incrementar(int $carritoId): void
    {
        $this->item($carritoId)?->increment('cantidad');
    }

    public function decrementar(int $carritoId): void
    {
        $item = $this->item($carritoId);
        if ($item && $item->cantidad > 1) {
            $item->decrement('cantidad');
        }
    }

    public function setCantidad(int $carritoId, $cantidad): void
    {
        $this->item($carritoId)?->update(['cantidad' => min(999, max(1, (int) $cantidad))]);
    }

    public function eliminar(int $carritoId): void
    {
        $this->item($carritoId)?->delete();
        $this->dispatch('show-toast', ['message' => 'Producto eliminado del carrito', 'type' => 'success']);
    }

    public function render()
    {
        $calculo = PedidoDistribuidor::calcular(Auth::guard('cliente')->user(), $this->tipo_entrega);

        $busqueda = mb_strtolower(trim($this->busqueda));
        $lineas = $busqueda === ''
            ? $calculo['lineas']
            : $calculo['lineas']->filter(fn ($l) => str_contains(mb_strtolower($l['producto']->title . ' ' . $l['producto']->codigo), $busqueda));

        return view('livewire.zona.carrito-zona', $calculo + ['lineasVisibles' => $lineas])
            ->title('Carrito | Zona privada X-Urban');
    }
}
