<?php

namespace App\Http\Controllers\Metadata;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Metadata;
use App\Models\Product;
use App\Models\Novedades;

class MetadataCrud extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');

        $sectionOrder = [
            'home'       => 1,
            'nosotros'   => 2,
            'productos'  => 3,
            'novedades'  => 4,
            'contacto'   => 5,
        ];

        $case = 'CASE ';
        foreach ($sectionOrder as $sec => $ord) {
            $case .= "WHEN section = '$sec' THEN $ord ";
        }
        $case .= 'ELSE 999 END';

        $query = Metadata::query()->whereSearch(['section', 'keywords', 'description'], $search);

        $items = $query->orderByRaw($case)
                       ->orderBy('section')
                       ->paginate(10)
                       ->withQueryString();

        $productos = Product::orderBy('codigo')->orderBy('title')->get();
        $novedades = Novedades::orderBy('title')->get();

        return view('livewire.metadata.crud', [
            'items'    => $items,
            'search'   => $search,
            'sections' => ['home', 'nosotros', 'productos', 'novedades', 'contacto'],
            'products' => $productos,
            'novedades' => $novedades,
        ]);
    }

    public function save(Request $request)
    {
        $metadataType = $request->metadataType;

        $rules = [
            'keywords'     => 'required|string',
            'description'  => 'required|string|max:160',
            'metadataType' => 'required|in:section,producto,novedad',
        ];

        if ($metadataType === 'section') {
            $rules['section'] = 'required|string|max:255';
        } else {
            $rules['itemId'] = 'required|integer';
        }

        $data = $request->validate($rules, [
            'section.required'  => 'Debes seleccionar una sección.',
            'itemId.required'   => 'Debes seleccionar un elemento.',
            'keywords.required' => 'Las keywords son obligatorias.',
            'description.required' => 'La descripción es obligatoria.',
            'description.max'  => 'La descripción no puede superar los 160 caracteres.',
        ]);

        // La sección es la identidad real de cada metadato: si ya existe una fila
        // para esta página/producto/novedad (por ejemplo autogenerada al visitar
        // la ficha pública), guardar la actualiza en vez de chocar con el unique.
        if ($metadataType === 'section') {
            $section = $data['section'];
        } else {
            $prefix = $metadataType === 'producto' ? 'producto-' : 'novedad-';
            $section = $prefix . $data['itemId'];
        }

        Metadata::updateOrCreate(
            ['section' => $section],
            [
                'keywords'    => $data['keywords'],
                'description' => $data['description'],
            ]
        );

        return redirect()->route('admin.metadata')
            ->with('success', 'Metadato guardado correctamente');
    }

    public function generateProducts()
    {
        $created = 0;
        $existing = 0;

        Product::with(['category', 'characteristics'])
            ->orderBy('id')
            ->chunkById(100, function ($productos) use (&$created, &$existing) {
                foreach ($productos as $producto) {
                    $generated = Metadata::fromProduct($producto);

                    $metadata = Metadata::firstOrCreate(
                        ['section' => $generated->section],
                        [
                            'keywords' => $generated->keywords,
                            'description' => $generated->description,
                        ]
                    );

                    $metadata->wasRecentlyCreated ? $created++ : $existing++;
                }
            });

        return redirect()->route('admin.metadata')
            ->with('success', "Metadata de productos generada. Nuevas: {$created}. Existentes sin modificar: {$existing}.");
    }

    public function delete($id)
    {
        Metadata::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
