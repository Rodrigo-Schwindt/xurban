<?php

namespace App\Livewire\Vistas\Productos;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Uso;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/** Listado público por categoría (frames "… A" del Figma): árbol lateral, filtro por usos y buscador */
#[Layout('layouts.public')]
class ProductosPublic extends Component
{
    use WithPagination;

    #[Url(except: null)]
    public $category = null;

    #[Url(except: null)]
    public $uso = null;

    #[Url(except: '')]
    public $search = '';

    #[Url(as: 'stock', except: false)]
    public $conStock = false;

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedConStock(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setCategory(?int $categoryId = null): void
    {
        $this->category = $categoryId;
        $this->resetPage();
    }

    public function setUso(?int $usoId = null): void
    {
        $this->uso = $this->uso == $usoId ? null : $usoId;
        $this->resetPage();
    }

    public function limpiar(): void
    {
        $this->reset(['category', 'uso', 'search', 'conStock']);
        $this->resetPage();
    }

    public function render()
    {
        $categoryTree = ProductCategory::visible()->roots()->ordered()->with('childrenRecursive')->get();

        $selectedCategory = $this->category
            ? ProductCategory::visible()->with(['parent.parent.parent.parent', 'childrenRecursive'])->find($this->category)
            : null;

        if ($this->category && ! $selectedCategory) {
            $this->category = null;
        }

        // Ancestros de la categoría elegida: quedan desplegados en el árbol
        $openCategoryIds = [];
        for ($c = $selectedCategory; $c; $c = $c->parent) {
            $openCategoryIds[] = $c->id;
        }

        $categoryIds = $selectedCategory ? $selectedCategory->descendantIds(true) : [];
        $search = trim((string) $this->search);

        $products = Product::with(['images', 'category.parent.parent.parent.parent'])
            ->visible()
            ->when($categoryIds, fn ($q) => $q->whereIn('product_category_id', $categoryIds))
            ->when($this->uso, fn ($q) => $q->whereHas('usos', fn ($u) => $u->where('usos.id', $this->uso)))
            ->when($this->conStock, fn ($q) => $q->where('con_stock', true))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$search}%")
                ->orWhere('codigo', 'like', "%{$search}%")))
            ->ordered()
            ->paginate(12);

        // El filtro "Con stock" solo tiene sentido si en la categoría raíz hay productos con precio
        $raiz = $selectedCategory;
        while ($raiz?->parent) {
            $raiz = $raiz->parent;
        }
        $mostrarStock = ! $raiz || (! $raiz->solicitar_cotizacion && Product::visible()
            ->whereIn('product_category_id', $raiz->descendantIds(true))
            ->where('precio', '>', 0)
            ->exists());

        $titulo = $selectedCategory?->title ?? ($search !== '' ? "Resultados para “{$search}”" : 'Productos');

        return view('livewire.vistas.productos.productos-public', [
            'categoryTree'     => $categoryTree,
            'selectedCategory' => $selectedCategory,
            'openCategoryIds'  => $openCategoryIds,
            'usos'             => Uso::ordered()->whereHas('products', fn ($q) => $q->visible())->get(),
            'products'         => $products,
            'titulo'           => $titulo,
            'mostrarStock'     => $mostrarStock,
        ])->title($titulo . ' | X-Urban');
    }
}
