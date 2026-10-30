<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Órdenes de compra que suben los distribuidores desde la zona privada */
class OrdenCompraController extends Controller
{
    public function index(Request $request)
    {
        $estado = array_key_exists($request->get('estado'), OrdenCompra::ESTADOS) ? $request->get('estado') : '';

        $ordenes = OrdenCompra::with('cliente')
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // Al abrir el listado se dan por vistas las nuevas
        OrdenCompra::whereNull('leida_at')->update(['leida_at' => now()]);

        return view('livewire.ordenes-compra.index', compact('ordenes', 'estado'));
    }

    public function updateEstado(Request $request, OrdenCompra $orden)
    {
        $data = $request->validate(['estado' => ['required', Rule::in(array_keys(OrdenCompra::ESTADOS))]]);
        $orden->update(['estado' => $data['estado']]);

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(OrdenCompra $orden)
    {
        Storage::disk('public')->delete($orden->archivo_path);
        $orden->delete();

        return response()->json(['success' => 'Orden eliminada.']);
    }
}
