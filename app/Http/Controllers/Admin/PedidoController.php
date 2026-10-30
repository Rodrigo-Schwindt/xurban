<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PedidoEntregadoMail;
use App\Models\Contact;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $estado = (string) $request->get('estado', 'todos');
        $formaPago = (string) $request->get('forma_pago', 'todos');
        $fechaDesde = (string) $request->get('fecha_desde', '');
        $fechaHasta = (string) $request->get('fecha_hasta', '');

        $pedidos = Pedido::with('cliente')
            ->withCount('items')
            ->whereSearch(['numero_pedido', 'cliente.nombre', 'cliente.email'], $search)
            ->when($estado === 'pendientes', fn ($q) => $q->where('cancelado', false)->where('entregado', false))
            ->when($estado === 'entregados', fn ($q) => $q->where('cancelado', false)->where('entregado', true))
            ->when($estado === 'cancelados', fn ($q) => $q->where('cancelado', true))
            ->when($formaPago !== 'todos', fn ($q) => $q->where('forma_pago', $formaPago))
            ->when($fechaDesde !== '', fn ($q) => $q->whereDate('fecha_compra', '>=', $fechaDesde))
            ->when($fechaHasta !== '', fn ($q) => $q->whereDate('fecha_compra', '<=', $fechaHasta))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $formasPago = Pedido::whereNotNull('forma_pago')->distinct()->orderBy('forma_pago')->pluck('forma_pago');

        return view('livewire.pedidos.index', compact(
            'pedidos', 'search', 'estado', 'formaPago', 'fechaDesde', 'fechaHasta', 'formasPago'
        ));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['cliente', 'items.producto']);

        return view('livewire.pedidos.show', compact('pedido'));
    }

    public function print(Pedido $pedido)
    {
        $pedido->load(['cliente', 'items.producto']);
        $contact = Contact::first();

        return view('livewire.pedidos.print', compact('pedido', 'contact'));
    }

    public function toggleEntregado(Pedido $pedido)
    {
        if ($pedido->entregado) {
            $pedido->update(['entregado' => false, 'fecha_entregado' => null]);

            return back()->with('success', 'Pedido marcado como pendiente.');
        }

        $pedido->marcarComoEntregado();
        $this->notifyPedidoEntregado($pedido->fresh(['cliente', 'items']));

        return back()->with('success', 'Pedido marcado como entregado.');
    }

    public function toggleCancelado(Pedido $pedido)
    {
        $pedido->update(['cancelado' => ! $pedido->cancelado]);

        return back()->with('success', $pedido->cancelado ? 'Pedido cancelado.' : 'Pedido reactivado.');
    }

    public function updateFechaEntrega(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'fecha_entrega' => 'nullable|date',
        ]);

        $pedido->update(['fecha_entrega' => $data['fecha_entrega'] ?? null]);

        return back()->with('success', 'Fecha de entrega actualizada.');
    }

    public function destroy(Pedido $pedido)
    {
        if ($pedido->archivo_path) {
            Storage::disk('public')->delete($pedido->archivo_path);
        }

        $pedido->delete();

        return redirect()->route('admin.pedidos.index')->with('success', 'Pedido eliminado.');
    }

    private function notifyPedidoEntregado(Pedido $pedido): void
    {
        if (! $pedido->cliente?->email) {
            return;
        }

        try {
            Mail::to($pedido->cliente->email)->send(new PedidoEntregadoMail($pedido));
        } catch (\Throwable $e) {
            Log::error('Error al enviar email de pedido entregado: ' . $e->getMessage(), [
                'pedido_id' => $pedido->id,
                'email' => $pedido->cliente->email,
            ]);
        }
    }
}
