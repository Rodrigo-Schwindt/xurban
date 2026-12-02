<div class="xu-page">
    @php
        $usd = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.');
        $alicuota = fn ($a) => rtrim(rtrim(number_format((float) $a, 2, ',', ''), '0'), ',') . '%';
        $caja = 'border border-xu-gray rounded-[4px] overflow-hidden';
        $cabecera = 'h-[56px] flex items-center bg-[#f8f8f8] px-[24px] text-[20px] leading-[normal] font-semibold';
    @endphp

    {{-- Medidas del frame "Carrito (zona privada)" --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[100px] pb-[44px]">
        <h1 class="sr-only">Carrito</h1>

        @if($lineas->isEmpty())
            <div class="py-20 text-center">
                <p class="text-[18px] text-black">Tu carrito está vacío.</p>
                <x-btn :href="route('cliente.productos')" wire:navigate class="mt-6">Ver productos</x-btn>
            </div>
        @else
            <label class="relative block">
                <span class="sr-only">Buscar en el carrito</span>
                <svg class="absolute left-[10px] top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-black pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <input type="search" wire:model.live.debounce.300ms="busqueda" placeholder="Buscar"
                       class="w-full h-[45px] border border-xu-gray rounded-[4px] pl-[40px] pr-3 text-[16px] focus:outline-none focus:border-xu-blue">
            </label>

            <div class="mt-[20px] relative overflow-x-auto">
                <table class="w-full min-w-[960px] min-[76.25rem]:table-fixed text-[15px] leading-[normal] text-black">
                    <colgroup>
                        <col class="min-[76.25rem]:w-[404px]"><col class="min-[76.25rem]:w-[100px]"><col class="min-[76.25rem]:w-[176px]"><col class="min-[76.25rem]:w-[233px]"><col class="min-[76.25rem]:w-[175px]"><col class="min-[76.25rem]:w-[92px]"><col class="min-[76.25rem]:w-[44px]">
                    </colgroup>
                    <thead class="bg-[#f5f5f5]">
                        <tr class="h-[52px] text-[16px]">
                            <th class="pl-[63px] font-medium text-left">Producto</th>
                            <th class="font-medium text-right">Precio</th>
                            <th class="font-medium text-right">Descuento</th>
                            <th class="pl-[80px] font-medium text-left">Cantidad</th>
                            <th class="font-medium text-left">Subtotal</th>
                            <th class="font-medium text-left">Stock</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-xu-line border-b border-xu-line">
                        @forelse($lineasVisibles as $l)
                            @php $p = $l['producto']; $item = $l['item']; @endphp
                            <tr wire:key="cz-{{ $item->id }}">
                                <td class="py-[11px]">
                                    <a wire:navigate href="{{ route('producto.detalle', $p->id) }}" class="flex items-center gap-[13px] group">
                                        <span class="w-[50px] h-[57px] shrink-0 border border-xu-gray rounded-[4px] overflow-hidden bg-white">
                                            @if($p->cover_url)<img src="{{ $p->cover_url }}" alt="" class="size-full object-contain">@endif
                                        </span>
                                        <span class="min-w-0">
                                            @if($p->codigo)<span class="block text-[12px] leading-[18px] text-xu-deep">{{ $p->codigo }}</span>@endif
                                            <span class="block text-[14px] group-hover:text-xu-blue">{{ $p->title }}</span>
                                        </span>
                                    </a>
                                </td>
                                <td class="text-right whitespace-nowrap">{{ $usd($l['lista']) }}</td>
                                <td class="text-right whitespace-nowrap">
                                    <span class="block text-green-700">{{ $usd($l['neto']) }}</span>
                                    @if($l['etiqueta'])<span class="block text-[10px] text-green-700/80">{{ $l['etiqueta'] }}</span>@endif
                                </td>
                                <td class="pl-[94px]">
                                    <span class="inline-flex items-center w-[56px] h-[40px] border border-xu-gray rounded-[4px] bg-white">
                                        <input type="text" inputmode="numeric" value="{{ $item->cantidad }}" aria-label="Cantidad"
                                               wire:change="setCantidad({{ $item->id }}, $event.target.value)"
                                               class="w-[36px] h-full pl-[10px] text-[16px] text-center bg-transparent focus:outline-none">
                                        <span class="flex flex-col -ml-[1px]">
                                            <button type="button" wire:click="incrementar({{ $item->id }})" class="h-[8px] w-[12px] flex items-end justify-center cursor-pointer" aria-label="Sumar">
                                                <svg class="w-[8px] h-[5px]" viewBox="0 0 8 5" fill="none"><path d="M1 4l3-3 3 3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </button>
                                            <button type="button" wire:click="decrementar({{ $item->id }})" class="mt-[2px] h-[8px] w-[12px] flex items-start justify-center cursor-pointer" aria-label="Restar">
                                                <svg class="w-[8px] h-[5px]" viewBox="0 0 8 5" fill="none"><path d="M1 1l3 3 3-3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </button>
                                        </span>
                                    </span>
                                </td>
                                <td class="pl-[22px] whitespace-nowrap">{{ $usd($l['subtotal']) }}</td>
                                <td class="pl-[11px]">
                                    <span class="block size-[14px] rounded-full {{ $p->con_stock ? 'bg-[#2ea44f]' : 'bg-[#e01e1e]' }}" title="{{ $p->con_stock ? 'Con stock' : 'Sin stock' }}"></span>
                                    <span class="sr-only">{{ $p->con_stock ? 'Con stock' : 'Sin stock' }}</span>
                                </td>
                                <td class="text-right">
                                    <button type="button" wire:click="eliminar({{ $item->id }})" wire:confirm="¿Quitar este producto del carrito?"
                                            class="w-[44px] h-[40px] inline-flex items-center justify-center border border-xu-deep rounded-[4px] text-xu-deep hover:bg-red-50 hover:text-red-600 hover:border-red-300 cursor-pointer" aria-label="Quitar {{ $p->title }}">
                                        <svg class="w-[15px] h-[16px]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-8 text-center text-xu-text">Ningún producto del carrito coincide con "{{ $busqueda }}".</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-btn variant="outline" :href="route('cliente.productos')" wire:navigate class="mt-[21px] w-[258px]">+ Agregar más productos</x-btn>

            <form method="POST" action="{{ route('cliente.carrito.pedido') }}" enctype="multipart/form-data"
                  class="mt-[47px] grid grid-cols-1 min-[76.25rem]:grid-cols-2 gap-[24px] items-start" x-data="{ archivo: '' }">
                @csrf
                <input type="hidden" name="tipo_entrega" value="{{ $tipo_entrega }}">

                {{-- Columna izquierda --}}
                <div class="flex flex-col gap-[24px]">
                    <div class="{{ $caja }} min-[76.25rem]:h-[237px]">
                        <h2 class="{{ $cabecera }}">Informacion importante</h2>
                        <div class="xu-rich px-[24px] pt-[12px] pb-[16px] text-[16px] leading-[24px]">
                            {!! $config?->informacion ?: '<p>-Venta sujeta a disponibilidad en stock<br>-Los precios se encuentran expresados en dólares<br>-El plazo de entrega se coordina con la empresa</p>' !!}
                        </div>
                    </div>

                    <div class="{{ $caja }} min-[76.25rem]:h-[179px] flex flex-col">
                        <label for="cz-mensaje" class="{{ $cabecera }}">Escribinos un mensaje</label>
                        <textarea id="cz-mensaje" name="mensaje" rows="4" maxlength="2000"
                                  placeholder="{{ strip_tags($config?->escribenos ?: 'Días especiales de entrega, cambios de domicilio, expresos, requerimientos especiales en la mercadería, exenciones.') }}"
                                  class="flex-1 w-full px-[14px] pt-[16px] text-[16px] leading-[25px] resize-none focus:outline-none placeholder-black">{{ old('mensaje') }}</textarea>
                    </div>

                    <div class="{{ $caja }}">
                        <h2 class="{{ $cabecera }}">Adjuntar</h2>
                        <label class="flex items-stretch h-[51px] cursor-pointer">
                            <span class="flex-1 flex items-center px-[14px] text-[16px] truncate" x-text="archivo || 'Seleccionar archivo'">Seleccionar archivo</span>
                            <span class="w-[116px] flex items-center justify-center bg-xu-gradient text-white text-[16px]">Adjuntar</span>
                            <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="archivo = $event.target.files[0]?.name || ''">
                        </label>
                    </div>
                    @error('archivo') <p class="text-[13px] text-red-600 -mt-3">{{ $message }}</p> @enderror
                </div>

                {{-- Columna derecha --}}
                <div class="flex flex-col gap-[24px]">
                    @if(count($tiposEntrega))
                        <fieldset class="{{ $caja }} min-[76.25rem]:h-[184px]">
                            <legend class="sr-only">Forma de entrega</legend>
                            <p class="{{ $cabecera }}">Forma de entrega</p>
                            <div class="px-[23px] pt-[21px] pb-[12px] flex flex-col gap-[15px]">
                                @foreach($tiposEntrega as $i => $t)
                                    <label class="flex items-center gap-[21px] text-[18px] leading-[21px] cursor-pointer">
                                        <input type="radio" wire:model.live="tipo_entrega" value="{{ $i }}" class="accent-xu-deep size-[20px] m-0">
                                        {{ $t['nombre'] ?? 'Entrega' }}
                                        @if((float) ($t['costo'] ?? 0) > 0)<span class="text-[14px] text-xu-text">({{ $usd($t['costo']) }})</span>@endif
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    <div class="{{ $caja }} min-[76.25rem]:min-h-[300px]">
                        <h2 class="{{ $cabecera }}">Tu pedido</h2>
                        <dl class="px-[24px] pt-[17px] pb-[13px] text-[18px] leading-[21px]">
                            <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ $usd($subtotalLista) }}</dd></div>
                            <div class="mt-[17px] flex justify-between text-green-700"><dt>Descuento</dt><dd>- {{ $usd($descuento) }}</dd></div>
                            @if($costoEntrega > 0)
                                <div class="mt-[17px] flex justify-between"><dt>Entrega</dt><dd>{{ $usd($costoEntrega) }}</dd></div>
                            @endif
                            <div class="mt-[23px] mb-[28px] border-t border-xu-line"></div>
                            @foreach($ivas as $a => $monto)
                                <div class="mb-[17px] flex justify-between"><dt>IVA {{ $alicuota($a) }}</dt><dd>{{ $usd($monto) }}</dd></div>
                            @endforeach
                            <div class="xu-zone-total flex justify-between items-baseline">
                                <dt class="text-[20px] font-semibold">Total <span class="text-[12px] font-medium">(IVA incluido)</span></dt>
                                <dd class="text-[24px] leading-[28px] font-semibold">{{ $usd($total) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="xu-zone-actions mt-[1px] flex justify-end gap-[24px]">
                        <x-btn variant="outline" :href="route('cliente.productos')" wire:navigate class="w-[184px]">Cancelar</x-btn>
                        <x-btn type="submit" class="w-[184px]" onclick="this.disabled=true; this.form.submit();">Realizar pedido</x-btn>
                    </div>
                </div>
            </form>
        @endif
    </section>
</div>
