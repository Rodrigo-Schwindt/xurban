<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Distribuidor;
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
        Distribuidor::create($this->datos($request));

        return redirect()->route('admin.distribuidores.index')->with('success', 'Distribuidor creado.');
    }

    public function edit(Distribuidor $distribuidor)
    {
        return view('livewire.distribuidores.form', compact('distribuidor'));
    }

    public function update(Request $request, Distribuidor $distribuidor)
    {
        $distribuidor->update($this->datos($request));

        return redirect()->route('admin.distribuidores.index')->with('success', 'Distribuidor actualizado.');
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
}
