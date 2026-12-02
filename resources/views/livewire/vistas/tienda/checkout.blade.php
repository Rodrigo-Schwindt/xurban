<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Carrito']]" />

    @php
        $pasos = [
            1 => ['Carrito de la compra', 'Administre sus artículos'],
            2 => ['Forma de envío', 'Seleccione forma de envío'],
            3 => ['Forma de pago', 'Seleccione forma de pago'],
            4 => ['Finalizar compra', 'Revise la orden'],
        ];
        $money = fn ($v) => '$' . number_format((float) $v, 2, ',', '.');
        $input = 'mt-[6px] block w-full h-[50px] border border-xu-gray rounded-[4px] px-[16px] text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15';
        // Radio del Figma: aro #D9D9D9 de 14px y punto azul de 10px
        $radio = 'appearance-none shrink-0 size-[14px] rounded-full border border-xu-gray bg-white checked:bg-xu-deep checked:shadow-[inset_0_0_0_1px_#fff] cursor-pointer';
        $caja = 'border border-xu-gray rounded-[4px]';
        $titulo = 'text-[24px] leading-[normal] font-semibold text-black';
        $lapiz = '<svg class="w-[18px] h-[18px]" viewBox="0 0 18.0025 18.0025" fill="currentColor" aria-hidden="true"><path d="M17.71 4.0425C18.1 3.6525 18.1 3.0025 17.71 2.6325L15.37 0.2925C15 -0.0975 14.35 -0.0975 13.96 0.2925L12.12 2.1225L15.87 5.8725M0 14.2525V18.0025H3.75L14.81 6.9325L11.06 3.1825L0 14.2525Z"/></svg>';
    @endphp

    {{-- Pasos (frames "Carrito 3–6"): barra #f6f8fa, columnas cada 312px. Textos más grandes que el Figma, a pedido --}}
    <div class="mt-[18px] bg-[#f6f8fa]">
        <ol class="xu-checkout-steps max-w-[1224px] mx-auto px-4 xl:px-0 py-[18px] min-[76.25rem]:py-0 min-[76.25rem]:h-[96px] grid grid-cols-2 min-[56.25rem]:grid-cols-4 gap-x-[24px] gap-y-5 items-center">
            @foreach($pasos as $n => [$tituloPaso, $bajada])
                <li>
                    <button type="button" wire:click="irA({{ $n }})" @disabled($n >= $paso)
                            class="flex items-center gap-[14px] text-left {{ $n === $paso ? 'text-black' : 'text-[#808080]' }} {{ $n < $paso ? 'cursor-pointer hover:text-black' : 'cursor-default' }}">
                        <span class="text-[28px] min-[76.25rem]:text-[32px] leading-none">{{ str_pad($n, 2, '0', STR_PAD_LEFT) }}</span>
                        <span>
                            <span class="block text-[16px] min-[76.25rem]:text-[18px] leading-[1.25]">{{ $tituloPaso }}</span>
                            <span class="block mt-[2px] text-[13px] min-[76.25rem]:text-[14px] leading-[1.3]">{{ $bajada }}</span>
                        </span>
                    </button>
                </li>
            @endforeach
        </ol>
    </div>

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[54px] {{ $paso === 4 ? 'pb-[59px]' : 'pb-[122px]' }}">
        @if($detalle->isEmpty())
            <div class="py-16 text-center">
                <p class="text-[18px] text-black">Tu carrito está vacío.</p>
                <x-btn :href="route('productos.public')" wire:navigate class="mt-6">Ver productos</x-btn>
            </div>
        @else
        <div class="grid grid-cols-1 xl:grid-cols-[808px_392px] gap-[24px] items-start">

            {{-- ───── Columna principal ───── --}}
            <div class="min-w-0">
                @if($paso === 1)
                    {{-- Columnas medidas sobre el frame: imagen 91, descripción 176, precio 155, cantidad 165, subtotal 138, borrar 58 --}}
                    @php $columnas = 'min-[56.25rem]:grid-cols-[91px_minmax(0,1fr)_120px_150px_130px_50px] xl:grid-cols-[91px_176px_155px_165px_138px_58px]'; @endphp
                    <div class="hidden min-[56.25rem]:grid {{ $columnas }} pl-[8px] pb-[11px] text-[16px] leading-[21px] text-black">
                        <span></span>
                        <span class="pl-[12px]">Descripción</span>
                        <span class="text-right">Precio</span>
                        <span class="pl-[44px] text-center">Cantidad</span>
                        <span class="text-right">Subtotal</span>
                        <span></span>
                    </div>
                    <div class="xu-shipping-options {{ $caja }} divide-y divide-xu-gray">
                        @foreach($detalle as $item)
                            @php $p = $item['product']; @endphp
                            <div wire:key="ck-{{ $p->id }}" class="grid grid-cols-[91px_1fr] {{ $columnas }} gap-y-3 items-center p-[8px] text-[16px] leading-[22px] text-black">
                                <a wire:navigate href="{{ route('producto.detalle', $p->id) }}" class="row-span-5 min-[56.25rem]:row-span-1 self-start min-[56.25rem]:self-auto size-[91px] border border-xu-gray rounded-[4px] bg-white overflow-hidden">
                                    @if($p->cover_url)<img src="{{ $p->cover_url }}" alt="" class="size-full object-contain">@endif
                                </a>
                                <p class="pl-[12px]">{{ $p->title }}</p>
                                <p class="pl-[12px] min-[56.25rem]:pl-0 min-[56.25rem]:text-right"><span class="min-[56.25rem]:hidden text-xu-text">Precio: </span>{{ $money($item['precio']) }}</p>
                                <div class="pl-[12px] min-[56.25rem]:pl-0 flex min-[56.25rem]:justify-end">
                                    <div class="flex h-[34px] border border-xu-gray rounded-[4px]">
                                        <button type="button" wire:click="decrementar({{ $p->id }})" class="w-[40px] flex items-center justify-center cursor-pointer hover:bg-[#f8f8f8]" aria-label="Restar">
                                            <svg class="w-[11px] h-px" viewBox="0 0 11 1" fill="none" stroke="currentColor" stroke-linecap="round" aria-hidden="true"><path d="M10.5 0.5H0.5"/></svg>
                                        </button>
                                        <span class="w-[41px] flex items-center justify-center border-x border-xu-gray">{{ $item['cantidad'] }}</span>
                                        <button type="button" wire:click="incrementar({{ $p->id }})" class="w-[38px] flex items-center justify-center cursor-pointer hover:bg-[#f8f8f8]" aria-label="Sumar">
                                            <svg class="size-[11px]" viewBox="0 0 11 11" fill="none" stroke="currentColor" stroke-linecap="round" aria-hidden="true"><path d="M5.5 10.5V0.5M10.5 5.5H0.5"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <p class="pl-[12px] min-[56.25rem]:pl-0 min-[56.25rem]:text-right"><span class="min-[56.25rem]:hidden text-xu-text">Subtotal: </span>{{ $money($item['subtotal']) }}</p>
                                <div class="pl-[12px] min-[56.25rem]:pl-0 flex min-[56.25rem]:justify-end">
                                    <button type="button" wire:click="quitar({{ $p->id }})" class="text-black hover:text-red-600 cursor-pointer" aria-label="Quitar {{ $p->title }}">
                                        <svg class="w-[19.5px] h-[24px]" viewBox="0 0 19.532 24.038" fill="currentColor" aria-hidden="true"><path d="M17.653 3H13.521V2.249A2.256 2.256 0 0 0 11.268 0h-3A2.257 2.257 0 0 0 6.014 2.254V3H1.882A1.882 1.882 0 0 0 0 4.883v2.629c0 .415.336.751.751.751h.411l.649 13.629a2.254 2.254 0 0 0 2.251 2.146H15.47a2.254 2.254 0 0 0 2.251-2.146l.649-13.629h.411a.751.751 0 0 0 .751-.751V4.883A1.882 1.882 0 0 0 17.653 3ZM7.512 2.249a.752.752 0 0 1 .751-.751h3a.752.752 0 0 1 .751.751V3H7.507l.005-.751ZM1.502 4.878c0-.207.169-.376.376-.376h15.775c.208 0 .376.168.376.376v1.878H1.5l.002-1.878Zm14.717 16.938a.752.752 0 0 1-.75.716H4.062a.752.752 0 0 1-.75-.716L2.666 8.259h14.2l-.647 13.557Z"/><path d="M9.766 21.034a.751.751 0 0 0 .751-.751v-9.766a.751.751 0 1 0-1.5 0v9.766c0 .415.336.751.751.751Zm3.756 0a.751.751 0 0 0 .751-.751v-9.766a.751.751 0 1 0-1.5 0v9.766c0 .415.336.751.751.751Zm-7.512 0a.751.751 0 0 0 .751-.751v-9.766a.751.751 0 1 0-1.5 0v9.766c0 .415.336.751.751.751Z"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <x-btn variant="outline" :href="route('productos.public')" wire:navigate class="mt-[40px] w-[181px]">Agregar productos</x-btn>

                @elseif($paso === 2)
                    <h2 class="text-[24px] leading-[normal] text-black mb-[5px]">Forma de envío</h2>
                    <div class="{{ $caja }} divide-y divide-xu-gray">
                        <div class="pl-[17px] pr-[17px] pt-[29px] pb-[8px]">
                            <label class="flex items-center gap-[11px] text-[20px] leading-[22px] text-[#222] cursor-pointer">
                                <input type="radio" wire:model.live="envio" value="envio" class="{{ $radio }}"> Mercado Flex
                            </label>
                            @if($envio === 'envio')
                                <div class="xu-shipping-postcode pl-[23px]">
                                    <div class="mt-[17px] flex max-w-[392px] h-[50px] border border-xu-gray rounded-[4px]">
                                        <input type="text" wire:model="cpEnvio" wire:keydown.enter.prevent="calcularEnvio" placeholder="Código postal" aria-label="Código postal"
                                               class="flex-1 min-w-0 pl-[22px] pt-[9px] text-[16px] text-black placeholder:text-black rounded-l-[4px] focus:outline-none">
                                        <button type="button" wire:click="calcularEnvio" class="-m-px w-[126px] bg-xu-gradient rounded-[4px] text-white text-[16px] cursor-pointer hover:brightness-125">Calcular</button>
                                    </div>
                                    @if($errorCp)
                                        <p class="mt-[10px] text-[14px] text-red-600">{{ $errorCp }}</p>
                                    @elseif($zona)
                                        <p class="mt-[10px] text-[16px] text-black">
                                            {{ $zona->nombre }}: <strong class="font-medium">{{ $costoEnvio > 0 ? $money($costoEnvio) : 'Gratis' }}</strong>
                                            @if($zona->demora)<span class="text-xu-text"> · {{ $zona->demora }}</span>@endif
                                        </p>
                                    @endif
                                    @if($gratisDesde > 0)
                                        <p class="mt-[17px] text-[16px] leading-[19px] text-black">Envío gratis a partir de {{ '$' . number_format((float) $gratisDesde, 0, ',', '.') }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                        @if($config?->tienda_retiro)
                            <label class="flex items-center gap-[11px] pl-[17px] py-[18px] text-[20px] leading-[22px] text-[#222] cursor-pointer">
                                <input type="radio" wire:model.live="envio" value="retiro" class="{{ $radio }}"> Retiro por fábrica
                                <span class="text-[14px] text-xu-text">(sin costo)</span>
                            </label>
                        @endif
                    </div>

                @elseif($paso === 3)
                    <h2 class="text-[24px] leading-[normal] text-black mb-[5px]">Seleccione la forma de pago</h2>
                    <div class="{{ $caja }} pl-[17px] pt-[29px] pb-[31px] flex flex-col gap-[15px]">
                        @if($mpActivo)
                            <label class="flex items-center gap-[11px] text-[20px] leading-[22px] text-[#222] cursor-pointer">
                                <input type="radio" wire:model.live="pago" value="mercadopago" class="{{ $radio }}"> Mercado pago
                            </label>
                        @endif
                        <label class="flex items-center gap-[11px] text-[20px] leading-[22px] text-[#222] cursor-pointer">
                            <input type="radio" wire:model.live="pago" value="transferencia" class="{{ $radio }}"> Transferencia bancaria
                        </label>
                    </div>
                    @if($pago === 'transferencia' && $config?->tienda_info_transferencia)
                        <div class="xu-rich mt-4 p-4 bg-[#f8f8f8] rounded-[4px] text-[15px]">{!! $config->tienda_info_transferencia !!}</div>
                    @endif

                @else
                    <h2 class="{{ $titulo }} mb-[23px]">Detalle facturación</h2>
                    <form wire:submit="realizarPedido" id="form-facturacion" novalidate class="grid grid-cols-1 sm:grid-cols-2 gap-x-[24px] gap-y-[36px] text-[16px] leading-[19px] text-black">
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
                                <label for="ck-{{ $campo }}" class="block">{{ $label }}</label>
                                <input id="ck-{{ $campo }}" type="{{ $tipo }}" wire:model="{{ $campo }}" autocomplete="{{ $auto }}" class="{{ $input }}">
                                @error($campo) <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                        <div class="sm:col-span-2">
                            <label for="ck-mensaje" class="block">Mensaje</label>
                            <textarea id="ck-mensaje" wire:model="mensaje" class="{{ $input }} !h-[106px] py-[12px] resize-none"></textarea>
                        </div>
                        <label class="sm:col-span-2 mt-[42px] -mb-[8px] flex items-start gap-[11px] cursor-pointer">
                            <input type="checkbox" wire:model.live="otraDireccion" class="peer sr-only">
                            <svg class="size-[16px] shrink-0 peer-focus-visible:ring-2 peer-focus-visible:ring-xu-blue/30 rounded-[2px]" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                                <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12ZM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2Z"/>
                                @if($otraDireccion)<path d="M10.97 4.97a.75.75 0 0 1 1.071 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425.02-.022Z"/>@endif
                            </svg>
                            <span class="mt-[3px]">¿Otra dirección de entrega?</span>
                        </label>
                        @if($otraDireccion)
                            @foreach([
                                ['entregaDireccion', 'Dirección'], ['entregaLocalidad', 'Localidad'],
                                ['entregaProvincia', 'Provincia'], ['entregaCodigoPostal', 'Código postal'],
                            ] as [$campo, $label])
                                <div>
                                    <label for="ck-{{ $campo }}" class="block">{{ $label }}</label>
                                    <input id="ck-{{ $campo }}" type="text" wire:model="{{ $campo }}" class="{{ $input }}">
                                    @error($campo) <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                                </div>
                            @endforeach
                        @endif
                    </form>
                @endif

                @if($paso === 2 || $paso === 3)
                    <x-btn variant="outline" wire:click="volver" class="{{ $paso === 2 ? 'mt-[26px]' : 'mt-[30px]' }} w-[170px]">Volver</x-btn>
                @endif
            </div>

            {{-- ───── Resumen ───── --}}
            <aside class="xl:mt-[33px] flex flex-col gap-[24px]">
                <div class="{{ $caja }} px-[12px] pb-[26px]">
                    <h3 class="pt-[21px] pb-[19px] border-b border-xu-gray {{ $titulo }}">Pedido</h3>
                    @if($paso > 1)
                        @foreach($detalle as $item)
                            <div class="flex gap-[10px] pt-[16px] pb-[5px] border-b border-xu-gray">
                                <span class="size-[95px] shrink-0 border border-xu-gray rounded-[4px] overflow-hidden bg-white">
                                    @if($item['product']->cover_url)<img src="{{ $item['product']->cover_url }}" alt="" class="size-full object-contain">@endif
                                </span>
                                <span class="flex-1 min-h-[106px] pt-[14px] flex flex-col text-[16px] leading-[22px] text-black">
                                    <span class="max-w-[199px]">{{ $item['product']->title }}</span>
                                    <span class="text-[12px] text-[#808080]">Cantidad: {{ $item['cantidad'] }}</span>
                                    <span class="mt-auto text-right">{{ $money($item['subtotal']) }}</span>
                                </span>
                            </div>
                        @endforeach
                    @endif
                    <div class="flex justify-between pl-[9px] pt-[29px] text-[24px] leading-[22px] text-black">
                        <span>Subtotal</span><span>{{ $money($subtotal) }}</span>
                    </div>
                    @if($paso > 2 || ($paso === 2 && ($zona || $envio === 'retiro')))
                        <div class="flex justify-between pl-[9px] pt-[14px] text-[16px] leading-[22px] text-black">
                            <span>Envío</span><span>{{ $costoEnvio > 0 ? $money($costoEnvio) : 'Sin costo' }}</span>
                        </div>
                        <div class="flex justify-between pl-[9px] pt-[14px] text-[24px] leading-[22px] font-semibold text-black">
                            <span>Total</span><span>{{ $money($total) }}</span>
                        </div>
                    @endif
                </div>

                @if($paso > 2)
                    <div class="{{ $caja }} px-[12px] pb-[18px]">
                        <h3 class="pt-[18px] pb-[14px] border-b border-xu-gray {{ $titulo }}">Forma de envío</h3>
                        <div class="pt-[21px] flex items-center justify-between gap-2 text-[20px] leading-[22px] text-black">
                            <span>{{ $envio === 'retiro' ? 'Retiro por fábrica' : 'Mercado Flex' }}</span>
                            <button type="button" wire:click="irA(2)" class="text-xu-gray hover:text-xu-blue cursor-pointer" aria-label="Cambiar forma de envío">{!! $lapiz !!}</button>
                        </div>
                    </div>
                @endif
                @if($paso > 3)
                    <div class="{{ $caja }} px-[12px] pb-[18px]">
                        <h3 class="pt-[18px] pb-[14px] border-b border-xu-gray {{ $titulo }}">Forma de pago</h3>
                        <div class="pt-[21px] flex items-center justify-between gap-2 text-[20px] leading-[22px] text-black">
                            <span>{{ \App\Models\Venta::FORMAS_PAGO[$pago] }}</span>
                            <button type="button" wire:click="irA(3)" class="text-xu-gray hover:text-xu-blue cursor-pointer" aria-label="Cambiar forma de pago">{!! $lapiz !!}</button>
                        </div>
                    </div>
                @endif

                @if($paso < 4)
                    <x-btn wire:click="siguiente" class="self-end w-[157px]">Siguiente</x-btn>
                @else
                    <div class="xu-checkout-buttons flex gap-[24px]">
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
