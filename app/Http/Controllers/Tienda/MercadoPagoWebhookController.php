<?php

namespace App\Http\Controllers\Tienda;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Support\MercadoPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/** Notificaciones de Mercado Pago: se verifica el pago contra la API antes de tocar la venta */
class MercadoPagoWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        $tipo = $request->input('type') ?? $request->input('topic');
        $paymentId = $request->input('data.id') ?? $request->input('id');

        if ($tipo !== 'payment' || ! $paymentId || ! MercadoPago::configurado()) {
            return response()->json(['ok' => true]);
        }

        if (! MercadoPago::firmaValida($request->header('x-signature'), $request->header('x-request-id'), (string) $paymentId)) {
            Log::warning('Webhook de Mercado Pago con firma inválida', ['payment_id' => $paymentId]);
            return response()->json(['error' => 'firma'], 401);
        }

        $pago = MercadoPago::obtenerPago((string) $paymentId);
        $venta = $pago ? Venta::find($pago['external_reference'] ?? null) : null;

        if ($venta) {
            MercadoPago::sincronizar($venta, (string) $paymentId);
        }

        return response()->json(['ok' => true]);
    }
}
