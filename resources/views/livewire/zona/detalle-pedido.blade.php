<div class="xu-page">
    @php
        $usd = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.');
        $alicuota = fn ($a) => rtrim(rtrim(number_format((float) $a, 2, ',', ''), '0'), ',') . '%';
        $ivas = $pedido->iva_detalle ?: ((float) $pedido->iva_monto > 0 ? [(string) $pedido->iva_porcentaje => $pedido->iva_monto] : []);
        [$estado, $color] = $pedido->cancelado ? ['Cancelado', 'bg-slate-100 text-slate-600'] : ($pedido->entregado ? ['Entregado', 'bg-green-50 text-green-700'] : ['Pendiente', 'bg-red-50 text-red-600']);
    @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[60px] pb-[100px]">
        <a wire:navigate href="{{ route('cliente.pedidos') }}" class="text-[14px] text-xu-text hover:text-xu-blue">← Mis pedidos</a>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-[26px] font-semibold text-black">Pedido {{ $pedido->numero_pedido }}</h1>
                <p class="text-[14px] text-xu-text mt-1">{{ $pedido->fecha_compra?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
            <span class="px-3 py-1.5 rounded-full text-[13px] font-medium {{ $color }}">
                {{ $estado }}@if($pedido->entregado && $pedido->fecha_entregado) {{ $pedido->fecha_entregado->format('d/m/Y') }}@endif
            </span>
        </div>

        <div class="mt-8 grid grid-cols-1 min-[76.25rem]:grid-cols-[1fr_392px] gap-6 items-start">
            <div class="relative overflow-x-auto border border-xu-gray rounded-[4px]">
                <table class="w-full min-w-[600px] text-[15px]">
                    <thead class="bg-[#f5f5f5] text-left">
                        <tr>
                            <th class="px-4 py-3 font-medium">Producto</th>
                            <th class="px-4 py-3 font-medium text-center">Cantidad</th>
                            <th class="px-4 py-3 font-medium text-right">Precio</th>
                            <th class="px-4 py-3 font-medium text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-xu-line">
                        @foreach($pedido->items as $item)
                            <tr>
                                <td class="px-4 py-3">{{ $item->nombre_producto }}</td>
                                <td class="px-4 py-3 text-center">{{ $item->cantidad }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    {{ $usd($item->precio_unitario) }}
                                    @if($item->descuento_porcentaje > 0)<span class="block text-[12px] text-green-700">-{{ $alicuota($item->descuento_porcentaje) }}</span>@endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">{{ $usd($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border border-xu-gray rounded-[4px] overflow-hidden">
                <h2 class="bg-[#f8f8f8] px-[20px] py-[15px] text-[18px] font-semibold">Resumen</h2>
                <dl class="px-[20px] py-[15px] text-[15px] space-y-[10px]">
                    <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ $usd((float) $pedido->subtotal + (float) $pedido->descuento_monto) }}</dd></div>
                    @if($pedido->descuento_monto > 0)
                        <div class="flex justify-between text-green-700"><dt>Descuento</dt><dd>- {{ $usd($pedido->descuento_monto) }}</dd></div>
                    @endif
                    @if($pedido->costo_entrega > 0)
                        <div class="flex justify-between"><dt>Entrega ({{ $pedido->tipo_entrega }})</dt><dd>{{ $usd($pedido->costo_entrega) }}</dd></div>
                    @elseif($pedido->tipo_entrega)
                        <div class="flex justify-between"><dt>Entrega</dt><dd>{{ $pedido->tipo_entrega }}</dd></div>
                    @endif
                    @foreach($ivas as $a => $monto)
                        <div class="flex justify-between"><dt>IVA {{ $alicuota($a) }}</dt><dd>{{ $usd($monto) }}</dd></div>
                    @endforeach
                    <div class="flex justify-between pt-2 border-t border-xu-line text-[20px] font-semibold"><dt>Total</dt><dd>{{ $usd($pedido->total) }}</dd></div>
                    @if($pedido->fecha_entrega)
                        <div class="flex justify-between pt-2"><dt>Fecha de entrega</dt><dd>{{ \Carbon\Carbon::parse($pedido->fecha_entrega)->format('d/m/Y') }}</dd></div>
                    @endif
                </dl>
                @if($pedido->mensaje || $pedido->archivo_path)
                    <div class="px-[20px] pb-[18px] text-[14px] space-y-2">
                        @if($pedido->mensaje)<p class="bg-[#f8f8f8] rounded p-3">{{ $pedido->mensaje }}</p>@endif
                        @if($pedido->archivo_path)
                            <a href="{{ Storage::url($pedido->archivo_path) }}" target="_blank" class="text-xu-blue hover:underline">Adjunto: {{ $pedido->archivo_nombre }}</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
