<div>
    @php
        $usd = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.');
        $alicuota = fn ($a) => rtrim(rtrim(number_format((float) $a, 2, ',', ''), '0'), ',') . '%';
    @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[95px] pb-[70px]">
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
                       class="w-full h-[38px] border border-xu-gray rounded-[4px] pl-[38px] pr-3 text-[15px] focus:outline-none focus:border-xu-blue">
            </label>

            <div class="mt-[24px] relative overflow-x-auto">
                <table class="w-full min-w-[900px] text-[15px] text-black">
                    <thead class="bg-[#f5f5f5]">
                        <tr class="text-left">
                            <th class="py-[15px] pl-[63px] font-medium">Producto</th>
                            <th class="py-[15px] font-medium text-right pr-6">Precio</th>
                            <th class="py-[15px] font-medium text-center">Descuento</th>
                            <th class="py-[15px] font-medium text-center">Cantidad</th>
                            <th class="py-[15px] font-medium text-center">Subtotal</th>
                            <th class="py-[15px] font-medium text-center">Stock</th>
                            <th class="py-[15px] w-[60px]"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-xu-line border-b border-xu-line">
                        @forelse($lineasVisibles as $l)
                            @php $p = $l['producto']; $item = $l['item']; @endphp
                            <tr wire:key="cz-{{ $item->id }}">
                                <td class="py-[8px]">
                                    <a wire:navigate href="{{ route('producto.detalle', $p->id) }}" class="flex items-center gap-[10px] group">
                                        <span class="size-[50px] shrink-0 border border-xu-gray rounded-[4px] overflow-hidden bg-white">
                                            @if($p->cover_url)<img src="{{ $p->cover_url }}" alt="" class="size-full object-contain">@endif
                                        </span>
                                        <span>
                                            @if($p->codigo)<span class="block text-[12px] text-xu-deep">{{ $p->codigo }}</span>@endif
                                            <span class="block group-hover:text-xu-blue">{{ $p->title }}</span>
                                        </span>
                                    </a>
                                </td>
                                <td class="text-right pr-6 whitespace-nowrap">{{ $usd($l['lista']) }}</td>
                                <td class="text-center whitespace-nowrap">
                                    <span class="block text-green-700">{{ $usd($l['neto']) }}</span>
                                    @if($l['etiqueta'])<span class="block text-[10px] text-green-700/80">{{ $l['etiqueta'] }}</span>@endif
                                </td>
                                <td class="text-center">
                                    <span class="inline-flex items-center h-[32px] border border-xu-gray rounded-[4px]">
                                        <button type="button" wire:click="decrementar({{ $item->id }})" class="w-7 h-full cursor-pointer" aria-label="Restar">−</button>
                                        <input type="text" inputmode="numeric" value="{{ $item->cantidad }}" aria-label="Cantidad"
                                               wire:change="setCantidad({{ $item->id }}, $event.target.value)"
                                               class="w-10 h-full text-center border-x border-xu-gray focus:outline-none">
                                        <button type="button" wire:click="incrementar({{ $item->id }})" class="w-7 h-full cursor-pointer" aria-label="Sumar">+</button>
                                    </span>
                                </td>
                                <td class="text-center whitespace-nowrap">{{ $usd($l['subtotal']) }}</td>
                                <td class="text-center">
                                    <span class="inline-block size-[10px] rounded-full {{ $p->con_stock ? 'bg-[#2ea44f]' : 'bg-[#e01e1e]' }}" title="{{ $p->con_stock ? 'Con stock' : 'Sin stock' }}"></span>
                                </td>
                                <td class="text-right">
                                    <button type="button" wire:click="eliminar({{ $item->id }})" wire:confirm="¿Quitar este producto del carrito?"
                                            class="size-[38px] inline-flex items-center justify-center border border-xu-deep rounded-[4px] text-xu-deep hover:bg-red-50 hover:text-red-600 hover:border-red-300 cursor-pointer" aria-label="Quitar {{ $p->title }}">
                                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-8 text-center text-xu-text">Ningún producto del carrito coincide con "{{ $busqueda }}".</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-btn variant="outline" :href="route('cliente.productos')" wire:navigate class="mt-[24px] w-[227px]">+ Agregar más productos</x-btn>

            <form method="POST" action="{{ route('cliente.carrito.pedido') }}" enctype="multipart/form-data"
                  class="mt-[50px] grid grid-cols-1 lg:grid-cols-2 gap-6 items-start" x-data="{ archivo: '' }">
                @csrf
                <input type="hidden" name="tipo_entrega" value="{{ $tipo_entrega }}">

                {{-- Columna izquierda --}}
                <div class="flex flex-col gap-[24px]">
                    <div class="border border-xu-gray rounded-[4px] overflow-hidden min-h-[230px]">
                        <h2 class="bg-[#f8f8f8] px-[20px] py-[15px] text-[18px] font-semibold">Informacion importante</h2>
                        <div class="xu-rich px-[20px] py-[15px] text-[15px] leading-[1.6]">
                            {!! $config?->informacion ?: '<p>-Venta sujeta a disponibilidad en stock<br>-Los precios se encuentran expresados en dólares<br>-El plazo de entrega se coordina con la empresa</p>' !!}
                        </div>
                    </div>

                    <div class="border border-xu-gray rounded-[4px] overflow-hidden">
                        <label for="cz-mensaje" class="block bg-[#f8f8f8] px-[20px] py-[15px] text-[18px] font-semibold">Escribinos un mensaje</label>
                        <textarea id="cz-mensaje" name="mensaje" rows="4" maxlength="2000"
                                  placeholder="{{ strip_tags($config?->escribenos ?: 'Días especiales de entrega, cambios de domicilio, expresos, requerimientos especiales en la mercadería, exenciones.') }}"
                                  class="w-full px-[20px] py-[15px] text-[15px] resize-none focus:outline-none">{{ old('mensaje') }}</textarea>
                    </div>

                    <div class="border border-xu-gray rounded-[4px] overflow-hidden">
                        <h2 class="bg-[#f8f8f8] px-[20px] py-[15px] text-[18px] font-semibold">Adjuntar</h2>
                        <label class="flex items-stretch cursor-pointer">
                            <span class="flex-1 px-[20px] py-[14px] text-[15px] truncate" x-text="archivo || 'Seleccionar archivo'">Seleccionar archivo</span>
                            <span class="px-[22px] flex items-center bg-xu-gradient text-white text-[15px]">Adjuntar</span>
                            <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="archivo = $event.target.files[0]?.name || ''">
                        </label>
                    </div>
                    @error('archivo') <p class="text-[13px] text-red-600 -mt-3">{{ $message }}</p> @enderror
                </div>

                {{-- Columna derecha --}}
                <div class="flex flex-col gap-[24px]">
                    @if(count($tiposEntrega))
                        <fieldset class="border border-xu-gray rounded-[4px] overflow-hidden">
                            <legend class="sr-only">Forma de entrega</legend>
                            <p class="bg-[#f8f8f8] px-[20px] py-[15px] text-[18px] font-semibold">Forma de entrega</p>
                            <div class="px-[20px] py-[12px] flex flex-col gap-[12px]">
                                @foreach($tiposEntrega as $i => $t)
                                    <label class="flex items-center gap-3 text-[16px] cursor-pointer">
                                        <input type="radio" wire:model.live="tipo_entrega" value="{{ $i }}" class="accent-xu-deep size-4">
                                        {{ $t['nombre'] ?? 'Entrega' }}
                                        @if((float) ($t['costo'] ?? 0) > 0)<span class="text-[14px] text-xu-text">({{ $usd($t['costo']) }})</span>@endif
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    <div class="border border-xu-gray rounded-[4px] overflow-hidden">
                        <h2 class="bg-[#f8f8f8] px-[20px] py-[15px] text-[18px] font-semibold">Tu pedido</h2>
                        <dl class="px-[20px] py-[15px] text-[16px] space-y-[12px]">
                            <div class="flex justify-between"><dt>Subtotal</dt><dd>{{ $usd($subtotalLista) }}</dd></div>
                            <div class="flex justify-between text-green-700"><dt>Descuento</dt><dd>- {{ $usd($descuento) }}</dd></div>
                            @if($costoEntrega > 0)
                                <div class="flex justify-between"><dt>Entrega</dt><dd>{{ $usd($costoEntrega) }}</dd></div>
                            @endif
                            <div class="border-t border-xu-line pt-[12px]"></div>
                            @foreach($ivas as $a => $monto)
                                <div class="flex justify-between"><dt>IVA {{ $alicuota($a) }}</dt><dd>{{ $usd($monto) }}</dd></div>
                            @endforeach
                            <div class="flex justify-between items-baseline pt-1">
                                <dt class="text-[20px] font-semibold">Total <span class="text-[12px] font-medium">(IVA incluido)</span></dt>
                                <dd class="text-[22px] font-semibold">{{ $usd($total) }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="flex justify-end gap-[16px]">
                        <x-btn variant="outline" :href="route('cliente.productos')" wire:navigate class="w-[175px]">Cancelar</x-btn>
                        <x-btn type="submit" class="w-[175px]" onclick="this.disabled=true; this.form.submit();">Realizar pedido</x-btn>
                    </div>
                </div>
            </form>
        @endif
    </section>
</div>
