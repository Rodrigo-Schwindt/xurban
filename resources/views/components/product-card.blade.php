@props(['product', 'zona' => false])

{{--
    Tarjeta de producto del Figma.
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

@if($consulta)
    <a wire:navigate href="{{ $url }}" class="group block">
        <div class="aspect-[288/258] border border-xu-gray rounded-[4px] bg-white overflow-hidden flex items-center justify-center">
            @if($img)
                <img src="{{ $img }}" alt="{{ $product->title }}" loading="lazy" class="size-full object-contain group-hover:scale-[1.03] transition-transform duration-300">
            @endif
        </div>
        @if($product->codigo)
            <p class="mt-[13px] text-[12px] font-semibold text-xu-deep">{{ $product->codigo }}</p>
        @endif
        <p class="mt-[5px] text-[20px] leading-tight text-black group-hover:text-xu-blue transition-colors">{{ $product->title }}</p>
    </a>
@else
    <div class="flex flex-col border border-xu-gray rounded-[4px] bg-white overflow-hidden">
        <a wire:navigate href="{{ $url }}" class="group block">
            <div class="aspect-[288/259] flex items-center justify-center overflow-hidden">
                @if($img)
                    <img src="{{ $img }}" alt="{{ $product->title }}" loading="lazy" class="size-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
                @endif
            </div>
            <div class="mx-[15px] h-px bg-xu-gray"></div>
            <div class="px-[13px] pt-[12px]">
                @if($product->codigo)
                    <p class="text-[12px] font-semibold text-xu-deep">{{ $product->codigo }}</p>
                @endif
                <p class="mt-[8px] min-h-[46px] text-[20px] leading-[23px] text-black group-hover:text-xu-blue transition-colors line-clamp-2">{{ $product->title }}</p>
            </div>
        </a>
        <div class="px-[13px] pb-[16px] mt-auto">
            <p class="text-right text-[16px] text-black mt-[10px] mb-[9px]">{{ $precioTexto }}</p>
            @if($puedeComprar)
                <livewire:vistas.productos.agregar-al-carrito :product-id="$product->id" :zona="(bool) $cliente" :key="($cliente ? 'zcart-' : 'cart-').$product->id" />
            @else
                <p class="h-[34px] flex items-center justify-center rounded-[4px] bg-slate-100 text-[14px] text-xu-text">Sin stock</p>
            @endif
        </div>
    </div>
@endif
