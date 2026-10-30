<?php

namespace App\Livewire\Zona;

use App\Models\Carrito;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/** Listado de productos de la zona privada ("Productos (zona privada)" del Figma), precios en USD */
#[Layout('layouts.zone')]
class ProductosZona extends Component
{
    use WithPagination;

    #[Url(keep: true, except: '')]
    public $busqueda = '';

    #[Url(except: '')]
    public $categoria = '';

    #[Url(except: '')]
    public $subcategoria = '';

    #[Url(except: '')]
    public $producto = '';

    public array $cantidades = [];

    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            session()->flash('openLoginModal', true);
            return redirect()->route('home');
        }
    }

    public function updatedCategoria(): void
    {
        $this->subcategoria = '';
        $this->producto = '';
        $this->resetPage();
    }

    public function updatedSubcategoria(): void
    {
        $this->producto = '';
        $this->resetPage();
    }

    public function updatedProducto(): void
    {
        $this->resetPage();
    }

    public function buscar(): void
    {
        $this->resetPage();
    }

    public function limpiarFiltros(): void
    {
        $this->reset(['busqueda', 'categoria', 'subcategoria', 'producto']);
        $this->resetPage();
    }

    public function incrementar(int $id): void
    {
        $this->cantidades[$id] = min(999, $this->cantidad($id) + 1);
    }

    public function decrementar(int $id): void
    {
        $this->cantidades[$id] = max(1, $this->cantidad($id) - 1);
    }

    public function updatedCantidades($value, $id): void
    {
        $this->cantidades[$id] = $this->cantidad($id);
    }

    private function cantidad(int $id): int
    {
        return min(999, max(1, (int) preg_replace('/\D/', '', (string) ($this->cantidades[$id] ?? 1))));
    }

    public function agregarAlCarrito(int $id): void
    {
        $producto = Product::visible()->find($id);

        if (! $producto || ! $producto->vendibleDistribuidor()) {
            $this->dispatch('show-toast', ['message' => 'Este producto todavía no tiene precio para distribuidores.', 'type' => 'error']);
            return;
        }

        Carrito::agregar(Auth::guard('cliente')->id(), $producto, $this->cantidad($id));
        $this->cantidades[$id] = 1;

        $this->dispatch('show-toast', ['message' => "{$producto->title} agregado al carrito", 'type' => 'success']);
        $this->dispatch('carrito-actualizado');
    }

    /** Ids de categoría a filtrar según el nivel más específico elegido */
    private function categoriaIds(): array
    {
        $id = $this->subcategoria ?: $this->categoria;

        return $id ? (ProductCategory::find($id)?->descendantIds(true) ?? [0]) : [];
    }

    private function query()
    {
        $busqueda = trim((string) $this->busqueda);
        $ids = $this->categoriaIds();

        return Product::visible()
            ->when($ids, fn ($q) => $q->whereIn('product_category_id', $ids))
            ->when($busqueda !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$busqueda}%")
                ->orWhere('codigo', 'like', "%{$busqueda}%")));
    }

    public function render()
    {
        $raices = ProductCategory::visible()->roots()->ordered()->get();
        $subcategorias = $this->categoria
            ? ProductCategory::visible()->where('parent_id', $this->categoria)->ordered()->get()
            : collect();

        $productos = $this->query()
            ->when($this->producto, fn ($q) => $q->whereKey($this->producto))
            ->with(['images', 'category'])
            ->ordered()
            ->paginate(20);

        foreach ($productos as $p) {
            $this->cantidades[$p->id] ??= 1;
        }

        $cliente = Auth::guard('cliente')->user();
        $cliente?->loadMissing('categoriaDescuentos');

        return view('livewire.zona.productos-zona', [
            'raices'        => $raices,
            'subcategorias' => $subcategorias,
            'opcionesProducto' => $this->query()->ordered()->limit(300)->get(['id', 'title', 'codigo']),
            'productos'     => $productos,
            'cliente'       => $cliente,
        ])->title('Productos | Zona privada X-Urban');
    }
}
