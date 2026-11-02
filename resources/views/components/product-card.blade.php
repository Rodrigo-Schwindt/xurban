@props(['product', 'zona' => false])

{{--
    Tarjeta de producto del Figma.
    - Familias con tabla de variantes (Izajes): imagen + nombre ("card categoria").
    - Productos que se consultan: imagen con borde + código + nombre ("card producto").
    - Productos con precio: tarjeta completa con precio, cantidad y carrito ("card producto eccomerce").
    - zona = true (distribuidor logueado): precio en USD con su descuento y carrito de la zona privada.
--}}
@php
    $url = route('producto.detalle', $product->id);
    $img = $product->cover_url;
    $cliente = $zona ? Auth::guard('cliente')->user() : null;
    $consulta = $cliente ? ! $product->vendibleDistribuidor() : ! $product->vendibleOnline();
    $precioTexto = $cliente
        ? 'USD ' . number_format($cliente->precioConDescuento((float) $product->precio_usd, $product->product_category_id), 2, ',', '.')
        : '$' . number_format((float) $product->precio, 2, ',', '.');
    $puedeComprar = $cliente ? true : $product->con_stock;
@endphp

@if($product->esFamilia())
    {{-- "card categoria" (288×282): familia con tabla de variantes, imagen 222 con borde y nombre de 24px, sin código --}}
    <a wire:navigate href="{{ $url }}" class="group block mb-[40px]">
        <div class="aspect-[288/222] border border-xu-gray rounded-[4px] bg-white overflow-hidden flex items-center justify-center">
            @if($img)
                <img src="{{ $img }}" alt="{{ $product->title }}" loading="lazy" class="size-full object-contain group-hover:scale-[1.03] transition-transform duration-300">
            @endif
        </div>
        <p class="mt-[12px] text-[24px] leading-[24px] text-black group-hover:text-xu-blue transition-colors">{{ $product->title }}</p>
    </a>
@elseif($consulta)
    {{-- "card producto" (288×316): imagen 259 con borde, código y nombre de 24px --}}
    <a wire:navigate href="{{ $url }}" class="group block mb-[10px]">
        <div class="aspect-[288/259] border border-xu-gray rounded-[4px] bg-white overflow-hidden flex items-center justify-center">
            @if($img)
                <img src="{{ $img }}" alt="{{ $product->title }}" loading="lazy" class="size-full object-contain group-hover:scale-[1.03] transition-transform duration-300">
            @endif
        </div>
        @if($product->codigo)
            <p class="mt-[12px] text-[12px] leading-[normal] font-semibold text-xu-deep">{{ $product->codigo }}</p>
        @endif
        <p class="mt-[9px] text-[24px] leading-[normal] text-black group-hover:text-xu-blue transition-colors">{{ $product->title }}</p>
    </a>
@else
    {{-- Medidas de "card producto eccomerce" (288×440): imagen 259, borde por encima como en Figma --}}
    <div class="relative flex flex-col rounded-[4px] bg-white overflow-hidden">
        <a wire:navigate href="{{ $url }}" class="group block">
            <div class="aspect-[288/259] flex items-center justify-center overflow-hidden">
                @if($img)
                    <img src="{{ $img }}" alt="{{ $product->title }}" loading="lazy" class="size-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                @endif
            </div>
            <div class="ml-[13px] mr-[17px] h-px bg-xu-gray"></div>
            <div class="pl-[13px] pr-[17px] pt-[11px]">
                @if($product->codigo)
                    <p class="text-[12px] leading-[normal] font-semibold text-xu-deep">{{ $product->codigo }}</p>
                @endif
                <p class="mt-[9px] min-h-[47px] text-[20px] leading-[23.44px] text-black group-hover:text-xu-blue transition-colors line-clamp-2">{{ $product->title }}</p>
            </div>
        </a>
        <div class="pl-[13px] pr-[17px] pb-[16px] mt-auto">
            <p class="text-right text-[16px] leading-[normal] text-black mt-[21px] mb-[9px]">{{ $precioTexto }}</p>
            @if($puedeComprar)
                <livewire:vistas.productos.agregar-al-carrito :product-id="$product->id" :zona="(bool) $cliente" :key="($cliente ? 'zcart-' : 'cart-').$product->id" />
            @else
                <div class="flex justify-end">
                    <a wire:navigate href="{{ route('cotizaciones.create') }}" title="Consultar disponibilidad"
                       class="w-[46px] h-[34px] flex items-center justify-center rounded-[4px] bg-xu-gray hover:opacity-85">
                        <img src="{{ asset('img/icons/mail-dark.svg') }}" alt="Consultar" width="17" height="13">
                    </a>
                </div>
            @endif
        </div>
        @unless($puedeComprar)
            <span class="absolute top-0 left-0 h-[29px] px-[11px] flex items-center rounded-tl-[4px] bg-xu-gray text-[20px] leading-[normal] text-[#4b4b4b]">Sin stock</span>
        @endunless
        <span class="pointer-events-none absolute inset-0 border border-xu-gray rounded-[4px]"></span>
    </div>
@endif
