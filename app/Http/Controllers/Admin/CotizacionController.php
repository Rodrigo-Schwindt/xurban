<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use Illuminate\Http\Request;

class CotizacionController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $estado = (string) $request->get('estado', 'todos');

        $cotizaciones = Cotizacion::with(['product', 'category', 'cliente'])
            ->whereSearch(['nombre', 'email', 'celular', 'producto_titulo', 'categoria_titulo', 'product.title', 'product.codigo'], $search)
            ->when(in_array($estado, $this->estados(), true), fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('livewire.cotizaciones.index', compact('cotizaciones', 'search', 'estado'));
    }

    public function show(Cotizacion $cotizacion)
    {
        $cotizacion->load(['product.category.parent.parent.parent.parent', 'category.parent.parent.parent.parent', 'cliente']);
        $cotizacion->marcarLeida();

        return view('livewire.cotizaciones.show', compact('cotizacion'));
    }

    public function updateEstado(Request $request, Cotizacion $cotizacion)
    {
        $data = $request->validate([
            'estado' => 'required|in:' . implode(',', $this->estados()),
        ]);

        $cotizacion->estado = $data['estado'];
        $cotizacion->respondida_at = $data['estado'] === Cotizacion::ESTADO_RESPONDIDA ? now() : null;
        $cotizacion->save();

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(Cotizacion $cotizacion)
    {
        $cotizacion->delete();

        return redirect()->route('admin.cotizaciones.index')->with('success', 'Cotizacion eliminada.');
    }

    private function estados(): array
    {
        return [
            Cotizacion::ESTADO_PENDIENTE,
            Cotizacion::ESTADO_RESPONDIDA,
            Cotizacion::ESTADO_DESCARTADA,
        ];
    }
}
