<div x-data="{ show: false }"
    x-init="setTimeout(() => show = true, 50)"
    x-show="show"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 transform -translate-y-4"
    x-transition:enter-end="opacity-100 transform translate-y-0">
    <div class="bg-[#222] py-[24px]">
        <div class="max-w-[1224px] mx-auto px-4 lg:px-0">
            <nav class="flex items-center gap-2 text-[13px]">
                <a wire:navigate href="{{ route('cliente.productos') }}" class="text-white font-bold">Inicio</a>
                <span class="text-white/40">/</span>
                <a wire:navigate href="{{ route('cliente.pedidos') }}" class="text-white/70 hover:text-white">Mis pedidos</a>
                <span class="text-white/40">/</span>
                <span class="text-white/60">{{ $pedido->numero_pedido }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-[1224px] mx-auto px-4 lg:px-0 py-12">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h2 class="text-[22px] font-semibold text-gray-900">Pedido {{ $pedido->numero_pedido }}</h2>
                <p class="text-[14px] text-gray-500 mt-1">{{ $pedido->fecha_compra?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>
            @if($pedido->cancelado)
                <span class="px-3 py-1.5 rounded-full bg-red-100 text-red-700 text-[13px] font-medium">Cancelado</span>
            @elseif($pedido->entregado)
                <span class="px-3 py-1.5 rounded-full bg-green-100 text-green-700 text-[13px] font-medium">Entregado {{ $pedido->fecha_entregado?->format('d/m/Y') }}</span>
            @else
                <span class="px-3 py-1.5 rounded-full bg-yellow-100 text-yellow-700 text-[13px] font-medium">En proceso</span>
            @endif
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Items --}}
            <div class="lg:col-span-2">
                <div class="bg-white border border-gray-100 rounded-xl shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 text-[13px] text-gray-600 font-medium">
                                <th class="text-left px-5 py-3">Producto</th>
                                <th class="text-center px-4 py-3">Cant.</th>
                                <th class="text-right px-4 py-3">Precio u.</th>
                                <th class="text-right px-5 py-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($pedido->items as $item)
                            <tr>
                                <td class="px-5 py-4 text-[14px] text-gray-900">{{ $item->nombre_producto }}</td>
                                <td class="px-4 py-4 text-center text-[14px] text-gray-600">{{ $item->cantidad }}</td>
                                <td class="px-4 py-4 text-right text-[14px] text-gray-600">
                                    ${{ number_format($item->precio_unitario, 2, ',', '.') }}
                                    @if($item->descuento_porcentaje > 0)
                                        <span class="block text-[12px] text-[#AD0369]">-{{ number_format($item->descuento_porcentaje, 0) }}%</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right text-[14px] font-medium text-gray-900">${{ number_format($item->subtotal, 2, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Resumen --}}
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-100 rounded-xl shadow-sm p-6">
                    <h3 class="text-[16px] font-semibold text-gray-900 mb-4">Resumen del pedido</h3>
                    @php
                        $subtotalSinDesc = (float) $pedido->subtotal + (float) $pedido->descuento_monto;
                        $montoDescPago = (float) $pedido->subtotal * ((float) $pedido->descuento_pago / 100);
                    @endphp
                    <div class="space-y-2 text-[14px]">
                        @if($pedido->descuento_monto > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal sin descuento</span>
                            <span>${{ number_format($subtotalSinDesc, 2, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[#AD0369]">
                            <span>Desc. cliente/categoria ({{ rtrim(rtrim(number_format($pedido->descuento_porcentaje, 2, '.', ''), '0'), '.') }}%)</span>
                            <span>- ${{ number_format($pedido->descuento_monto, 2, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal con descuento</span>
                            <span>${{ number_format($pedido->subtotal, 2, ',', '.') }}</span>
                        </div>
                        @else
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal</span>
                            <span>${{ number_format($pedido->subtotal, 2, ',', '.') }}</span>
                        </div>
                        @endif
                        @if($pedido->descuento_pago > 0)
                        <div class="flex justify-between text-[#AD0369]">
                            <span>Desc. pago ({{ rtrim(rtrim(number_format($pedido->descuento_pago, 2, '.', ''), '0'), '.') }}%)</span>
                            <span>- ${{ number_format($montoDescPago, 2, ',', '.') }}</span>
                        </div>
                        @endif
                        @if($pedido->costo_entrega > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Costo de entrega</span>
                            <span>${{ number_format($pedido->costo_entrega, 2, ',', '.') }}</span>
                        </div>
                        @endif
                        @if($pedido->iva_monto > 0)
                        <div class="flex justify-between">
                            <span class="text-gray-500">IVA {{ rtrim(rtrim(number_format($pedido->iva_porcentaje, 2, '.', ''), '0'), '.') }}%</span>
                            <span>${{ number_format($pedido->iva_monto, 2, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between border-t border-gray-100 pt-2 text-[16px]">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="font-bold text-[#AD0369]">${{ number_format($pedido->total, 2, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100 space-y-2 text-[13px] text-gray-600">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Forma de pago</span>
                            <span>{{ ['contado'=>'Contado','transferencia'=>'Transferencia','cuenta_corriente'=>'Cta. corriente'][$pedido->forma_pago] ?? $pedido->forma_pago }}</span>
                        </div>
                        @if($pedido->fecha_entrega)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Entrega estimada</span>
                            <span>{{ \Carbon\Carbon::parse($pedido->fecha_entrega)->format('d/m/Y') }}</span>
                        </div>
                        @endif
                        @if($pedido->mensaje)
                        <div>
                            <span class="text-gray-500 block mb-1">Nota</span>
                            <p class="text-gray-700 bg-gray-50 rounded p-2">{{ $pedido->mensaje }}</p>
                        </div>
                        @endif
                        @if($pedido->archivo_path)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-500">Archivo adjunto</span>
                            <a href="{{ Storage::url($pedido->archivo_path) }}" target="_blank"
                               class="text-[#AD0369] hover:underline">{{ $pedido->archivo_nombre }}</a>
                        </div>
                        @endif
                    </div>

                    <a wire:navigate href="{{ route('cliente.pedidos') }}"
                       class="mt-6 w-full h-[40px] rounded-[20px] border border-gray-200 text-gray-700 hover:bg-gray-50 transition-colors flex items-center justify-center text-[14px] cursor-pointer">
                        ← Volver a mis pedidos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
