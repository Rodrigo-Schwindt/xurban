<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductCategoriesController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $categories = ProductCategory::with('parent.parent.parent.parent')->ordered()->get();

        $byParent = $categories->groupBy(fn ($c) => (string) ($c->parent_id ?? 0));
        $categoryRows = collect();
        $walk = function ($parentId, int $depth) use (&$walk, $byParent, $categoryRows) {
            foreach ($byParent->get((string) ($parentId ?? 0), collect()) as $cat) {
                $cat->depth = $depth;
                $categoryRows->push($cat);
                $walk($cat->id, $depth + 1);
            }
        };
        $walk(null, 0);

        if ($search !== '') {
            // Igual que whereSearch: todas las palabras, en cualquier orden, sin importar mayúsculas ni acentos.
            $normalize = fn (string $s) => mb_strtolower(\Illuminate\Support\Str::ascii($s));
            $words = preg_split('/\s+/u', $normalize($search), -1, PREG_SPLIT_NO_EMPTY);

            $categoryRows = $categoryRows->filter(function ($c) use ($normalize, $words) {
                $title = $normalize($c->title);
                foreach ($words as $word) {
                    if (! str_contains($title, $word)) {
                        return false;
                    }
                }
                return true;
            })->values();
        }

        return view('livewire.product-categories.index', compact('categoryRows', 'search'));
    }

    public function create()
    {
        $parentCategories = ProductCategory::treeOptions();
        return view('livewire.product-categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'                => 'required|string|max:255',
            'parent_id'            => 'nullable|exists:product_categories,id',
            'orden'                => 'nullable|string|max:20',
            'visible'              => 'nullable',
            'destacado'            => 'nullable',
            'solicitar_cotizacion' => 'nullable',
            'descripcion'          => 'nullable|string',
            'image'                => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        ]);

        $data = [
            'title'                => $request->title,
            'parent_id'            => $request->parent_id,
            'orden'                => $request->orden,
            'visible'              => $request->has('visible'),
            'destacado'            => $request->has('destacado'),
            'solicitar_cotizacion' => $request->has('solicitar_cotizacion'),
            'descripcion'          => $request->descripcion,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('product-categories', 'public');
        }

        ProductCategory::create($data);

        return redirect()->route('product-categories.index')->with('success', 'Categoria creada.');
    }

    public function edit($id)
    {
        $category = ProductCategory::findOrFail($id);
        $parentCategories = ProductCategory::treeOptions($category->id);

        return view('livewire.product-categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'                => 'required|string|max:255',
            'parent_id'            => 'nullable|exists:product_categories,id',
            'orden'                => 'nullable|string|max:20',
            'visible'              => 'nullable',
            'destacado'            => 'nullable',
            'solicitar_cotizacion' => 'nullable',
            'descripcion'          => 'nullable|string',
            'image'                => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'remove_image'         => 'nullable',
        ]);

        $category = ProductCategory::findOrFail($id);

        if ($request->parent_id && in_array((int) $request->parent_id, $category->descendantIds(true), true)) {
            return back()
                ->withErrors(['parent_id' => 'La categoria padre no puede ser la misma categoria ni una de sus hijas.'])
                ->withInput();
        }

        $data = [
            'title'                => $request->title,
            'parent_id'            => $request->parent_id,
            'orden'                => $request->orden,
            'visible'              => $request->has('visible'),
            'destacado'            => $request->has('destacado'),
            'solicitar_cotizacion' => $request->has('solicitar_cotizacion'),
            'descripcion'          => $request->descripcion,
        ];

        if ($request->hasFile('image')) {
            $this->deleteCategoryImage($category->image);

            $data['image'] = $request->file('image')->store('product-categories', 'public');
        }

        if ($request->has('remove_image')) {
            $this->deleteCategoryImage($category->image);

            $data['image'] = null;
        }

        $category->update($data);

        return redirect()->route('product-categories.index')->with('success', 'Categoria actualizada.');
    }

    public function toggleDestacado($id)
    {
        $category = ProductCategory::findOrFail($id);
        $category->update(['destacado' => ! $category->destacado]);

        return response()->json(['success' => 'Estado actualizado', 'destacado' => $category->destacado]);
    }

    public function destroy($id)
    {
        $category = ProductCategory::findOrFail($id);
        $this->deleteCategoryImage($category->image);

        $category->delete();
        return response()->json(['success' => 'Categoria eliminada.']);
    }

    private function deleteCategoryImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'product-categories/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
