<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $estado = (string) $request->get('estado', 'todos');

        $pagos = Pago::with('cliente')
            ->whereSearch(['banco', 'sucursal', 'facturas', 'cliente.nombre', 'cliente.email'], $search)
            ->when(in_array($estado, $this->estados(), true), fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('livewire.pagos.index', compact('pagos', 'search', 'estado'));
    }

    public function show(Pago $pago)
    {
        $pago->load('cliente');
        $pago->marcarLeida();

        return view('livewire.pagos.show', compact('pago'));
    }

    public function updateEstado(Request $request, Pago $pago)
    {
        $data = $request->validate([
            'estado' => 'required|in:' . implode(',', $this->estados()),
        ]);

        $pago->estado = $data['estado'];
        $pago->revisada_at = $data['estado'] === Pago::ESTADO_REVISADO ? now() : null;
        $pago->save();

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();

        return redirect()->route('admin.pagos.index')->with('success', 'Comprobante eliminado.');
    }

    private function estados(): array
    {
        return [
            Pago::ESTADO_PENDIENTE,
            Pago::ESTADO_REVISADO,
            Pago::ESTADO_DESCARTADO,
        ];
    }
}
