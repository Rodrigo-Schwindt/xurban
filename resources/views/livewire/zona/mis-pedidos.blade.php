<div>
    @php $usd = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.'); @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[95px] pb-[100px]">
        <h1 class="sr-only">Mis pedidos</h1>

        @if($pedidos->isEmpty())
            <div class="py-20 text-center">
                <p class="text-[18px] text-black">Todavía no hiciste pedidos.</p>
                <x-btn :href="route('cliente.productos')" wire:navigate class="mt-6">Ver productos</x-btn>
            </div>
        @else
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[820px] text-[15px] text-black">
                    <thead class="bg-[#f5f5f5]">
                        <tr class="text-left">
                            <th class="py-[15px] w-[90px]"></th>
                            <th class="py-[15px] font-medium">N° de pedido</th>
                            <th class="py-[15px] font-medium">Fecha de compra</th>
                            <th class="py-[15px] font-medium text-right pr-10">Importe</th>
                            <th class="py-[15px] font-medium">Estado</th>
                            <th class="py-[15px]"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-xu-line border-b border-xu-line">
                        @foreach($pedidos as $pedido)
                            @php
                                [$estado, $color] = $pedido->cancelado ? ['Cancelado', 'text-slate-500'] : ($pedido->entregado ? ['Entregado', 'text-green-700'] : ['Pendiente', 'text-red-600']);
                            @endphp
                            <tr wire:key="mp-{{ $pedido->id }}">
                                <td class="py-[6px]">
                                    <span class="size-[70px] flex items-center justify-center bg-[#f8f8f8] rounded-[4px] text-xu-deep">
                                        <svg class="w-[28px] h-[28px]" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 7h6m-6 4h4"/></svg>
                                    </span>
                                </td>
                                <td>{{ $pedido->numero_pedido }}</td>
                                <td>{{ $pedido->fecha_compra?->format('d/m/Y') ?? $pedido->created_at->format('d/m/Y') }}</td>
                                <td class="text-right pr-10 whitespace-nowrap">{{ $usd($pedido->total) }}</td>
                                <td class="{{ $color }}">{{ $estado }}</td>
                                <td>
                                    <div class="flex justify-end gap-[16px]">
                                        <x-btn :href="route('cliente.pedido.detalle', $pedido->id)" wire:navigate class="w-[148px]">Ver detalle</x-btn>
                                        <x-btn variant="outline" wire:click="recomprar({{ $pedido->id }})" class="w-[148px]">Recomprar</x-btn>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-10">{{ $pedidos->links('vendor.pagination.xurban') }}</div>
        @endif
    </section>
</div>
