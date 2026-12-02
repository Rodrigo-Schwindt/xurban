<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Distribuidor;
use App\Support\Geocodificador;
use Illuminate\Http\Request;

class DistribuidorController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $distribuidores = Distribuidor::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nombre', 'like', "%{$search}%")
                ->orWhere('localidad', 'like', "%{$search}%")
                ->orWhere('provincia', 'like', "%{$search}%")))
            ->ordered()
            ->paginate(20)
            ->withQueryString();

        return view('livewire.distribuidores.index', compact('distribuidores', 'search'));
    }

    public function create()
    {
        return view('livewire.distribuidores.form', ['distribuidor' => new Distribuidor(['visible' => true])]);
    }

    public function store(Request $request)
    {
        [$data, $aviso] = $this->conUbicacion($this->datos($request));
        Distribuidor::create($data);

        return redirect()->route('admin.distribuidores.index')->with('success', 'Distribuidor creado.' . $aviso);
    }

    public function edit(Distribuidor $distribuidor)
    {
        return view('livewire.distribuidores.form', compact('distribuidor'));
    }

    public function update(Request $request, Distribuidor $distribuidor)
    {
        [$data, $aviso] = $this->conUbicacion($this->datos($request));
        $distribuidor->update($data);

        return redirect()->route('admin.distribuidores.index')->with('success', 'Distribuidor actualizado.' . $aviso);
    }

    public function destroy(Distribuidor $distribuidor)
    {
        $distribuidor->delete();

        return response()->json(['success' => 'Distribuidor eliminado.']);
    }

    private function datos(Request $request): array
    {
        $data = $request->validate([
            'nombre'    => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'localidad' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
            'telefono'  => 'nullable|string|max:255',
            'email'     => 'nullable|email|max:255',
            'web'       => 'nullable|string|max:255',
            'lat'       => 'nullable|numeric|between:-90,90',
            'lng'       => 'nullable|numeric|between:-180,180',
            'orden'     => 'nullable|string|max:20',
        ]);

        return $data + ['visible' => $request->boolean('visible')];
    }

    /** Botón "Generar ubicación" del formulario: dirección → coordenadas (JSON) */
    public function geocodificar(Request $request)
    {
        $data = $request->validate([
            'direccion' => 'nullable|string|max:255',
            'localidad' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
        ]);

        if (blank($data['direccion'] ?? null) && blank($data['localidad'] ?? null)) {
            return response()->json(['error' => 'Completá la dirección y la localidad primero.'], 422);
        }

        $res = Geocodificador::buscar($data['direccion'] ?? null, $data['localidad'] ?? null, $data['provincia'] ?? null);

        return $res
            ? response()->json($res)
            : response()->json(['error' => 'No encontramos esa dirección. Ubicala con un clic en el mapa.'], 404);
    }

    /** Si se guarda sin pin (sin lat/lng), se genera solo a partir de la dirección */
    private function conUbicacion(array $data): array
    {
        if (filled($data['lat'] ?? null) && filled($data['lng'] ?? null)) {
            return [$data, ''];
        }

        $res = Geocodificador::buscar($data['direccion'] ?? null, $data['localidad'] ?? null, $data['provincia'] ?? null);
        if (! $res) {
            return [array_merge($data, ['lat' => null, 'lng' => null]), ' No se pudo ubicar la dirección en el mapa: editalo y ubicalo con un clic.'];
        }

        return [
            array_merge($data, ['lat' => $res['lat'], 'lng' => $res['lng']]),
            $res['aproximada'] ? ' Se ubicó en el mapa solo por localidad (aproximado): editalo para ajustar el pin.' : ' Se ubicó en el mapa automáticamente.',
        ];
    }
}
