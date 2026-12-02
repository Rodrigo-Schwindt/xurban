<?php

namespace App\Livewire\Vistas\Productos;

use App\Models\Carrito;
use App\Models\Product;
use App\Support\CarritoTienda;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Selector de cantidad + botón de carrito.
 * - Sitio público: suma al carrito de la tienda (cuenta del comprador, precio en pesos) y abre el carrito lateral.
 *   Sin sesión de comprador abre el ingreso; al ingresar, el producto se agrega solo.
 * - Zona privada ($zona = true): suma al pedido del distribuidor (precio en USD).
 */
class AgregarAlCarrito extends Component
{
    public int $productId;
    public int $cantidad = 1;
    public bool $zona = false;

    public function incrementar(): void
    {
        $this->cantidad = min(999, $this->cantidad + 1);
    }

    public function decrementar(): void
    {
        $this->cantidad = max(1, $this->cantidad - 1);
    }

    public function updatedCantidad($value): void
    {
        $this->cantidad = min(999, max(1, (int) $value));
    }

    public function agregar(): void
    {
        $producto = Product::visible()->with('category.parent.parent.parent.parent')->find($this->productId);

        $this->zona ? $this->agregarZona($producto) : $this->agregarTienda($producto);
    }

    private function agregarTienda(?Product $producto): void
    {
        if (! $producto || ! $producto->vendibleOnline()) {
            $this->dispatch('show-toast', ['message' => 'Este producto se consulta, no se compra online.', 'type' => 'error']);
            return;
        }

        if (! $producto->con_stock) {
            $this->dispatch('show-toast', ['message' => 'Este producto no tiene stock por el momento.', 'type' => 'error']);
            return;
        }

        if (! Auth::guard('comprador')->check()) {
            session(['carrito_pendiente' => ['product_id' => $producto->id, 'cantidad' => $this->cantidad]]);
            $this->dispatch('open-ingreso', aviso: 'Ingresá o creá tu cuenta para agregar productos al carrito.');
            return;
        }

        CarritoTienda::agregar($producto->id, $this->cantidad);
        $this->cantidad = 1;

        $this->dispatch('carrito-tienda-actualizado');
        $this->dispatch('abrir-carrito');
    }

    private function agregarZona(?Product $producto): void
    {
        if (! Auth::guard('cliente')->check()) {
            $this->dispatch('open-login');
            return;
        }

        if (! $producto || ! $producto->vendibleDistribuidor()) {
            $this->dispatch('show-toast', ['message' => 'Este producto todavía no tiene precio para distribuidores.', 'type' => 'error']);
            return;
        }

        Carrito::agregar(Auth::guard('cliente')->id(), $producto, $this->cantidad);
        $this->cantidad = 1;

        $this->dispatch('show-toast', ['message' => "{$producto->title} agregado al pedido", 'type' => 'success']);
        $this->dispatch('carrito-actualizado');
    }

    public function render()
    {
        return view('livewire.vistas.productos.agregar-al-carrito');
    }
}
