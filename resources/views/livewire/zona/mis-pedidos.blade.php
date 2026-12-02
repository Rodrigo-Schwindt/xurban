<div class="xu-page">
    @php $usd = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.'); @endphp

    {{-- Frame "Mis pedidos": encabezado 52px, filas de 100px con ícono de 80px --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[74px] pb-[100px]">
        <h1 class="sr-only">Mis pedidos</h1>

        @if($pedidos->isEmpty())
            <div class="py-20 text-center">
                <p class="text-[18px] text-black">Todavía no hiciste pedidos.</p>
                <x-btn :href="route('cliente.productos')" wire:navigate class="mt-6">Ver productos</x-btn>
            </div>
        @else
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[960px] min-[76.25rem]:table-fixed text-[16px] leading-[23px] text-black">
                    <colgroup><col class="min-[76.25rem]:w-[139px]"><col class="min-[76.25rem]:w-[190px]"><col class="min-[76.25rem]:w-[160px]"><col class="min-[76.25rem]:w-[164px]"><col class="min-[76.25rem]:w-[239px]"><col class="min-[76.25rem]:w-[332px]"></colgroup>
                    <thead class="bg-[#f5f5f5]">
                        <tr class="h-[52px]">
                            <th></th>
                            <th class="font-medium text-left">Nº de pedido</th>
                            <th class="font-medium text-left">Fecha de compra</th>
                            <th class="font-medium text-right">Importe</th>
                            <th class="pl-[76px] font-medium text-left">Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-xu-line border-b border-xu-line">
                        @foreach($pedidos as $pedido)
                            @php
                                [$estado, $color] = $pedido->cancelado ? ['Cancelado', 'text-slate-500'] : ($pedido->entregado ? ['Entregado', 'text-green-700'] : ['Pendiente', 'text-red-600']);
                            @endphp
                            <tr wire:key="mp-{{ $pedido->id }}" class="h-[100px]">
                                <td class="pl-[1px]">@include('livewire.zona.partials.icono-archivo')</td>
                                <td>{{ $pedido->numero_pedido }}</td>
                                <td>{{ $pedido->fecha_compra?->format('d/m/Y') ?? $pedido->created_at->format('d/m/Y') }}</td>
                                <td class="text-[15px] text-right whitespace-nowrap">{{ $usd($pedido->total) }}</td>
                                <td class="pl-[76px] text-[15px] {{ $color }}">{{ $estado }}</td>
                                <td>
                                    <div class="flex justify-end gap-[21px]">
                                        <x-btn :href="route('cliente.pedido.detalle', $pedido->id)" wire:navigate class="w-[155px]">Ver detalle</x-btn>
                                        <x-btn variant="outline" wire:click="recomprar({{ $pedido->id }})" class="w-[155px]">Recomprar</x-btn>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($pedidos->hasPages())
                <div class="mt-10">{{ $pedidos->links('vendor.pagination.xurban') }}</div>
            @endif
        @endif
    </section>
</div>
