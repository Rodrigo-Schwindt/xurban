<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\Uso;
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
        return $this->form(new Product());
    }

    public function edit($id)
    {
        return $this->form(Product::with(['images', 'characteristics', 'features', 'usos'])->findOrFail($id));
    }

    /** create y edit comparten el mismo formulario (en fatan eran dos vistas duplicadas) */
    private function form(Product $product)
    {
        return view('livewire.products.form', [
            'product'    => $product,
            'categories' => ProductCategory::treeOptions(),
            'usos'       => Uso::ordered()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->validar($request);

        $product = Product::create($this->datos($request));
        $this->guardarArchivos($request, $product);
        $this->saveImages($request, $product);
        $this->saveCharacteristics($request, $product);
        $this->saveFeatures($request, $product);
        $product->usos()->sync($request->input('usos', []));

        return redirect()->route('products.edit', $product->id)->with('success', 'Producto creado.');
    }

    public function update(Request $request, $id)
    {
        $this->validar($request);

        $product = Product::findOrFail($id);
        $product->update($this->datos($request));
        $this->guardarArchivos($request, $product);

        // Orden y portada de las imágenes existentes
        if ($request->has('image_orden')) {
            foreach ($request->image_orden as $imgId => $orden) {
                ProductImage::where('id', $imgId)->where('product_id', $product->id)
                    ->update(['orden' => $orden, 'is_cover' => ($request->cover_image == $imgId)]);
            }
        }

        $this->saveImages($request, $product);
        $this->saveCharacteristics($request, $product);
        $this->saveFeatures($request, $product);
        $product->usos()->sync($request->input('usos', []));

        return redirect()->route('products.edit', $product->id)->with('success', 'Producto actualizado.');
    }

    private function validar(Request $request): void
    {
        $archivo = 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240';

        $request->validate([
            'title'                    => 'required|string|max:255',
            'codigo'                   => 'nullable|string|max:60',
            'product_category_id'      => 'nullable|exists:product_categories,id',
            'orden'                    => 'nullable|string|max:20',
            'descripcion'              => 'nullable|string|max:20000',
            'variantes_json'           => 'nullable|json|max:200000',
            'precio'                   => 'nullable|numeric|min:0',
            'precio_usd'               => 'nullable|numeric|min:0',
            'iva'                      => 'nullable|numeric|in:0,10.5,21,27',
            'unidades_por_paquete'     => 'nullable|integer|min:1',
            'ficha_tecnica'            => $archivo,
            'instructivo'              => $archivo,
            'declaracion_jurada'       => $archivo,
            'certificaciones'          => $archivo,
            'licencia'                 => $archivo,
            'images'                   => 'nullable|array',
            'images.*'                 => 'image|max:4096',
            'usos'                     => 'nullable|array',
            'usos.*'                   => 'integer|exists:usos,id',
            'features'                 => 'nullable|array',
            'features.*.texto'         => 'nullable|string|max:120',
            'features.*.icono'         => 'nullable|image|max:2048',
            'caracteristicas'          => 'nullable|array',
            'caracteristicas.*.nombre' => 'nullable|string|max:80',
            'caracteristicas.*.valor'  => 'nullable|string|max:120',
            'caracteristicas.*.imagen' => 'nullable|image|max:2048',
        ], [], [
            'features.*.icono' => 'ícono del atributo',
            'caracteristicas.*.imagen' => 'ícono de la tabla técnica',
        ]);
    }

    private function datos(Request $request): array
    {
        return [
            'title'                => $request->title,
            'codigo'               => $request->codigo ?: null,
            'product_category_id'  => $request->product_category_id,
            'orden'                => $request->orden,
            'descripcion'          => $request->descripcion ?: null,
            'variantes'            => $this->variantes($request),
            'precio'               => $request->precio ?: null,
            'precio_usd'           => $request->precio_usd ?: null,
            'iva'                  => $request->filled('iva') ? $request->iva : 21,
            'con_stock'            => $request->has('con_stock'),
            'unidades_por_paquete' => $request->unidades_por_paquete ?: null,
            'visible'              => $request->has('visible'),
            'destacado'            => $request->has('destacado'),
            'solicitar_cotizacion' => $request->has('solicitar_cotizacion'),
        ];
    }

    /** Tabla de variantes que arma el editor del formulario (JSON en "variantes_json"), normalizada */
    private function variantes(Request $request): ?array
    {
        $datos = json_decode((string) $request->input('variantes_json'), true);
        $columnas = collect($datos['columnas'] ?? [])->take(20)->filter(fn ($c) => trim((string) ($c['titulo'] ?? '')) !== '')->map(fn ($c) => [
            'titulo' => mb_substr(trim((string) ($c['titulo'] ?? '')), 0, 80),
            'grupo'  => mb_substr(trim((string) ($c['grupo'] ?? '')), 0, 80) ?: null,
            'ancho'  => min(1120, max(0, (int) ($c['ancho'] ?? 0))) ?: null,
        ])->values();
        if ($columnas->isEmpty()) {
            return null;
        }

        $filas = collect($datos['filas'] ?? [])->take(500)
            ->map(fn ($f) => $columnas->keys()->map(fn ($i) => mb_substr(trim((string) (is_array($f) ? ($f[$i] ?? '') : '')), 0, 120))->all())
            ->filter(fn ($f) => collect($f)->contains(fn ($v) => $v !== ''))
            ->values();

        // Sin filas igual se guardan las columnas: el producto queda como familia lista para cargar códigos
        return ['columnas' => $columnas->all(), 'filas' => $filas->all()];
    }

    /** Ficha técnica, instructivo, declaración jurada, certificaciones y licencia */
    private function guardarArchivos(Request $request, Product $product): void
    {
        foreach (array_keys(Product::DESCARGAS) as $campo) {
            if ($request->hasFile($campo) || $request->has("remove_{$campo}")) {
                if ($product->{$campo}) {
                    Storage::disk('public')->delete($product->{$campo});
                }
                $product->{$campo} = $request->hasFile($campo)
                    ? $request->file($campo)->store('products/descargas', 'public')
                    : null;
            }
        }

        $product->save();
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
        $product = Product::with(['images', 'characteristics', 'features'])->findOrFail($id);
        $archivos = $product->images->pluck('image')
            ->merge($product->characteristics->pluck('imagen'))
            ->merge($product->features->pluck('icono'))
            ->merge(collect(array_keys(Product::DESCARGAS))->map(fn ($c) => $product->{$c}))
            ->filter()
            ->all();
        Storage::disk('public')->delete($archivos);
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

    /**
     * Las filas se reemplazan completas en cada guardado; las imágenes ya subidas
     * viajan como "*_actual" y las que dejan de usarse se borran del disco.
     */
    private function saveCharacteristics(Request $request, Product $product)
    {
        $anteriores = $product->characteristics()->pluck('imagen')->filter()->all();
        $product->characteristics()->delete();
        $usadas = [];

        foreach ($request->input('caracteristicas', []) as $i => $char) {
            if (empty($char['nombre'])) continue;

            $imagen = $request->hasFile("caracteristicas.$i.imagen")
                ? $request->file("caracteristicas.$i.imagen")->store('products/tabla', 'public')
                : (in_array($char['imagen_actual'] ?? null, $anteriores, true) ? $char['imagen_actual'] : null);
            $usadas[] = $imagen;

            $product->characteristics()->create([
                'nombre' => $char['nombre'],
                'valor'  => $char['valor'] ?? '',
                'imagen' => $imagen,
                'orden'  => $char['orden'] ?? '',
            ]);
        }

        Storage::disk('public')->delete(array_values(array_diff($anteriores, $usadas)));
    }

    private function saveFeatures(Request $request, Product $product)
    {
        $anteriores = $product->features()->pluck('icono')->filter()->all();
        $product->features()->delete();
        $usados = [];

        foreach ($request->input('features', []) as $i => $f) {
            if (empty($f['texto'])) continue;

            $icono = $request->hasFile("features.$i.icono")
                ? $request->file("features.$i.icono")->store('products/atributos', 'public')
                : (in_array($f['icono_actual'] ?? null, $anteriores, true) ? $f['icono_actual'] : null);
            $usados[] = $icono;

            $product->features()->create([
                'texto' => $f['texto'],
                'icono' => $icono,
                'orden' => $f['orden'] ?? '',
            ]);
        }

        Storage::disk('public')->delete(array_values(array_diff($anteriores, $usados)));
    }
}
