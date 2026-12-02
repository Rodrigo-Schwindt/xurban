<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Pedido ' . $venta->numero]]" />

    @php
        $money = fn ($v) => '$' . number_format((float) $v, 2, ',', '.');
        $pagada = in_array($venta->estado, ['pagada', 'en_preparacion', 'enviada', 'entregada'], true);
    @endphp

    <section class="max-w-[900px] mx-auto px-4 xl:px-0 pt-[50px] pb-[100px]">
        <div class="text-center">
            @if($pagada)
                <div class="mx-auto size-16 rounded-full bg-green-50 text-green-600 flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h1 class="mt-5 text-[28px] font-semibold text-black">¡Gracias por tu compra!</h1>
                <p class="mt-2 text-[16px] text-xu-text">Recibimos el pago. Te avisamos por mail cuando el pedido esté en camino.</p>
            @elseif($venta->estado === 'cancelada')
                <h1 class="text-[28px] font-semibold text-black">Pedido cancelado</h1>
            @elseif($venta->forma_pago === 'mercadopago' && in_array($mpStatus, ['rejected', 'failure', 'null'], true))
                <h1 class="text-[28px] font-semibold text-black">El pago no se completó</h1>
                <p class="mt-2 text-[16px] text-xu-text">Tu pedido sigue reservado. Podés volver a intentarlo.</p>
            @else
                <h1 class="text-[28px] font-semibold text-black">Recibimos tu pedido</h1>
                <p class="mt-2 text-[16px] text-xu-text">
                    @if($venta->forma_pago === 'transferencia')
                        Para confirmarlo, hacé la transferencia y envianos el comprobante respondiendo el mail que te enviamos.
                    @elseif($mpStatus === 'pending' || $mpStatus === 'in_process')
                        Mercado Pago está procesando el pago. Te avisamos por mail cuando se acredite.
                    @else
                        El pago todavía no figura como acreditado.
                    @endif
                </p>
            @endif
            <p class="mt-4 text-[15px] text-black">N° de pedido: <strong class="font-semibold">{{ $venta->numero }}</strong> · {{ $venta->estado_label }}</p>
        </div>

        @if($venta->estado === 'pendiente_pago' && $venta->forma_pago === 'mercadopago' && \App\Support\MercadoPago::configurado())
            <div class="mt-6 text-center">
                <x-btn wire:click="reintentarPago" class="w-[220px]" wire:loading.attr="disabled">Pagar con Mercado Pago</x-btn>
            </div>
        @endif

        @if($venta->estado === 'pendiente_pago' && $venta->forma_pago === 'transferencia' && $config?->tienda_info_transferencia)
            <div class="mt-8 p-6 bg-[#f8f8f8] rounded-[4px]">
                <h2 class="text-[18px] font-semibold text-black mb-3">Datos para la transferencia</h2>
                <div class="xu-rich text-[15px] text-black">{!! $config->tienda_info_transferencia !!}</div>
                <p class="mt-3 text-[15px] text-black">Importe a transferir: <strong class="font-semibold">{{ $money($venta->total) }}</strong></p>
            </div>
        @endif

        <div class="mt-8 border border-xu-gray rounded-[4px]">
            <div class="divide-y divide-xu-line">
                @foreach($venta->items as $item)
                    <div class="flex justify-between gap-4 px-5 py-3 text-[15px]">
                        <span>{{ $item->cantidad }} × {{ $item->titulo }} @if($item->codigo)<span class="text-xu-text text-[13px]">({{ $item->codigo }})</span>@endif</span>
                        <span class="whitespace-nowrap">{{ $money($item->subtotal) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="px-5 py-3 border-t border-xu-line text-[15px] space-y-1">
                <div class="flex justify-between"><span>Subtotal</span><span>{{ $money($venta->subtotal) }}</span></div>
                <div class="flex justify-between"><span>Envío ({{ $venta->envio_detalle }})</span><span>{{ (float) $venta->envio_costo > 0 ? $money($venta->envio_costo) : 'Sin costo' }}</span></div>
                <div class="flex justify-between text-[20px] font-semibold pt-1"><span>Total</span><span>{{ $money($venta->total) }}</span></div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <x-btn variant="outline" :href="route('productos.public')" wire:navigate class="w-[200px]">Seguir comprando</x-btn>
        </div>
    </section>
</div>
