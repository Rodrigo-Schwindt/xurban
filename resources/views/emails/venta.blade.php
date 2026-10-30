@php
    $money = fn ($v) => '$' . number_format((float) $v, 2, ',', '.');
    $config = \App\Models\CarritoConfig::first();
@endphp
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Pedido {{ $venta->numero }}</title></head>
<body style="margin:0;background:#f4f5f8;font-family:Roboto,Arial,sans-serif;color:#111;">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 12px;">
<tr><td align="center">
<table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border-radius:8px;overflow:hidden;">
    <tr><td style="background:linear-gradient(90deg,#141832,#242F62);background-color:#1b2147;padding:22px 28px;color:#fff;font-size:20px;font-weight:bold;">
        {{ $paraAdmin ? 'Nueva compra en la tienda' : '¡Gracias por tu compra!' }}
    </td></tr>
    <tr><td style="padding:24px 28px;font-size:15px;line-height:1.5;">
        <p style="margin:0 0 12px;">Pedido <strong>{{ $venta->numero }}</strong> · {{ $venta->created_at->format('d/m/Y H:i') }}</p>
        @unless($paraAdmin)
            <p style="margin:0 0 16px;">Hola {{ $venta->nombre }}, recibimos tu pedido.
                @if($venta->forma_pago === 'transferencia')
                    Para confirmarlo realizá la transferencia y respondé este mail con el comprobante.
                @else
                    Te avisaremos cuando Mercado Pago acredite el pago.
                @endif
            </p>
        @endunless

        <table width="100%" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
            @foreach($venta->items as $item)
                <tr style="border-bottom:1px solid #eee;">
                    <td>{{ $item->cantidad }} × {{ $item->titulo }}@if($item->codigo) ({{ $item->codigo }})@endif</td>
                    <td align="right" style="white-space:nowrap;">{{ $money($item->subtotal) }}</td>
                </tr>
            @endforeach
            <tr><td>Envío: {{ $venta->envio_detalle }}</td><td align="right">{{ (float) $venta->envio_costo > 0 ? $money($venta->envio_costo) : 'Sin costo' }}</td></tr>
            <tr><td style="font-size:17px;font-weight:bold;">Total</td><td align="right" style="font-size:17px;font-weight:bold;">{{ $money($venta->total) }}</td></tr>
        </table>

        <p style="margin:18px 0 4px;"><strong>Forma de pago:</strong> {{ $venta->forma_pago_label }}</p>
        @if(! $paraAdmin && $venta->forma_pago === 'transferencia' && $config?->tienda_info_transferencia)
            <div style="margin:10px 0;padding:12px 14px;background:#f8f8f8;border-radius:4px;">{!! $config->tienda_info_transferencia !!}</div>
        @endif

        <p style="margin:18px 0 4px;"><strong>Datos de facturación</strong></p>
        <p style="margin:0;">{{ $venta->nombre }}@if($venta->cuit) · CUIT/CUIL {{ $venta->cuit }}@endif<br>
            {{ $venta->email }} · {{ $venta->celular }}<br>
            {{ $venta->direccion }}, {{ $venta->localidad }}, {{ $venta->provincia }} ({{ $venta->codigo_postal }})</p>
        @if($venta->entrega_direccion)
            <p style="margin:12px 0 0;"><strong>Entregar en:</strong> {{ $venta->entrega_direccion }}, {{ $venta->entrega_localidad }}, {{ $venta->entrega_provincia }} ({{ $venta->entrega_codigo_postal }})</p>
        @endif
        @if($venta->mensaje)
            <p style="margin:12px 0 0;"><strong>Mensaje:</strong> {{ $venta->mensaje }}</p>
        @endif

        <p style="margin:22px 0 0;">
            @if($paraAdmin)
                <a href="{{ route('admin.ventas.show', $venta) }}" style="color:#222969;">Ver la compra en el admin</a>
            @else
                <a href="{{ route('tienda.compra', $venta->token) }}" style="color:#222969;">Ver el estado de tu pedido</a>
            @endif
        </p>
    </td></tr>
</table>
</td></tr>
</table>
</body>
</html>
