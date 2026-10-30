<?php

namespace App\Livewire\Zona;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Carrito;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.zone')]
class ProductosZona extends Component
{
    use WithPagination;

    #[Url(keep: true)]
    public $categoria_id = null;

    #[Url(keep: true)]
    public $busqueda = '';

    #[Url(keep: true)]
    public $perPage = 24;

    public array $cantidades = [];

    public ?int $productoDetalleId = null;

    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            session()->flash('openLoginModal', true);
            return redirect()->route('home');
        }

        if (session()->has('toast')) {
            $toast = session('toast');
            $this->dispatch('producto-agregado', [
                'message' => $toast['message'],
                'type'    => $toast['type'],
            ]);
        }
    }

    public function calcularPrecioConDescuento(float $precio): float
    {
        $cliente   = Auth::guard('cliente')->user();
        $descuento = (float) ($cliente?->descuento ?? 0);
        return $precio * (1 - $descuento / 100);
    }

    public function calcularPrecioBolsa(Product $producto): float
    {
        $precioUd  = (float) ($producto->precio ?? 0);
        $unidades  = (int) ($producto->unidades_por_paquete ?? 0);
        return $unidades > 0 ? $precioUd * $unidades : $precioUd;
    }

    public function agregarAlCarrito(int $productoId)
    {
        $producto = Product::with('category.parent.parent.parent.parent')->find($productoId);

        if (! $producto) {
            $this->dispatch('producto-agregado', ['message' => 'Producto no encontrado', 'type' => 'error']);
            return;
        }

        if ($producto->requiresQuote()) {
            $this->dispatch('producto-agregado', ['message' => 'Este producto requiere cotizacion.', 'type' => 'error']);
            return;
        }

        $cantidad  = $this->normalizarCantidad($this->cantidades[$productoId] ?? 1);
        $clienteId = Auth::guard('cliente')->id();

        $itemCarrito = Carrito::where('cliente_id', $clienteId)
            ->where('producto_id', $productoId)
            ->first();

        if ($itemCarrito) {
            $itemCarrito->cantidad       += $cantidad;
            $itemCarrito->precio_unitario = $producto->precio ?? 0;
            $itemCarrito->save();
        } else {
            Carrito::create([
                'cliente_id'      => $clienteId,
                'producto_id'     => $productoId,
                'cantidad'        => $cantidad,
                'precio_unitario' => $producto->precio ?? 0,
            ]);
        }

        $this->dispatch('producto-agregado', [
            'message' => "¡{$producto->title} agregado al carrito!",
            'type'    => 'success',
        ]);
        $this->dispatch('carrito-actualizado');
    }

    public function abrirDetalleProducto(int $productoId): void
    {
        $this->productoDetalleId = $productoId;
    }

    public function cerrarDetalleProducto(): void
    {
        $this->productoDetalleId = null;
    }

    public function incrementar(int $productoId): void
    {
        $cantidad = $this->normalizarCantidad($this->cantidades[$productoId] ?? 1);
        $this->cantidades[$productoId] = min(999, $cantidad + 1);
    }

    public function decrementar(int $productoId): void
    {
        $cantidad = $this->normalizarCantidad($this->cantidades[$productoId] ?? 1);
        $this->cantidades[$productoId] = max(1, $cantidad - 1);
    }

    public function updatedCantidades($value, $productoId): void
    {
        $this->cantidades[$productoId] = $this->normalizarCantidad($value);
    }

    public function setCategoria(?int $categoriaId = null): void
    {
        $this->categoria_id = $categoriaId;
        $this->resetPage();
    }

    public function buscar(): void
    {
        $this->resetPage();
    }

    public function limpiarFiltros(): void
    {
        $this->reset(['busqueda', 'categoria_id']);
        $this->resetPage();
    }

    private function normalizarCantidad($cantidad): int
    {
        $cantidad = (int) preg_replace('/\D/', '', (string) $cantidad);
        return min(999, max(1, $cantidad));
    }

    public function render()
    {
        $categoriasVisibles = ProductCategory::visible()->ordered()->with('parent.parent.parent.parent')->get();

        $byParent = $categoriasVisibles->groupBy(fn ($c) => (string) ($c->parent_id ?? 0));
        $categoriaOptions = collect();
        $walk = function ($parentId, int $depth) use (&$walk, $byParent, $categoriaOptions) {
            foreach ($byParent->get((string) ($parentId ?? 0), collect()) as $cat) {
                $cat->depth = $depth;
                $categoriaOptions->push($cat);
                $walk($cat->id, $depth + 1);
            }
        };
        $walk(null, 0);

        $categoriaSeleccionada = $this->categoria_id
            ? $categoriaOptions->firstWhere('id', (int) $this->categoria_id)
            : null;

        $categoriaIds = [];
        if ($this->categoria_id) {
            $categoria = ProductCategory::with('children')->find($this->categoria_id);
            $categoriaIds = $categoria ? $categoria->descendantIds(true) : [];
        }

        $productos = Product::with(['images', 'category.parent.parent.parent.parent'])
            ->visible()
            ->when($categoriaIds, fn($q) => $q->whereIn('product_category_id', $categoriaIds))
            ->when($this->busqueda, fn($q) => $q->where('title', 'like', '%' . $this->busqueda . '%'))
            ->ordered()
            ->paginate($this->perPage);

        foreach ($productos as $producto) {
            if (! isset($this->cantidades[$producto->id])) {
                $this->cantidades[$producto->id] = 1;
            }
        }

        $quoteCards = $categoriaIds
            ? ProductCategory::visible()
                ->whereIn('id', $categoriaIds)
                ->where('solicitar_cotizacion', true)
                ->with('parent.parent.parent.parent')
                ->ordered()
                ->get()
            : collect();

        $visibleQuoteCards = $productos->currentPage() === 1 ? $quoteCards : collect();

        $productoDetalle = $this->productoDetalleId
            ? Product::with(['images', 'characteristics', 'category.parent.parent.parent.parent'])->find($this->productoDetalleId)
            : null;

        $cliente = Auth::guard('cliente')->user();
        $cliente?->loadMissing('categoriaDescuentos');

        return view('livewire.zona.productos-zona', compact('categoriaOptions', 'categoriaSeleccionada', 'productos', 'visibleQuoteCards', 'productoDetalle', 'cliente'));
    }
}
