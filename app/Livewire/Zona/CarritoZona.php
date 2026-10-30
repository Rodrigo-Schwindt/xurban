<?php

namespace App\Livewire\Zona;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Carrito;
use App\Models\CarritoConfig;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.zone')]
class CarritoZona extends Component
{
    public ?int $forma_pago = 0;
    public ?int $tipo_entrega = 0;
    public string $mensaje = '';
    public ?int $productoDetalleId = null;

    protected $listeners = ['carrito-actualizado' => '$refresh'];

    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            return redirect()->route('home');
        }
    }

    public function incrementar(int $carritoId): void
    {
        $item = Carrito::find($carritoId);
        if ($item && $item->cliente_id === Auth::guard('cliente')->id()) {
            $item->increment('cantidad');
        }
    }

    public function decrementar(int $carritoId): void
    {
        $item = Carrito::find($carritoId);
        if ($item && $item->cliente_id === Auth::guard('cliente')->id()) {
            if ($item->cantidad > 1) {
                $item->decrement('cantidad');
            } else {
                $item->delete();
            }
        }
    }

    public function eliminar(int $carritoId): void
    {
        Carrito::where('id', $carritoId)
            ->where('cliente_id', Auth::guard('cliente')->id())
            ->delete();

        $this->dispatch('show-toast', ['message' => 'Producto eliminado del carrito', 'type' => 'success']);
    }

    public function abrirDetalleProducto(int $productoId): void
    {
        $this->productoDetalleId = $productoId;
    }

    public function cerrarDetalleProducto(): void
    {
        $this->productoDetalleId = null;
    }

    public function calcularDescuento(float $precio): float
    {
        $cliente   = Auth::guard('cliente')->user();
        $descuento = (float) ($cliente?->descuento ?? 0);
        return $precio * (1 - $descuento / 100);
    }

    public function render()
    {
        $cliente = Auth::guard('cliente')->user();
        $cliente?->loadMissing('categoriaDescuentos');

        $items   = Carrito::where('cliente_id', $cliente->id)
            ->with('producto.images')
            ->get();

        $config           = CarritoConfig::first();
        $descuentoCliente = (float) ($cliente->descuento ?? 0);

        // Formas de pago y descuento seleccionado
        $formasPago    = $config?->formas_pago ?? [];
        $formaPagoSel  = $formasPago[$this->forma_pago] ?? null;
        $descuentoPago = (float) ($formaPagoSel['descuento'] ?? 0);
        $nombrePago    = $formaPagoSel['nombre'] ?? null;

        $subtotal        = 0;
        $subtotalSinDesc = 0;
        foreach ($items as $item) {
            $producto    = $item->producto;
            $precioUd    = (float) ($producto?->precio ?? 0);
            $unidades    = (int) ($producto?->unidades_por_paquete ?? 0);
            $precioBolsa = $unidades > 0 ? $precioUd * $unidades : $precioUd;
            $precioDesc  = $cliente->precioConDescuento($precioBolsa, $producto?->product_category_id);
            $subtotal   += $precioDesc * $item->cantidad;
            $subtotalSinDesc += $precioBolsa * $item->cantidad;
        }

        $descuentoItems = max(0, $subtotalSinDesc - $subtotal);
        $descuentoItemsPorcentaje = $subtotalSinDesc > 0
            ? round($descuentoItems / $subtotalSinDesc * 100, 2)
            : 0;

        $montoDescPago = $subtotal * ($descuentoPago / 100);

        // Tipos de entrega y costo seleccionado
        $tiposEntrega = $config?->tipos_entrega ?? [];
        $costoEntrega = isset($tiposEntrega[$this->tipo_entrega])
            ? (float) ($tiposEntrega[$this->tipo_entrega]['costo'] ?? 0)
            : 0.0;

        // IVA aplicado sobre la base (subtotal con descuentos + costo de entrega)
        $ivaPorcentaje = (float) ($config?->iva ?? 0);
        $baseImponible = $subtotal - $montoDescPago + $costoEntrega;
        $ivaMonto      = $baseImponible * ($ivaPorcentaje / 100);

        $total = $baseImponible + $ivaMonto;

        $productoDetalle = $this->productoDetalleId
            ? \App\Models\Product::with(['images', 'characteristics', 'category'])->find($this->productoDetalleId)
            : null;

        return view('livewire.zona.carrito-zona', compact(
            'items', 'config', 'descuentoCliente',
            'formasPago', 'descuentoPago', 'nombrePago',
            'subtotal', 'subtotalSinDesc', 'descuentoItems', 'descuentoItemsPorcentaje',
            'montoDescPago', 'tiposEntrega', 'costoEntrega',
            'ivaPorcentaje', 'ivaMonto', 'total', 'productoDetalle', 'cliente'
        ));
    }
}
