<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ListaPrecio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ListaPrecioController extends Controller
{
    public function index()
    {
        $listas = ListaPrecio::orderBy('orden')->orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.lista.index', compact('listas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'  => 'required|string|max:255',
            'archivo' => 'required|file|mimes:pdf,xls,xlsx,csv|max:10240',
            'orden'   => 'nullable|integer|min:0',
        ]);

        $archivo = $request->file('archivo');
        $path    = $archivo->store('listas-precios', 'public');

        ListaPrecio::create([
            'nombre'         => $request->nombre,
            'archivo_path'   => $path,
            'archivo_nombre' => $archivo->getClientOriginalName(),
            'orden'          => $request->orden ?? 0,
            'publicado'      => true,
        ]);

        return redirect()->route('admin.lista-precios')->with('success', 'Lista de precios agregada exitosamente');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nombre'  => 'required|string|max:255',
            'archivo' => 'nullable|file|mimes:pdf,xls,xlsx,csv|max:10240',
            'orden'   => 'nullable|integer|min:0',
        ]);

        $lista = ListaPrecio::findOrFail($id);
        $lista->nombre = $request->nombre;
        $lista->orden  = $request->orden ?? 0;

        if ($request->hasFile('archivo')) {
            if ($lista->archivo_path) {
                Storage::disk('public')->delete($lista->archivo_path);
            }
            $archivo = $request->file('archivo');
            $lista->archivo_path   = $archivo->store('listas-precios', 'public');
            $lista->archivo_nombre = $archivo->getClientOriginalName();
        }

        $lista->save();

        return redirect()->route('admin.lista-precios')->with('success', 'Lista de precios actualizada');
    }

    public function togglePublicado(int $id)
    {
        $lista = ListaPrecio::findOrFail($id);
        $lista->update(['publicado' => ! $lista->publicado]);

        return back();
    }

    public function destroy(int $id)
    {
        $lista = ListaPrecio::findOrFail($id);

        if ($lista->archivo_path) {
            Storage::disk('public')->delete($lista->archivo_path);
        }
        $lista->delete();

        return redirect()->route('admin.lista-precios')->with('success', 'Lista de precios eliminada');
    }
}
