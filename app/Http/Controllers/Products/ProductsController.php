<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\ProductCharacteristic;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $categoriaId = (string) $request->get('categoria_id', '');
        $destacado = (string) $request->get('destacado', '');
        $visible = (string) $request->get('visible', '');

        $categoryIds = [];
        if ($categoriaId) {
            $categoria = ProductCategory::find($categoriaId);
            $categoryIds = $categoria ? $categoria->descendantIds(true) : [];
        }

        $products = Product::with(['category.parent.parent.parent.parent', 'images'])
            ->whereSearch(['title', 'codigo'], $search)
            ->when($categoriaId !== '', fn($q) => $q->whereIn('product_category_id', $categoryIds ?: [0]))
            ->when($destacado !== '', fn($q) => $q->where('destacado', (bool) $destacado))
            ->when($visible !== '', fn($q) => $q->where('visible', (bool) $visible))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        $contact = Contact::first();
        $categoriaOptions = ProductCategory::treeOptions();

        return view('livewire.products.index', compact(
            'products', 'search', 'contact', 'categoriaOptions', 'categoriaId', 'destacado', 'visible'
        ));
    }

    public function saveBanner(Request $request)
    {
        $request->validate([
            'image_banner_productos' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        ]);

        $contact = Contact::first() ?? new Contact();

        if ($contact->image_banner_productos) {
            Storage::disk('public')->delete($contact->image_banner_productos);
        }

        $contact->image_banner_productos = $request->file('image_banner_productos')->store('contact/banner', 'public');
        $contact->save();

        return response()->json([
            'success' => 'Banner actualizado',
            'url'     => Storage::url($contact->image_banner_productos),
        ]);
    }

    public function removeBanner()
    {
        $contact = Contact::first();

        if (!$contact || !$contact->image_banner_productos) {
            return response()->json(['error' => 'No hay banner'], 404);
        }

        Storage::disk('public')->delete($contact->image_banner_productos);
        $contact->image_banner_productos = null;
        $contact->save();

        return response()->json(['success' => 'Banner eliminado']);
    }

    public function create()
    {
        $categories = ProductCategory::treeOptions();
        return view('livewire.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'product_category_id' => 'nullable|exists:product_categories,id',
            'orden'               => 'nullable|string|max:20',
            'precio'              => 'nullable|numeric|min:0',
            'unidades_por_paquete'=> 'nullable|integer|min:1',
            'solicitar_cotizacion'=> 'nullable',
            'ficha_tecnica'       => 'nullable|file|max:10240',
            'images'              => 'nullable|array',
            'images.*'            => 'image|max:4096',
            'cover_index'         => 'nullable|integer',
        ]);

        $data = [
            'title'               => $request->title,
            'product_category_id' => $request->product_category_id,
            'orden'               => $request->orden,
            'precio'              => $request->precio ?: null,
            'unidades_por_paquete'=> $request->unidades_por_paquete ?: null,
            'visible'             => $request->has('visible'),
            'destacado'           => $request->has('destacado'),
            'solicitar_cotizacion'=> $request->has('solicitar_cotizacion'),
        ];

        if ($request->hasFile('ficha_tecnica')) {
            $data['ficha_tecnica'] = $request->file('ficha_tecnica')->store('products/fichas', 'public');
        }

        $product = Product::create($data);

        $this->saveImages($request, $product);
        $this->saveCharacteristics($request, $product);

        return redirect()->route('products.index')->with('success', 'Producto creado.');
    }

    public function edit($id)
    {
        $product = Product::with(['images', 'characteristics'])->findOrFail($id);
        $categories = ProductCategory::treeOptions();
        return view('livewire.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'product_category_id' => 'nullable|exists:product_categories,id',
            'orden'               => 'nullable|string|max:20',
            'precio'              => 'nullable|numeric|min:0',
            'unidades_por_paquete'=> 'nullable|integer|min:1',
            'solicitar_cotizacion'=> 'nullable',
            'ficha_tecnica'       => 'nullable|file|max:10240',
            'images'              => 'nullable|array',
            'images.*'            => 'image|max:4096',
        ]);

        $product = Product::findOrFail($id);

        $data = [
            'title'               => $request->title,
            'product_category_id' => $request->product_category_id,
            'orden'               => $request->orden,
            'precio'              => $request->precio ?: null,
            'unidades_por_paquete'=> $request->unidades_por_paquete ?: null,
            'visible'             => $request->has('visible'),
            'destacado'           => $request->has('destacado'),
            'solicitar_cotizacion'=> $request->has('solicitar_cotizacion'),
        ];

        if ($request->hasFile('ficha_tecnica')) {
            if ($product->ficha_tecnica) Storage::disk('public')->delete($product->ficha_tecnica);
            $data['ficha_tecnica'] = $request->file('ficha_tecnica')->store('products/fichas', 'public');
        }

        if ($request->has('remove_ficha')) {
            if ($product->ficha_tecnica) Storage::disk('public')->delete($product->ficha_tecnica);
            $data['ficha_tecnica'] = null;
        }

        $product->update($data);

        // Update existing image orders and covers
        if ($request->has('image_orden')) {
            foreach ($request->image_orden as $imgId => $orden) {
                ProductImage::where('id', $imgId)->where('product_id', $product->id)
                    ->update(['orden' => $orden, 'is_cover' => ($request->cover_image == $imgId)]);
            }
        }

        $this->saveImages($request, $product);
        $this->saveCharacteristics($request, $product);

        return redirect()->route('products.edit', $product->id)->with('success', 'Producto actualizado.');
    }

    public function destroyImage($id)
    {
        $img = ProductImage::findOrFail($id);
        Storage::disk('public')->delete($img->image);
        $img->delete();
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);
        foreach ($product->images as $img) Storage::disk('public')->delete($img->image);
        if ($product->ficha_tecnica) Storage::disk('public')->delete($product->ficha_tecnica);
        $product->delete();
        return response()->json(['success' => 'Producto eliminado.']);
    }

    private function saveImages(Request $request, Product $product)
    {
        if (!$request->hasFile('images')) return;

        $coverIndex = (int) ($request->cover_index ?? 0);
        $hasExistingCover = $product->images()->where('is_cover', true)->exists();

        foreach ($request->file('images') as $i => $file) {
            $isCover = !$hasExistingCover && $i === $coverIndex;
            $path = $file->store('products/images', 'public');
            $product->images()->create([
                'image'    => $path,
                'is_cover' => $isCover,
                'orden'    => $request->input("new_image_orden.$i", (string)($i + 1)),
            ]);
            if ($isCover) $hasExistingCover = true;
        }
    }

    private function saveCharacteristics(Request $request, Product $product)
    {
        if (!$request->has('caracteristicas')) return;

        $product->characteristics()->delete();

        foreach ($request->caracteristicas as $char) {
            if (empty($char['nombre'])) continue;
            $product->characteristics()->create([
                'nombre' => $char['nombre'],
                'valor'  => $char['valor'] ?? '',
                'orden'  => $char['orden'] ?? '',
            ]);
        }
    }
}
