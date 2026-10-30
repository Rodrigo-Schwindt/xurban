@php
    $money = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.');
    $estadoLabel = ['entregado' => 'Entregado', 'cancelado' => 'Cancelado', 'pendiente' => 'Pendiente'][$pedido->estado];
    $fechaCompra = $pedido->fecha_compra ?? $pedido->created_at;
    $cliente = $pedido->cliente;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pedido {{ $pedido->numero_pedido }}</title>
    <style>
        @page { size: A4; margin: 14mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111; background: #f1f5f9; }
        .page { max-width: 210mm; margin: 24px auto; background: #fff; padding: 14mm; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        .toolbar { max-width: 210mm; margin: 24px auto 0; display: flex; justify-content: flex-end; gap: 8px; }
        .toolbar button, .toolbar a { font: inherit; font-size: 13px; padding: 8px 16px; border-radius: 6px; cursor: pointer; text-decoration: none; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
        .toolbar button.primary { background: #222969; border-color: #222969; color: #fff; }

        header { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; padding-bottom: 14px; border-bottom: 2px solid #111; }
        header img { max-height: 60px; max-width: 200px; object-fit: contain; }
        .empresa { font-size: 11px; color: #444; line-height: 1.5; margin-top: 6px; }
        .doc { text-align: right; }
        .doc h1 { margin: 0; font-size: 20px; letter-spacing: .5px; }
        .doc .num { font-size: 15px; font-weight: bold; margin-top: 2px; }
        .doc .meta { font-size: 11px; color: #444; margin-top: 6px; line-height: 1.5; }

        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px; }
        .box { border: 1px solid #d4d4d8; border-radius: 4px; padding: 10px 12px; }
        .box h2 { margin: 0 0 6px; font-size: 11px; text-transform: uppercase; letter-spacing: .5px; color: #555; }
        .box p { margin: 2px 0; line-height: 1.45; }
        .label { color: #666; }

        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        thead th { background: #111; color: #fff; font-size: 11px; text-transform: uppercase; padding: 7px 8px; text-align: left; }
        tbody td { padding: 7px 8px; border-bottom: 1px solid #e4e4e7; vertical-align: top; }
        tbody tr { page-break-inside: avoid; }
        .r { text-align: right; white-space: nowrap; }
        .c { text-align: center; }
        .code { font-size: 10px; color: #666; }

        .totales { margin-left: auto; margin-top: 12px; width: 260px; }
        .totales div { display: flex; justify-content: space-between; padding: 3px 0; }
        .totales .total { border-top: 2px solid #111; margin-top: 4px; padding-top: 6px; font-size: 15px; font-weight: bold; }

        .mensaje { margin-top: 16px; white-space: pre-line; }
        .firma { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 50px; page-break-inside: avoid; }
        .firma div { border-top: 1px solid #111; padding-top: 4px; text-align: center; font-size: 11px; color: #444; }

        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .page { margin: 0; padding: 0; box-shadow: none; max-width: none; }
            thead th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('admin.pedidos.show', $pedido) }}">Volver</a>
        <button type="button" class="primary" onclick="window.print()">Imprimir</button>
    </div>

    <div class="page">
        <header>
            <div>
                @if($contact && $contact->icono_2)
                <img src="{{ Storage::url($contact->icono_2) }}" alt="Logo">
                @endif
                @if($contact)
                <div class="empresa">
                    @if($contact->direction_adm)<div>{{ $contact->direction_adm }}</div>@endif
                    @if($contact->phone_amd)<div>Tel: {{ $contact->phone_amd }}</div>@endif
                    @if($contact->mail_adm)<div>{{ $contact->mail_adm }}</div>@endif
                </div>
                @endif
            </div>
            <div class="doc">
                <h1>PEDIDO</h1>
                <div class="num">{{ $pedido->numero_pedido }}</div>
                <div class="meta">
                    <div>Fecha: {{ $fechaCompra->format('d/m/Y H:i') }}</div>
                    <div>Estado: {{ $estadoLabel }}</div>
                    @if($pedido->fecha_entrega)
                    <div>Entrega estimada: {{ $pedido->fecha_entrega->format('d/m/Y') }}</div>
                    @endif
                </div>
            </div>
        </header>

        <div class="grid">
            <div class="box">
                <h2>Cliente</h2>
                @if($cliente)
                <p><strong>{{ $cliente->nombre }}</strong></p>
                @if($cliente->cuit || $cliente->cuil)<p><span class="label">CUIT/CUIL:</span> {{ $cliente->cuit ?: $cliente->cuil }}</p>@endif
                @if($cliente->domicilio)
                <p>{{ collect([$cliente->domicilio, $cliente->localidad, $cliente->provincia])->filter()->implode(', ') }}</p>
                @endif
                @if($cliente->telefono)<p><span class="label">Tel:</span> {{ $cliente->telefono }}</p>@endif
                <p>{{ $cliente->email }}</p>
                @else
                <p>Sin cliente asociado.</p>
                @endif
            </div>
            <div class="box">
                <h2>Pago y entrega</h2>
                <p><span class="label">Forma de pago:</span> {{ $pedido->forma_pago ? ucfirst(str_replace('_', ' ', $pedido->forma_pago)) : '—' }}</p>
                <p><span class="label">Tipo de entrega:</span> {{ $pedido->tipo_entrega ?: '—' }}</p>
                @if($pedido->fecha_entregado)
                <p><span class="label">Entregado el:</span> {{ $pedido->fecha_entregado->format('d/m/Y') }}</p>
                @endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width:90px">Código</th>
                    <th>Producto</th>
                    <th class="c" style="width:70px">Cant.</th>
                    <th class="r" style="width:100px">Precio unit.</th>
                    <th class="c" style="width:60px">Desc.</th>
                    <th class="r" style="width:110px">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedido->items as $item)
                <tr>
                    <td class="code">{{ $item->producto?->codigo ?: '—' }}</td>
                    <td>{{ $item->nombre_producto }}</td>
                    <td class="c">{{ $item->cantidad }}</td>
                    <td class="r">{{ $money($item->precio_unitario) }}</td>
                    <td class="c">{{ (float) $item->descuento_porcentaje > 0 ? rtrim(rtrim(number_format((float) $item->descuento_porcentaje, 2, ',', ''), '0'), ',') . '%' : '—' }}</td>
                    <td class="r">{{ $money($item->subtotal) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totales">
            @if((float) $pedido->descuento_monto > 0)
            <div><span>Precio de lista</span><span>{{ $money((float) $pedido->subtotal + (float) $pedido->descuento_monto) }}</span></div>
            <div><span>Descuentos{{ (float) $pedido->descuento_porcentaje > 0 ? ' (' . (float) $pedido->descuento_porcentaje . '%)' : '' }}</span><span>-{{ $money($pedido->descuento_monto) }}</span></div>
            @endif
            <div><span>Subtotal</span><span>{{ $money($pedido->subtotal) }}</span></div>
            @if((float) $pedido->descuento_pago > 0)
            <div><span>Desc. forma de pago ({{ (float) $pedido->descuento_pago }}%)</span><span>-{{ $money((float) $pedido->subtotal * (float) $pedido->descuento_pago / 100) }}</span></div>
            @endif
            @if((float) $pedido->costo_entrega > 0)
            <div><span>Entrega</span><span>{{ $money($pedido->costo_entrega) }}</span></div>
            @endif
            @if((float) $pedido->iva_monto > 0)
@foreach(($pedido->iva_detalle ?: ((float) $pedido->iva_monto > 0 ? [(string) (float) $pedido->iva_porcentaje => $pedido->iva_monto] : [])) as $ivaAlic => $ivaMonto)
            <div><span>IVA ({{ (float) $ivaAlic }}%)</span><span>{{ $money($ivaMonto) }}</span></div>
@endforeach
            @endif
            <div class="total"><span>Total</span><span>{{ $money($pedido->total) }}</span></div>
        </div>

        @if($pedido->mensaje)
        <div class="box mensaje">
            <h2>Observaciones del cliente</h2>
            {{ $pedido->mensaje }}
        </div>
        @endif

        <div class="firma">
            <div>Preparó</div>
            <div>Recibí conforme</div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () { window.print(); });
    </script>
</body>
</html>
