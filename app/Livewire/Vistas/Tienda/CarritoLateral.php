<?php

namespace App\Livewire\Vistas\Tienda;

use App\Support\CarritoTienda;
use Livewire\Attributes\On;
use Livewire\Component;

/** Carrito lateral de la tienda ("Carrito 1" del Figma) + contador del ícono del header */
class CarritoLateral extends Component
{
    public bool $abierto = false;

    public function mount(): void
    {
        // Después de ingresar con un producto pendiente, el carrito se muestra abierto
        $this->abierto = (bool) session('abrir_carrito');
    }

    #[On('abrir-carrito')]
    public function abrir(): void
    {
        $this->abierto = true;
    }

    public function cerrar(): void
    {
        $this->abierto = false;
    }

    public function incrementar(int $productId): void
    {
        $items = CarritoTienda::items();
        CarritoTienda::setCantidad($productId, ($items[$productId] ?? 0) + 1);
        $this->dispatch('carrito-tienda-actualizado');
    }

    public function decrementar(int $productId): void
    {
        $items = CarritoTienda::items();
        CarritoTienda::setCantidad($productId, max(1, ($items[$productId] ?? 1) - 1));
        $this->dispatch('carrito-tienda-actualizado');
    }

    public function quitar(int $productId): void
    {
        CarritoTienda::quitar($productId);
        $this->dispatch('carrito-tienda-actualizado');
    }

    #[On('carrito-tienda-actualizado')]
    public function refrescar(): void
    {
        // re-render
    }

    public function render()
    {
        $detalle = CarritoTienda::detalle();

        // El contador del ícono del header escucha este evento
        $this->dispatch('carrito-cantidad', cantidad: (int) $detalle->sum('cantidad'));

        return view('livewire.vistas.tienda.carrito-lateral', [
            'detalle'  => $detalle,
            'subtotal' => (float) $detalle->sum('subtotal'),
            'cantidad' => (int) $detalle->sum('cantidad'),
        ]);
    }
}
