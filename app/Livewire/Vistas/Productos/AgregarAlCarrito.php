<?php

namespace App\Livewire\Vistas\Productos;

use App\Models\Carrito;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Selector de cantidad + botón de carrito de las tarjetas públicas.
 * Sin sesión de distribuidor abre el modal de ingreso.
 */
class AgregarAlCarrito extends Component
{
    public int $productId;
    public int $cantidad = 1;
    public bool $compacto = true;

    public function incrementar(): void
    {
        $this->cantidad++;
    }

    public function decrementar(): void
    {
        $this->cantidad = max(1, $this->cantidad - 1);
    }

    public function updatedCantidad($value): void
    {
        $this->cantidad = max(1, (int) $value);
    }

    public function agregar(): void
    {
        if (! Auth::guard('cliente')->check()) {
            $this->dispatch('open-login');
            return;
        }

        $producto = Product::visible()->with('category.parent.parent.parent.parent')->find($this->productId);

        if (! $producto || $producto->requiresQuote()) {
            $this->dispatch('show-toast', ['message' => 'Este producto se consulta, no se compra online.', 'type' => 'error']);
            return;
        }

        Carrito::agregar(Auth::guard('cliente')->id(), $producto, $this->cantidad);
        $this->cantidad = 1;

        $this->dispatch('show-toast', ['message' => "{$producto->title} agregado al carrito", 'type' => 'success']);
        $this->dispatch('carrito-actualizado');
    }

    public function render()
    {
        return view('livewire.vistas.productos.agregar-al-carrito');
    }
}
