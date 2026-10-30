<?php

namespace App\Livewire\Vistas\Productos;

use App\Models\Contact;
use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.public2')]
class ProductosPublic extends Component
{
    use WithPagination;

    public $category = null;

    protected $queryString = ['category' => ['except' => null]];

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function setCategory(?int $categoryId = null): void
    {
        $this->category = $categoryId;
        $this->resetPage();
    }

    public function render()
    {
        $contact = Contact::first();

        $categoryTree = ProductCategory::visible()
            ->roots()
            ->ordered()
            ->with('childrenRecursive')
            ->get();

        $selectedCategory = $this->category
            ? ProductCategory::visible()
                ->with(['parent.parent.parent.parent', 'childrenRecursive'])
                ->find($this->category)
            : null;

        if ($this->category && ! $selectedCategory) {
            $this->category = null;
        }

        $categoryIds = $selectedCategory ? $selectedCategory->descendantIds(true) : [];
        $openCategoryIds = [];

        $categoryPath = $selectedCategory;
        while ($categoryPath) {
            $openCategoryIds[] = $categoryPath->id;
            $categoryPath = $categoryPath->parent;
        }

        $products = Product::with(['images', 'category.parent.parent.parent.parent'])
            ->visible()
            ->when($categoryIds, fn ($q) => $q->whereIn('product_category_id', $categoryIds))
            ->ordered()
            ->paginate(9);

        $quoteCards = $selectedCategory
            ? ProductCategory::visible()
                ->whereIn('id', $categoryIds)
                ->where('solicitar_cotizacion', true)
                ->with('parent.parent.parent.parent')
                ->ordered()
                ->get()
            : collect();

        return view('livewire.vistas.productos.productos-public', compact(
            'contact',
            'categoryTree',
            'products',
            'selectedCategory',
            'openCategoryIds',
            'quoteCards'
        ));
    }
}
