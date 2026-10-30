<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Mail\PedidoMail;
use App\Models\Carrito;
use App\Models\Contact;
use App\Models\OrdenCompra;
use App\Models\Pedido;
use App\Support\PedidoDistribuidor;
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
            'tipo_entrega' => 'nullable|integer|min:0',
            'mensaje'      => 'nullable|string|max:2000',
            'archivo'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $cliente = Auth::guard('cliente')->user();
        $calculo = PedidoDistribuidor::calcular($cliente, $request->filled('tipo_entrega') ? $request->integer('tipo_entrega') : null);

        if ($calculo['lineas']->isEmpty()) {
            return back()->withErrors(['carrito' => 'El carrito está vacío']);
        }

        $pedido = DB::transaction(function () use ($request, $cliente, $calculo) {
            $archivo = $request->file('archivo');
            $ivas = $calculo['ivas'];

            $pedido = Pedido::create([
                'numero_pedido'        => Pedido::generarNumeroPedido(),
                'cliente_id'           => $cliente->id,
                'forma_pago'           => null,
                'mensaje'              => $request->mensaje,
                'archivo_path'         => $archivo?->store('pedidos/archivos', 'public'),
                'archivo_nombre'       => $archivo?->getClientOriginalName(),
                'subtotal'             => $calculo['subtotal'],
                'descuento_porcentaje' => $calculo['subtotalLista'] > 0 ? round($calculo['descuento'] / $calculo['subtotalLista'] * 100, 2) : 0,
                'descuento_monto'      => $calculo['descuento'],
                'descuento_pago'       => 0,
                'tipo_entrega'         => $calculo['entrega']['nombre'] ?? null,
                'costo_entrega'        => $calculo['costoEntrega'],
                // Con alícuotas mezcladas queda 0: el detalle real está en iva_detalle
                'iva_porcentaje'       => count($ivas) === 1 ? (float) array_key_first($ivas) : 0,
                'iva_monto'            => $calculo['ivaTotal'],
                'iva_detalle'          => $ivas,
                'total'                => $calculo['total'],
                'fecha_compra'         => now(),
            ]);

            foreach ($calculo['lineas'] as $l) {
                $pedido->items()->create([
                    'producto_id'          => $l['producto']->id,
                    'nombre_producto'      => trim(($l['producto']->codigo ? $l['producto']->codigo . ' - ' : '') . $l['producto']->title),
                    'cantidad'             => $l['item']->cantidad,
                    'precio_unitario'      => $l['lista'],
                    'descuento_porcentaje' => $l['descuento'],
                    'subtotal'             => $l['subtotal'],
                ]);
            }

            Carrito::where('cliente_id', $cliente->id)->delete();

            return $pedido;
        });

        // Se envían después de responder, para que el cliente no espere a la conexión SMTP.
        defer(fn () => $this->notificarPedido($pedido));

        return redirect()->route('cliente.pedidos')
            ->with('toast', ['message' => '¡Pedido realizado exitosamente!', 'type' => 'success']);
    }

    public function subirOrdenCompra(Request $request)
    {
        $request->validate([
            'archivo'    => 'required|file|mimes:pdf,xls,xlsx,csv,jpg,jpeg,png|max:10240',
            'comentario' => 'nullable|string|max:2000',
        ]);

        $cliente = Auth::guard('cliente')->user();
        $archivo = $request->file('archivo');

        $orden = OrdenCompra::create([
            'cliente_id'     => $cliente->id,
            'archivo_path'   => $archivo->store('ordenes-compra', 'public'),
            'archivo_nombre' => $archivo->getClientOriginalName(),
            'comentario'     => $request->comentario,
        ]);

        defer(function () use ($orden, $cliente) {
            $destino = optional(Contact::first())->mail_adm ?: config('mail.from.address');
            if (! $destino) {
                return;
            }
            try {
                Mail::raw(
                    "El distribuidor {$cliente->nombre} ({$cliente->email}) subió una orden de compra.\n\n"
                    . 'Comentario: ' . ($orden->comentario ?: '-') . "\n\n"
                    . 'Ver en el admin: ' . route('admin.ordenes-compra.index'),
                    fn ($m) => $m->to($destino)->subject("Nueva orden de compra - {$cliente->nombre}")
                );
            } catch (\Throwable $e) {
                Log::error('Error al avisar orden de compra: ' . $e->getMessage(), ['orden_id' => $orden->id]);
            }
        });

        return back()->with('toast', ['message' => 'Recibimos tu orden de compra. Te confirmamos el pedido a la brevedad.', 'type' => 'success']);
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
