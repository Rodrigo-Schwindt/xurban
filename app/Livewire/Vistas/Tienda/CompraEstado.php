<?php

namespace App\Livewire\Vistas\Tienda;

use App\Models\CarritoConfig;
use App\Models\Venta;
use App\Support\MercadoPago;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Página de la compra (/compra/{token}): confirmación, datos de transferencia y regreso desde Mercado Pago.
 * El token largo hace de "llave": se manda por mail y no se puede adivinar.
 */
#[Layout('layouts.public')]
class CompraEstado extends Component
{
    public Venta $venta;

    public function mount(string $token): void
    {
        $this->venta = Venta::where('token', $token)->with('items')->firstOrFail();

        // Vuelta desde Mercado Pago: se confirma consultando la API, no se confía en el querystring
        $paymentId = request('payment_id') ?: request('collection_id');
        if ($paymentId && MercadoPago::configurado() && $this->venta->estado === 'pendiente_pago') {
            try {
                MercadoPago::sincronizar($this->venta, (string) $paymentId);
                $this->venta->refresh();
            } catch (\Throwable $e) {
                Log::warning('No se pudo verificar el pago de MP: ' . $e->getMessage(), ['venta_id' => $this->venta->id]);
            }
        }
    }

    public function reintentarPago()
    {
        if ($this->venta->estado !== 'pendiente_pago' || $this->venta->forma_pago !== 'mercadopago' || ! MercadoPago::configurado()) {
            return null;
        }

        try {
            [$id, $initPoint] = MercadoPago::crearPreferencia($this->venta);
            $this->venta->update(['mp_preference_id' => $id]);

            return redirect()->away($initPoint);
        } catch (\Throwable $e) {
            Log::error('Mercado Pago (reintento): ' . $e->getMessage(), ['venta_id' => $this->venta->id]);
            $this->dispatch('show-toast', ['message' => 'Mercado Pago no responde en este momento. Probá en unos minutos o pagá por transferencia.', 'type' => 'error']);
        }

        return null;
    }

    public function render()
    {
        return view('livewire.vistas.tienda.compra-estado', [
            'config'   => CarritoConfig::first(),
            'mpStatus' => request('status') ?: request('collection_status'),
        ])->title('Pedido ' . $this->venta->numero . ' | X-Urban');
    }
}
