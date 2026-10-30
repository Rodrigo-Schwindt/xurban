@php
    $money = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.');
    $pct = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ''), '0'), ',') . '%';
    $cliente = $pedido->cliente;
    $montoDescPago = (float) $pedido->subtotal * (float) $pedido->descuento_pago / 100;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $paraAdmin ? 'Nuevo pedido' : 'Recibimos tu pedido' }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 760px; margin: 0 auto; padding: 20px; }
        .header { background: #E4002B; color: white; padding: 24px 20px; text-align: center; }
        .header h1 { margin: 0; }
        .header p { margin: 6px 0 0; }
        .content { background: #f9f9f9; padding: 24px 20px; }
        .section { background: white; padding: 18px; margin-bottom: 18px; border-radius: 4px; }
        .section-title { color: #E4002B; font-size: 16px; font-weight: bold; margin-bottom: 10px; border-bottom: 2px solid #E4002B; padding-bottom: 5px; }
        .intro { background: #fff3cd; border-left: 4px solid #ffc107; padding: 16px; margin-bottom: 18px; }
        .intro.ok { background: #d4edda; border-left-color: #28a745; color: #155724; }
        .field { margin: 6px 0; }
        .field strong { color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 9px 8px; border-bottom: 1px solid #eee; text-align: left; font-size: 14px; vertical-align: top; }
        th { color: #555; background: #fafafa; }
        .right { text-align: right; white-space: nowrap; }
        .center { text-align: center; }
        .code { color: #777; font-size: 12px; }
        .totales td { border-bottom: none; padding: 4px 8px; }
        .grand-total td { border-top: 2px solid #333; font-size: 17px; font-weight: bold; padding-top: 8px; }
        .mensaje-box { background: #f0f0f0; padding: 12px 15px; border-left: 4px solid #E4002B; white-space: pre-line; }
        .footer { color: #777; font-size: 13px; text-align: center; padding-top: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $paraAdmin ? 'Nuevo pedido recibido' : '¡Gracias por tu pedido!' }}</h1>
            <p>Pedido #{{ $pedido->numero_pedido }}</p>
        </div>

        <div class="content">
            @if($paraAdmin)
            <div class="intro">
                <strong>{{ $cliente?->nombre ?? 'Un cliente' }}</strong> realizó un pedido desde la zona privada.
                Podés verlo e imprimirlo en <a href="{{ route('admin.pedidos.show', $pedido) }}">el panel de administración</a>.
            </div>
            @else
            <div class="intro ok">
                Hola <strong>{{ $cliente?->nombre }}</strong>, recibimos tu pedido <strong>#{{ $pedido->numero_pedido }}</strong>.
                Te vamos a contactar para coordinar la entrega. Este es el detalle:
            </div>
            @endif

            @if($paraAdmin && $cliente)
            <div class="section">
                <div class="section-title">Datos del cliente</div>
                <div class="field"><strong>Nombre:</strong> {{ $cliente->nombre }}</div>
                <div class="field"><strong>Email:</strong> <a href="mailto:{{ $cliente->email }}">{{ $cliente->email }}</a></div>
                @if($cliente->telefono)<div class="field"><strong>Teléfono:</strong> {{ $cliente->telefono }}</div>@endif
                @if($cliente->cuit || $cliente->cuil)<div class="field"><strong>CUIT/CUIL:</strong> {{ $cliente->cuit ?: $cliente->cuil }}</div>@endif
                @if($cliente->domicilio)
                <div class="field"><strong>Domicilio:</strong> {{ collect([$cliente->domicilio, $cliente->localidad, $cliente->provincia])->filter()->implode(', ') }}</div>
                @endif
            </div>
            @endif

            <div class="section">
                <div class="section-title">Pedido</div>
                <div class="field"><strong>Número:</strong> #{{ $pedido->numero_pedido }}</div>
                <div class="field"><strong>Fecha:</strong> {{ ($pedido->fecha_compra ?? $pedido->created_at)->format('d/m/Y H:i') }}</div>
                <div class="field"><strong>Forma de pago:</strong> {{ $pedido->forma_pago ? ucfirst(str_replace('_', ' ', $pedido->forma_pago)) : '—' }}</div>
                <div class="field"><strong>Entrega:</strong> {{ $pedido->tipo_entrega ?: '—' }}</div>
            </div>

            <div class="section">
                <div class="section-title">Productos</div>
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="center">Cant.</th>
                            <th class="right">Precio unit.</th>
                            <th class="center">Desc.</th>
                            <th class="right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedido->items as $item)
                        <tr>
                            <td>
                                {{ $item->nombre_producto }}
                                @if($item->producto?->codigo)<br><span class="code">Cód. {{ $item->producto->codigo }}</span>@endif
                            </td>
                            <td class="center">{{ $item->cantidad }}</td>
                            <td class="right">{{ $money($item->precio_unitario) }}</td>
                            <td class="center">{{ (float) $item->descuento_porcentaje > 0 ? $pct($item->descuento_porcentaje) : '—' }}</td>
                            <td class="right">{{ $money($item->subtotal) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <table class="totales" style="margin-top:14px">
                    @if((float) $pedido->descuento_monto > 0)
                    <tr><td class="right" style="width:75%">Precio de lista</td><td class="right">{{ $money((float) $pedido->subtotal + (float) $pedido->descuento_monto) }}</td></tr>
                    <tr><td class="right">Descuentos{{ (float) $pedido->descuento_porcentaje > 0 ? ' (' . $pct($pedido->descuento_porcentaje) . ')' : '' }}</td><td class="right" style="color:#007600">-{{ $money($pedido->descuento_monto) }}</td></tr>
                    @endif
                    <tr><td class="right" style="width:75%">Subtotal</td><td class="right">{{ $money($pedido->subtotal) }}</td></tr>
                    @if($montoDescPago > 0)
                    <tr><td class="right">Descuento por forma de pago ({{ $pct($pedido->descuento_pago) }})</td><td class="right" style="color:#007600">-{{ $money($montoDescPago) }}</td></tr>
                    @endif
                    @if((float) $pedido->costo_entrega > 0)
                    <tr><td class="right">Entrega</td><td class="right">{{ $money($pedido->costo_entrega) }}</td></tr>
                    @endif
                    @if((float) $pedido->iva_monto > 0)
@foreach(($pedido->iva_detalle ?: ((float) $pedido->iva_monto > 0 ? [(string) (float) $pedido->iva_porcentaje => $pedido->iva_monto] : [])) as $ivaAlic => $ivaMonto)
                    <tr><td class="right">IVA ({{ $pct($ivaAlic) }})</td><td class="right">{{ $money($ivaMonto) }}</td></tr>
@endforeach
                    @endif
                    <tr class="grand-total"><td class="right">TOTAL</td><td class="right">{{ $money($pedido->total) }}</td></tr>
                </table>
            </div>

            @if($pedido->mensaje)
            <div class="section">
                <div class="section-title">{{ $paraAdmin ? 'Mensaje del cliente' : 'Tu mensaje' }}</div>
                <div class="mensaje-box">{{ $pedido->mensaje }}</div>
            </div>
            @endif

            @if($paraAdmin && $pedido->archivo_nombre)
            <div class="section">
                <div class="section-title">Archivo adjunto</div>
                <div class="field">{{ $pedido->archivo_nombre }} (va adjunto a este mail)</div>
            </div>
            @endif

            @unless($paraAdmin)
            <div class="footer">
                Podés ver el estado de tus pedidos en la zona cliente. Este es un correo automático, por favor no respondas a este mensaje.
            </div>
            @endunless
        </div>
    </div>
</body>
</html>
