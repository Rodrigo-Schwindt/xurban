<div class="xu-page xu-product-detail">
    @php
        $p = $product;
        $imagenes = $p->images->sortByDesc('is_cover')->values();
        $consulta = ! $p->vendibleOnline();
        $usd = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.');
        $migas = [];
        for ($c = $p->category; $c; $c = $c->parent) {
            array_unshift($migas, ['label' => $c->title, 'href' => route('productos.public', ['category' => $c->id])]);
        }
        $migas[] = ['label' => $p->title];
        $descargas = $p->descargas();
        $variantes = $p->tablaVariantes();
        $tabla = $variantes ? collect() : $p->characteristics;
        $conTabla = $variantes || $tabla->isNotEmpty();
    @endphp
    <x-breadcrumb :items="$migas" />

    {{-- Galería + datos (frame "Sujeción de cargas B": miniaturas 80, imagen 600×480, datos 496) --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] grid grid-cols-1 min-[76.25rem]:grid-cols-[80px_600px_1fr] gap-[24px]"
             x-data="{ actual: 0 }">
        <div class="order-2 min-[76.25rem]:order-none flex min-[76.25rem]:flex-col gap-[24px] relative overflow-x-auto min-[76.25rem]:overflow-visible {{ $imagenes->count() > 1 ? '' : 'max-[76.25rem]:hidden' }}">
            @if($imagenes->count() > 1)
                @foreach($imagenes as $img)
                    <button type="button" @click="actual = {{ $loop->index }}"
                            class="w-[80px] h-[77px] shrink-0 rounded-[4px] border bg-white flex items-center justify-center cursor-pointer transition"
                            :class="actual === {{ $loop->index }} ? 'border-xu-deep' : 'border-xu-gray hover:border-xu-text'"
                            aria-label="Ver imagen {{ $loop->iteration }}">
                        <img src="{{ Storage::url($img->image) }}" alt="" loading="lazy" class="size-[64px] object-contain">
                    </button>
                @endforeach
            @endif
        </div>

        <div class="order-1 min-[76.25rem]:order-none w-full aspect-[600/480] min-[76.25rem]:aspect-auto min-[76.25rem]:h-[480px] rounded-[4px] border border-xu-gray bg-white overflow-hidden relative flex items-center justify-center">
            @forelse($imagenes as $img)
                <img x-show="actual === {{ $loop->index }}" @if(! $loop->first) x-cloak @endif
                     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-[0.98]" x-transition:enter-end="opacity-100 scale-100"
                     src="{{ Storage::url($img->image) }}" alt="{{ $p->title }}" class="max-w-[70%] max-h-[87%] min-[76.25rem]:max-w-[418px] min-[76.25rem]:max-h-[418px] size-full object-contain">
            @empty
                <img src="{{ asset('img/brand/icono-x.png') }}" alt="" class="w-20 opacity-20">
            @endforelse
        </div>

        <div class="xu-product-data order-3 min-[76.25rem]:order-none flex flex-col min-[76.25rem]:h-[480px] {{ $p->codigo ? 'min-[76.25rem]:pt-[19px]' : 'min-[76.25rem]:pt-[52px]' }}">
            @if($p->codigo)
                <p class="text-[20px] leading-[normal] text-xu-deep">{{ $p->codigo }}</p>
            @endif
            <h1 class="{{ $p->codigo ? 'mt-[9px]' : '' }} text-[26px] md:text-[30px] leading-[35px] font-semibold text-black">{{ $p->title }}</h1>

            @if($p->descripcion)
                <div class="xu-rich mt-[32px] text-[16px] leading-[1.5] text-black">{!! $p->descripcion !!}</div>
            @endif

            @if($p->features->isNotEmpty())
                <ul class="{{ $p->descripcion ? 'mt-[40px]' : 'mt-[17px]' }} flex flex-col gap-[15px]">
                    @foreach($p->features as $f)
                        <li class="flex items-center gap-[21px] text-[16px] leading-[24px] text-black">
                            @if($f->icono)
                                <img src="{{ Storage::url($f->icono) }}" alt="" class="size-[80px] object-contain shrink-0">
                            @endif
                            <span>{{ $f->texto }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-auto pt-[32px]">
                @if($cliente)
                    {{-- Zona privada: precio de lista en USD con los descuentos del distribuidor --}}
                    @if($p->vendibleDistribuidor())
                        @php $neto = $cliente->precioConDescuento((float) $p->precio_usd, $p->product_category_id); $etiqueta = $cliente->etiquetaDescuento($p->product_category_id); @endphp
                        <dl class="text-[18px] space-y-[8px] max-w-[420px] ml-auto">
                            <div class="flex justify-between"><dt>Precio por unidad</dt><dd>{{ $usd($p->precio_usd) }}</dd></div>
                            <div class="flex justify-between text-green-700"><dt>Descuento @if($etiqueta)<span class="text-[13px]">({{ $etiqueta }})</span>@endif</dt><dd>{{ $usd($neto) }}</dd></div>
                            <div class="flex justify-between font-semibold"><dt>Subtotal</dt><dd>{{ $usd($neto) }}</dd></div>
                        </dl>
                        <div class="mt-[14px] flex items-center justify-end gap-3">
                            @unless($p->con_stock)<span class="text-[13px] text-red-600">Sin stock: se entrega a pedido</span>@endunless
                            <div class="w-[180px]">
                                <livewire:vistas.productos.agregar-al-carrito :product-id="$p->id" :zona="true" :key="'detalle-zona-'.$p->id" />
                            </div>
                        </div>
                    @else
                        <x-btn :href="route('cotizaciones.create', ['product' => $p->id])" wire:navigate class="w-[170px]">Consultar precio</x-btn>
                    @endif
                @elseif($consulta)
                    <x-btn :href="route('cotizaciones.create', ['product' => $p->id])" wire:navigate class="w-[170px]">Consultar</x-btn>
                @elseif(! $p->con_stock)
                    <div class="flex flex-col items-end gap-[10px]">
                        <p class="text-[30px] leading-[35px] font-semibold text-black">${{ number_format((float) $p->precio, 2, ',', '.') }}</p>
                        <p class="text-[15px] text-red-600">Sin stock por el momento</p>
                        <x-btn variant="outline" :href="route('cotizaciones.create', ['product' => $p->id])" wire:navigate class="w-[220px]">Avisarme / consultar</x-btn>
                    </div>
                @else
                    <div class="flex flex-col items-end gap-[13px]">
                        <p class="text-[30px] leading-[35px] font-semibold text-black">${{ number_format((float) $p->precio, 2, ',', '.') }}</p>
                        <livewire:vistas.productos.agregar-al-carrito :product-id="$p->id" :key="'detalle-cart-'.$p->id" />
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Tabla de variantes de la familia (frame "Izajes de cargas B"): encabezado 70px, filas de 40 alternadas --}}
    @if($variantes)
        @php $fija = collect($variantes['columnas'])->every(fn ($c) => $c['ancho']); @endphp
        <section class="max-w-[1224px] mx-auto px-4 min-[76.25rem]:pl-[104px] xl:pl-[104px] xl:pr-0 pt-[68px]">
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[760px] {{ $fija ? 'min-[76.25rem]:table-fixed' : '' }} text-left text-[16px] min-[76.25rem]:text-[20px] leading-[normal] text-black">
                    @if($fija)
                        <colgroup>
                            @foreach($variantes['columnas'] as $c)<col style="width: {{ $c['ancho'] }}px">@endforeach
                        </colgroup>
                    @endif
                    <thead class="bg-[#f8f8f8]">
                        @if($variantes['agrupada'])
                            <tr class="h-[35px]">
                                @foreach($variantes['cabecera'] as $h)
                                    @if($h['grupo'])
                                        <th colspan="{{ $h['span'] }}" class="pt-[12px] pr-[33px] align-top text-center leading-[23px] font-semibold whitespace-nowrap">{{ $h['grupo'] }}</th>
                                    @else
                                        <th rowspan="2" class="pl-[20px] pt-[5px] font-semibold whitespace-nowrap">{{ $h['titulo'] }}</th>
                                    @endif
                                @endforeach
                            </tr>
                            <tr class="h-[35px]">
                                @foreach($variantes['columnas'] as $c)
                                    @if($c['grupo'])<th class="pl-[20px] pt-[5px] align-top font-semibold whitespace-nowrap">{{ $c['titulo'] }}</th>@endif
                                @endforeach
                            </tr>
                        @else
                            <tr class="h-[70px]">
                                @foreach($variantes['columnas'] as $c)
                                    <th class="pl-[20px] font-semibold whitespace-nowrap">{{ $c['titulo'] }}</th>
                                @endforeach
                            </tr>
                        @endif
                    </thead>
                    <tbody>
                        @foreach($variantes['filas'] as $fila)
                            <tr class="h-[40px] {{ $loop->even ? 'bg-[#f8f8f8]' : '' }}">
                                @foreach($fila as $valor)
                                    <td class="pl-[20px] pr-[8px] pt-[11px] pb-[6px] align-top leading-[23px] whitespace-nowrap">{{ $valor }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- Tabla técnica (cada característica es una columna; el valor puede ser un ícono) --}}
    @if($tabla->isNotEmpty())
        <section class="max-w-[1224px] mx-auto px-4 min-[76.25rem]:pl-[104px] xl:pl-[104px] xl:pr-0 pt-[68px]">
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-[18px] min-[76.25rem]:text-[20px] leading-[normal] text-black">
                    <thead class="bg-[#f8f8f8]">
                        <tr class="h-[70px]">
                            <th class="px-[24px] font-semibold min-[76.25rem]:w-[193px]">Código</th>
                            <th class="px-[24px] font-semibold min-[76.25rem]:w-[406px]">Descripción</th>
                            @foreach($tabla as $car)
                                <th class="px-[24px] font-semibold whitespace-nowrap">{{ $car->nombre }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="h-[65px]">
                            <td class="px-[24px]">{{ $p->codigo }}</td>
                            <td class="px-[24px]">{{ $p->title }}</td>
                            @foreach($tabla as $car)
                                <td class="px-[24px]">
                                    @if($car->imagen)
                                        <img src="{{ Storage::url($car->imagen) }}" alt="{{ $car->valor }}" title="{{ $car->valor }}" class="h-[37px] w-auto max-w-none object-contain">
                                    @else
                                        {{ $car->valor }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{-- Descargas --}}
    @if($descargas)
        <section class="max-w-[1224px] mx-auto px-4 min-[76.25rem]:pl-[104px] xl:pl-[104px] xl:pr-0 {{ $conTabla ? 'pt-[52px]' : 'pt-[68px]' }}">
            <h2 class="text-[26px] md:text-[30px] leading-[35px] font-semibold text-black">Descargas</h2>
            <div class="mt-[16px] grid grid-cols-1 md:grid-cols-2 gap-[24px]">
                @foreach($descargas as $d)
                    <x-documento :titulo="$d['label']" :url="$d['url']" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Relacionados --}}
    @if($related->isNotEmpty())
        <section class="max-w-[1224px] mx-auto px-4 min-[76.25rem]:pl-[104px] xl:pl-[104px] xl:pr-0 {{ $variantes ? 'pt-[63px] pb-[134px]' : ($tabla->isNotEmpty() ? 'pt-[82px] pb-[84px]' : 'pt-[68px] pb-[84px]') }}">
            <h2 class="text-[26px] md:text-[30px] leading-[35px] font-semibold text-black">Productos relacionados</h2>
            <div class="mt-[17px] grid grid-cols-1 sm:grid-cols-2 min-[76.25rem]:grid-cols-[repeat(3,288px)] gap-[24px]">
                @foreach($related as $rel)
                    <x-product-card :product="$rel" :zona="(bool) $cliente" />
                @endforeach
            </div>
        </section>
    @else
        <div class="h-[84px]"></div>
    @endif
</div>
