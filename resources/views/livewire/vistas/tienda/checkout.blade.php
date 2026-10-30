<div>
    <x-breadcrumb :items="[['label' => 'Carrito']]" />

    @php
        $pasos = [
            1 => ['Carrito de la compra', 'Administre sus artículos'],
            2 => ['Forma de envío', 'Seleccione forma de envío'],
            3 => ['Forma de pago', 'Seleccione forma de pago'],
            4 => ['Finalizar compra', 'Revise la orden'],
        ];
        $money = fn ($v) => '$' . number_format((float) $v, 2, ',', '.');
        $input = 'mt-[5px] w-full h-[46px] border border-xu-gray rounded-[4px] px-3 text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15';
    @endphp

    {{-- Pasos --}}
    <div class="mt-[29px] bg-[#f8f8f8]">
        <ol class="max-w-[1224px] mx-auto px-4 xl:px-0 py-[25px] grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($pasos as $n => [$titulo, $bajada])
                <li>
                    <button type="button" wire:click="irA({{ $n }})" @disabled($n >= $paso)
                            class="flex items-center gap-[10px] text-left {{ $n < $paso ? 'cursor-pointer hover:opacity-80' : 'cursor-default' }}">
                        <span class="text-[28px] {{ $n === $paso ? 'text-black' : 'text-xu-text/70' }}">{{ str_pad($n, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="leading-tight">
                            <span class="block text-[14px] {{ $n === $paso ? 'text-black font-medium' : 'text-xu-text/80' }}">{{ $titulo }}</span>
                            <span class="block text-[10px] {{ $n === $paso ? 'text-black' : 'text-xu-text/70' }}">{{ $bajada }}</span>
                        </span>
                    </button>
                </li>
            @endforeach
        </ol>
    </div>

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[40px] pb-[100px]">
        @if($detalle->isEmpty())
            <div class="py-16 text-center">
                <p class="text-[18px] text-black">Tu carrito está vacío.</p>
                <x-btn :href="route('productos.public')" wire:navigate class="mt-6">Ver productos</x-btn>
            </div>
        @else
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_392px] gap-6 lg:gap-[24px] items-start">

            {{-- ───── Columna principal ───── --}}
            <div>
                @if($paso === 1)
                    <div class="hidden md:grid grid-cols-[1fr_120px_120px_120px_40px] gap-4 px-[20px] pb-3 text-[15px] text-black">
                        <span class="pl-[106px]">Descripción</span><span class="text-center">Precio</span><span class="text-center">Cantidad</span><span class="text-center">Subtotal</span><span></span>
                    </div>
                    <div class="border border-xu-gray rounded-[4px] divide-y divide-xu-line">
                        @foreach($detalle as $item)
                            @php $p = $item['product']; @endphp
                            <div wire:key="ck-{{ $p->id }}" class="grid grid-cols-[90px_1fr] md:grid-cols-[90px_1fr_120px_120px_120px_40px] gap-x-4 gap-y-3 items-center p-[10px]">
                                <a wire:navigate href="{{ route('producto.detalle', $p->id) }}" class="size-[90px] border border-xu-gray rounded-[4px] bg-white overflow-hidden">
                                    @if($p->cover_url)<img src="{{ $p->cover_url }}" alt="" class="size-full object-contain">@endif
                                </a>
                                <div>
                                    <p class="text-[16px] leading-[1.35] text-black">{{ $p->title }}</p>
                                    @if($p->codigo)<p class="text-[12px] text-xu-deep font-semibold mt-1">{{ $p->codigo }}</p>@endif
                                </div>
                                <p class="text-[15px] md:text-center col-start-2 md:col-start-auto"><span class="md:hidden text-xu-text">Precio: </span>{{ $money($item['precio']) }}</p>
                                <div class="flex md:justify-center col-start-2 md:col-start-auto">
                                    <div class="flex items-center h-[34px] border border-xu-gray rounded-[4px]">
                                        <button type="button" wire:click="decrementar({{ $p->id }})" class="w-9 h-full cursor-pointer" aria-label="Restar">−</button>
                                        <span class="w-9 h-full flex items-center justify-center border-x border-xu-gray text-[15px]">{{ $item['cantidad'] }}</span>
                                        <button type="button" wire:click="incrementar({{ $p->id }})" class="w-9 h-full cursor-pointer" aria-label="Sumar">+</button>
                                    </div>
                                </div>
                                <p class="text-[15px] md:text-center col-start-2 md:col-start-auto font-medium md:font-normal">{{ $money($item['subtotal']) }}</p>
                                <button type="button" wire:click="quitar({{ $p->id }})" class="justify-self-start md:justify-self-center col-start-2 md:col-start-auto text-black hover:text-red-600 cursor-pointer" aria-label="Quitar {{ $p->title }}">
                                    <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <x-btn variant="outline" :href="route('productos.public')" wire:navigate class="mt-[24px] w-[180px]">Agregar productos</x-btn>

                @elseif($paso === 2)
                    <h2 class="text-[22px] text-black mb-[12px]">Forma de envío</h2>
                    <div class="border border-xu-gray rounded-[4px] divide-y divide-xu-line">
                        <label class="flex flex-col gap-3 px-[20px] py-[18px] cursor-pointer">
                            <span class="flex items-center gap-3 text-[18px] text-black">
                                <input type="radio" wire:model.live="envio" value="envio" class="accent-xu-deep size-4"> Envío a domicilio (Mercado Flex)
                            </span>
                            @if($envio === 'envio')
                                <span class="block pl-7">
                                    <span class="flex max-w-[400px] h-[46px] border border-xu-gray rounded-[4px] overflow-hidden">
                                        <input type="text" wire:model="cpEnvio" wire:keydown.enter.prevent="calcularEnvio" placeholder="Código postal" aria-label="Código postal"
                                               class="flex-1 min-w-0 px-3 text-[16px] focus:outline-none">
                                        <button type="button" wire:click="calcularEnvio" class="px-6 bg-xu-gradient text-white text-[15px] cursor-pointer">Calcular</button>
                                    </span>
                                    @if($errorCp)
                                        <span class="block mt-2 text-[14px] text-red-600">{{ $errorCp }}</span>
                                    @elseif($zona)
                                        <span class="block mt-2 text-[15px] text-black">
                                            {{ $zona->nombre }}: <strong class="font-medium">{{ $costoEnvio > 0 ? $money($costoEnvio) : 'Gratis' }}</strong>
                                            @if($zona->demora)<span class="text-xu-text"> · {{ $zona->demora }}</span>@endif
                                        </span>
                                    @endif
                                    @if($gratisDesde > 0)
                                        <span class="block mt-2 text-[14px] text-black">Envío gratis a partir de {{ $money($gratisDesde) }}</span>
                                    @endif
                                </span>
                            @endif
                        </label>
                        @if($config?->tienda_retiro)
                            <label class="flex items-center gap-3 px-[20px] py-[18px] cursor-pointer text-[18px] text-black">
                                <input type="radio" wire:model.live="envio" value="retiro" class="accent-xu-deep size-4"> Retiro por fábrica
                                <span class="text-[14px] text-xu-text">(sin costo)</span>
                            </label>
                        @endif
                    </div>

                @elseif($paso === 3)
                    <h2 class="text-[22px] text-black mb-[12px]">Seleccione la forma de pago</h2>
                    <div class="border border-xu-gray rounded-[4px] px-[20px] py-[16px] flex flex-col gap-[14px]">
                        @if($mpActivo)
                            <label class="flex items-center gap-3 text-[18px] text-black cursor-pointer">
                                <input type="radio" wire:model.live="pago" value="mercadopago" class="accent-xu-deep size-4"> Mercado pago
                                <span class="text-[14px] text-xu-text">(tarjeta, débito o dinero en cuenta)</span>
                            </label>
                        @endif
                        <label class="flex items-center gap-3 text-[18px] text-black cursor-pointer">
                            <input type="radio" wire:model.live="pago" value="transferencia" class="accent-xu-deep size-4"> Transferencia bancaria
                        </label>
                    </div>
                    @if($pago === 'transferencia' && $config?->tienda_info_transferencia)
                        <div class="xu-rich mt-4 p-4 bg-[#f8f8f8] rounded-[4px] text-[15px]">{!! $config->tienda_info_transferencia !!}</div>
                    @endif

                @else
                    <h2 class="text-[22px] font-semibold text-black mb-[20px]">Detalle facturación</h2>
                    <form wire:submit="realizarPedido" id="form-facturacion" novalidate class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-[22px]">
                        @foreach([
                            ['nombre', 'Nombre y apellido / Razón social', 'text', 'name'],
                            ['cuit', 'CUIT / CUIL', 'text', 'off'],
                            ['email', 'Email', 'email', 'email'],
                            ['celular', 'Celular', 'tel', 'tel'],
                            ['direccion', 'Dirección', 'text', 'street-address'],
                            ['localidad', 'Localidad', 'text', 'address-level2'],
                            ['provincia', 'Provincia', 'text', 'address-level1'],
                            ['codigoPostal', 'Código postal', 'text', 'postal-code'],
                        ] as [$campo, $label, $tipo, $auto])
                            <div>
                                <label for="ck-{{ $campo }}" class="block text-[15px] text-black">{{ $label }}{{ $campo === 'cuit' ? '' : '*' }}</label>
                                <input id="ck-{{ $campo }}" type="{{ $tipo }}" wire:model="{{ $campo }}" autocomplete="{{ $auto }}" class="{{ $input }}">
                                @error($campo) <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                        <div class="sm:col-span-2">
                            <label for="ck-mensaje" class="block text-[15px] text-black">Mensaje</label>
                            <textarea id="ck-mensaje" wire:model="mensaje" rows="3" class="{{ $input }} !h-[96px] py-2 resize-none"></textarea>
                        </div>
                        <label class="sm:col-span-2 flex items-center gap-2 text-[15px] text-black cursor-pointer">
                            <input type="checkbox" wire:model.live="otraDireccion" class="accent-xu-deep size-4"> ¿Otra dirección de entrega?
                        </label>
                        @if($otraDireccion)
                            @foreach([
                                ['entregaDireccion', 'Dirección'], ['entregaLocalidad', 'Localidad'],
                                ['entregaProvincia', 'Provincia'], ['entregaCodigoPostal', 'Código postal'],
                            ] as [$campo, $label])
                                <div>
                                    <label for="ck-{{ $campo }}" class="block text-[15px] text-black">{{ $label }}*</label>
                                    <input id="ck-{{ $campo }}" type="text" wire:model="{{ $campo }}" class="{{ $input }}">
                                    @error($campo) <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                                </div>
                            @endforeach
                        @endif
                    </form>
                @endif

                @if($paso > 1 && $paso < 4)
                    <x-btn variant="outline" wire:click="volver" class="mt-[24px] w-[175px]">Volver</x-btn>
                @endif
            </div>

            {{-- ───── Resumen ───── --}}
            <aside class="flex flex-col gap-[16px]">
                <div class="border border-xu-gray rounded-[4px] px-[13px] pb-[12px]">
                    <h3 class="pt-[18px] pb-[12px] border-b border-xu-line text-[22px] font-semibold text-black">Pedido</h3>
                    @if($paso > 1)
                        <div class="divide-y divide-xu-line">
                            @foreach($detalle as $item)
                                <div class="flex gap-3 py-3">
                                    <span class="size-[64px] shrink-0 border border-xu-gray rounded-[4px] overflow-hidden bg-white">
                                        @if($item['product']->cover_url)<img src="{{ $item['product']->cover_url }}" alt="" class="size-full object-contain">@endif
                                    </span>
                                    <span class="flex-1 text-[14px] leading-tight text-black">
                                        {{ $item['product']->title }}
                                        <span class="block mt-1 text-[11px] text-xu-text">Cantidad: {{ $item['cantidad'] }}</span>
                                        <span class="block mt-1 text-right">{{ $money($item['subtotal']) }}</span>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="flex justify-between pt-[16px] border-t border-xu-line text-[20px] text-black">
                        <span>Subtotal</span><span>{{ $money($subtotal) }}</span>
                    </div>
                    @if($paso > 2 || ($paso === 2 && ($zona || $envio === 'retiro')))
                        <div class="flex justify-between pt-2 text-[15px] text-black">
                            <span>Envío</span><span>{{ $costoEnvio > 0 ? $money($costoEnvio) : 'Sin costo' }}</span>
                        </div>
                        <div class="flex justify-between pt-2 text-[22px] font-semibold text-black">
                            <span>Total</span><span>{{ $money($total) }}</span>
                        </div>
                    @endif
                </div>

                @if($paso > 2)
                    <div class="border border-xu-gray rounded-[4px] px-[13px] pb-[14px]">
                        <h3 class="pt-[16px] pb-[10px] border-b border-xu-line text-[20px] font-semibold text-black">Forma de envío</h3>
                        <div class="pt-3 flex items-center justify-between gap-2 text-[16px] text-black">
                            <span>{{ $envio === 'retiro' ? 'Retiro por fábrica' : 'Mercado Flex' . ($zona ? ' · ' . $zona->nombre : '') }}</span>
                            <button type="button" wire:click="irA(2)" class="text-xu-text hover:text-xu-blue cursor-pointer" aria-label="Cambiar forma de envío">✎</button>
                        </div>
                    </div>
                @endif
                @if($paso > 3)
                    <div class="border border-xu-gray rounded-[4px] px-[13px] pb-[14px]">
                        <h3 class="pt-[16px] pb-[10px] border-b border-xu-line text-[20px] font-semibold text-black">Forma de pago</h3>
                        <div class="pt-3 flex items-center justify-between gap-2 text-[16px] text-black">
                            <span>{{ \App\Models\Venta::FORMAS_PAGO[$pago] }}</span>
                            <button type="button" wire:click="irA(3)" class="text-xu-text hover:text-xu-blue cursor-pointer" aria-label="Cambiar forma de pago">✎</button>
                        </div>
                    </div>
                @endif

                @if($paso < 4)
                    <x-btn wire:click="siguiente" class="self-end w-[140px]">Siguiente</x-btn>
                @else
                    <div class="flex gap-3">
                        <x-btn variant="outline" wire:click="volver" class="flex-1">Volver</x-btn>
                        <x-btn type="submit" form="form-facturacion" class="flex-1" wire:loading.attr="disabled" wire:target="realizarPedido">
                            <span wire:loading.remove wire:target="realizarPedido">Realizar pedido</span>
                            <span wire:loading wire:target="realizarPedido">Procesando…</span>
                        </x-btn>
                    </div>
                @endif
            </aside>
        </div>
        @endif
    </section>
</div>
