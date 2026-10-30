<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Uso;
use Illuminate\Http\Request;

/** "Usos" de los productos (filtro del catálogo). Se administran todos desde una sola pantalla. */
class UsoController extends Controller
{
    public function index()
    {
        return view('livewire.usos.index', [
            'usos' => Uso::withCount('products')->ordered()->get(),
        ]);
    }

    public function store(Request $request)
    {
        Uso::create($this->datos($request));

        return back()->with('success', 'Uso agregado.');
    }

    public function update(Request $request, Uso $uso)
    {
        $uso->update($this->datos($request));

        return back()->with('success', 'Uso actualizado.');
    }

    public function destroy(Uso $uso)
    {
        $uso->delete();

        return response()->json(['success' => 'Uso eliminado.']);
    }

    private function datos(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:120',
            'orden' => 'nullable|string|max:20',
        ]);
    }
}
