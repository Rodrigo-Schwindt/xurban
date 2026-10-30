<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Mail\PedidoMail;
use App\Models\Carrito;
use App\Models\CarritoConfig;
use App\Models\Contact;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

use function Illuminate\Support\defer;

class CarritoController extends Controller
{
    public function realizarPedido(Request $request)
    {
        $request->validate([
            'forma_pago'   => 'nullable|integer|min:0',
            'tipo_entrega' => 'nullable|integer|min:0',
            'mensaje'      => 'nullable|string|max:2000',
            'archivo'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $cliente = Auth::guard('cliente')->user();
        $items   = Carrito::where('cliente_id', $cliente->id)
            ->with('producto')
            ->get();

        if ($items->isEmpty()) {
            return back()->withErrors(['carrito' => 'El carrito está vacío']);
        }

        $config = CarritoConfig::first();

        // Forma de pago seleccionada y su descuento
        $formasPago    = $config?->formas_pago ?? [];
        $formaPagoSel  = $formasPago[$request->integer('forma_pago')] ?? null;
        $descuentoPago = (float) ($formaPagoSel['descuento'] ?? 0);
        $nombrePago    = $formaPagoSel['nombre'] ?? null;

        $cliente->loadMissing('categoriaDescuentos');

        // Calcular subtotal y armar items (descuento por ítem según su categoría)
        $subtotal        = 0;
        $subtotalSinDesc = 0;
        $pedidoItems     = [];

        foreach ($items as $item) {
            $producto = $item->producto;
            if (! $producto) {
                continue;
            }

            $precioUd         = (float) $producto->precio;
            $unidades         = (int) ($producto->unidades_por_paquete ?? 0);
            $precioBolsa      = $unidades > 0 ? $precioUd * $unidades : $precioUd;
            $descItem         = $cliente->porcentajeDescuento($producto->product_category_id);
            $precioConDesc    = $cliente->precioConDescuento($precioBolsa, $producto->product_category_id);
            $subtotalItem     = $precioConDesc * $item->cantidad;
            $subtotal        += $subtotalItem;
            $subtotalSinDesc += $precioBolsa * $item->cantidad;

            $pedidoItems[] = [
                'producto_id'         => $producto->id,
                'nombre_producto'     => $producto->title,
                'cantidad'            => $item->cantidad,
                'precio_unitario'     => $precioBolsa,
                'descuento_porcentaje' => $descItem,
                'subtotal'            => $subtotalItem,
            ];
        }

        // Descuento agregado del pedido (combinado de todos los ítems)
        $descuentoMonto = $subtotalSinDesc - $subtotal;
        $descuentoPorc  = $subtotalSinDesc > 0 ? round($descuentoMonto / $subtotalSinDesc * 100, 2) : 0;

        // Aplicar descuento de pago sobre el subtotal ya con descuento de cliente
        $montoDescPago = $subtotal * ($descuentoPago / 100);

        // Tipo de entrega seleccionado y su costo
        $tiposEntrega   = $config?->tipos_entrega ?? [];
        $entregaIndex   = $request->integer('tipo_entrega');
        $tipoEntrega    = $tiposEntrega[$entregaIndex] ?? null;
        $costoEntrega   = (float) ($tipoEntrega['costo'] ?? 0);
        $nombreEntrega  = $tipoEntrega['nombre'] ?? null;

        // IVA sobre la base (subtotal con descuentos + costo de entrega)
        $ivaPorcentaje = (float) ($config?->iva ?? 0);
        $baseImponible = $subtotal - $montoDescPago + $costoEntrega;
        $ivaMonto      = $baseImponible * ($ivaPorcentaje / 100);

        $total = $baseImponible + $ivaMonto;

        $pedido = DB::transaction(function () use (
            $request, $cliente, $pedidoItems, $subtotal,
            $descuentoPorc, $descuentoMonto, $descuentoPago, $nombrePago,
            $nombreEntrega, $costoEntrega, $ivaPorcentaje, $ivaMonto, $total
        ) {
            $archivePath   = null;
            $archiveNombre = null;

            if ($request->hasFile('archivo')) {
                $archivo       = $request->file('archivo');
                $archivePath   = $archivo->store('pedidos/archivos', 'public');
                $archiveNombre = $archivo->getClientOriginalName();
            }

            $pedido = Pedido::create([
                'numero_pedido'       => Pedido::generarNumeroPedido(),
                'cliente_id'          => $cliente->id,
                'forma_pago'          => $nombrePago,
                'mensaje'             => $request->mensaje,
                'archivo_path'        => $archivePath,
                'archivo_nombre'      => $archiveNombre,
                'subtotal'            => $subtotal,
                'descuento_porcentaje' => $descuentoPorc,
                'descuento_monto'     => $descuentoMonto,
                'descuento_pago'      => $descuentoPago,
                'tipo_entrega'        => $nombreEntrega,
                'costo_entrega'       => $costoEntrega,
                'iva_porcentaje'      => $ivaPorcentaje,
                'iva_monto'           => $ivaMonto,
                'total'               => $total,
                'fecha_compra'        => now(),
            ]);

            foreach ($pedidoItems as $item) {
                $pedido->items()->create($item);
            }

            // Vaciar carrito
            Carrito::where('cliente_id', $cliente->id)->delete();

            return $pedido;
        });

        // Se envían después de responder, para que el cliente no espere a la conexión SMTP.
        defer(fn () => $this->notificarPedido($pedido));

        return redirect()->route('cliente.pedidos')
            ->with('toast', ['message' => '¡Pedido realizado exitosamente!', 'type' => 'success']);
    }

    /** Aviso al admin y confirmación al cliente. Un mail que falla no afecta al otro ni al pedido. */
    private function notificarPedido(Pedido $pedido): void
    {
        $pedido->load(['cliente', 'items.producto']);

        $envios = [
            'admin'   => [optional(Contact::first())->mail_adm ?: config('mail.from.address'), true],
            'cliente' => [$pedido->cliente?->email, false],
        ];

        foreach ($envios as $destinatario => [$email, $paraAdmin]) {
            if (! $email) {
                continue;
            }

            try {
                Mail::to($email)->send(new PedidoMail($pedido, $paraAdmin));
            } catch (\Throwable $e) {
                Log::error("Error al enviar mail de pedido ({$destinatario}): " . $e->getMessage(), [
                    'pedido_id' => $pedido->id,
                    'email'     => $email,
                ]);
            }
        }
    }
}
