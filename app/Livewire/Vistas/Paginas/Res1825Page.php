<?php

namespace App\Livewire\Vistas\Paginas;

use App\Models\Pagina;
use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * RES 18/25: buscador de documentación por producto
 * (declaración jurada, licencia, ficha técnica e instructivo).
 */
#[Layout('layouts.public')]
class Res1825Page extends Component
{
    #[Url(as: 'categoria')]
    public $categoriaId = '';

    #[Url(as: 'producto')]
    public $productoId = '';

    public $busqueda = '';

    public const DOCUMENTOS = [
        'declaracion_jurada' => 'Declaración jurada',
        'licencia'           => 'Licencia',
        'ficha_tecnica'      => 'Ficha técnica',
        'instructivo'        => 'Instructivo',
    ];

    public function updatedCategoriaId(): void
    {
        $this->productoId = '';
    }

    public function updatedBusqueda(): void
    {
        $coincidencias = $this->productosQuery()->limit(2)->pluck('id');
        $this->productoId = $coincidencias->count() === 1 ? (string) $coincidencias->first() : '';
    }

    private function productosQuery()
    {
        $categoria = $this->categoriaId ? ProductCategory::find($this->categoriaId) : null;
        $busqueda = trim($this->busqueda);

        return Product::visible()
            ->when($categoria, fn ($q) => $q->whereIn('product_category_id', $categoria->descendantIds(true)))
            ->when($busqueda !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$busqueda}%")
                ->orWhere('codigo', 'like', "%{$busqueda}%")))
            ->ordered();
    }

    public function render()
    {
        $producto = $this->productoId ? Product::visible()->find($this->productoId) : null;

        return view('livewire.vistas.paginas.res-18-25', [
            'pagina'     => Pagina::slug('res-18-25'),
            'categorias' => ProductCategory::treeOptions(),
            'productos'  => $this->productosQuery()->limit(200)->get(['id', 'title', 'codigo']),
            'producto'   => $producto,
        ])->title('RES 18/25 | X-Urban');
    }
}
