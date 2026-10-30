<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Compras de la tienda pública */
class VentaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $estado = array_key_exists($request->get('estado'), Venta::ESTADOS) ? $request->get('estado') : '';

        $ventas = Venta::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('numero', 'like', "%{$search}%")
                ->orWhere('nombre', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")))
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('livewire.ventas.index', compact('ventas', 'search', 'estado'));
    }

    public function show(Venta $venta)
    {
        $venta->load('items.product');

        return view('livewire.ventas.show', compact('venta'));
    }

    public function updateEstado(Request $request, Venta $venta)
    {
        $data = $request->validate(['estado' => ['required', Rule::in(array_keys(Venta::ESTADOS))]]);

        // Marcar como pagada a mano (ej. transferencia recibida) deja registrada la fecha
        $venta->forceFill([
            'estado' => $data['estado'],
            'pagada_at' => $data['estado'] !== 'pendiente_pago' && $data['estado'] !== 'cancelada' ? ($venta->pagada_at ?? now()) : $venta->pagada_at,
        ])->save();

        return back()->with('success', 'Estado actualizado.');
    }
}
