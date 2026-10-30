<div>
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
        $tabla = $p->characteristics;
    @endphp
    <x-breadcrumb :items="$migas" />

    {{-- Galería + datos --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px] grid grid-cols-1 lg:grid-cols-[auto_1fr] gap-8 lg:gap-[24px]"
             x-data="{ actual: 0 }">
        <div class="flex flex-col-reverse sm:flex-row gap-[24px]">
            @if($imagenes->count() > 1)
                <div class="flex sm:flex-col gap-[15px] relative overflow-x-auto sm:overflow-visible">
                    @foreach($imagenes as $img)
                        <button type="button" @click="actual = {{ $loop->index }}"
                                class="size-[80px] shrink-0 rounded-[4px] border bg-white overflow-hidden cursor-pointer transition"
                                :class="actual === {{ $loop->index }} ? 'border-xu-blue' : 'border-xu-gray hover:border-xu-text'"
                                aria-label="Ver imagen {{ $loop->iteration }}">
                            <img src="{{ Storage::url($img->image) }}" alt="" loading="lazy" class="size-full object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
            <div class="w-full sm:w-[600px] aspect-[600/478] rounded-[4px] border border-xu-gray bg-white overflow-hidden relative">
                @forelse($imagenes as $img)
                    <img x-show="actual === {{ $loop->index }}" @if(! $loop->first) x-cloak @endif
                         src="{{ Storage::url($img->image) }}" alt="{{ $p->title }}" class="absolute inset-0 size-full object-contain">
                @empty
                    <div class="absolute inset-0 flex items-center justify-center">
                        <img src="{{ asset('img/brand/icono-x.png') }}" alt="" class="w-20 opacity-20">
                    </div>
                @endforelse
            </div>
        </div>

        <div class="flex flex-col lg:min-h-[478px] lg:pl-[8px]">
            @if($p->codigo)
                <p class="text-[16px] text-xu-deep">{{ $p->codigo }}</p>
            @endif
            <h1 class="mt-[6px] text-[26px] md:text-[28px] leading-tight font-semibold text-black">{{ $p->title }}</h1>

            @if($p->descripcion)
                <div class="xu-rich mt-[22px] text-[16px] leading-[1.5] text-black">{!! $p->descripcion !!}</div>
            @endif

            @if($p->features->isNotEmpty())
                <ul class="mt-[28px] flex flex-col gap-[18px]">
                    @foreach($p->features as $f)
                        <li class="flex items-center gap-[24px] text-[16px] text-black">
                            @if($f->icono)
                                <img src="{{ Storage::url($f->icono) }}" alt="" class="size-[78px] rounded-full object-contain">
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
                        <p class="text-[28px] font-semibold text-black">${{ number_format((float) $p->precio, 2, ',', '.') }}</p>
                        <p class="text-[15px] text-red-600">Sin stock por el momento</p>
                        <x-btn variant="outline" :href="route('cotizaciones.create', ['product' => $p->id])" wire:navigate class="w-[220px]">Avisarme / consultar</x-btn>
                    </div>
                @else
                    <div class="flex flex-col items-end gap-[14px]">
                        <p class="text-[28px] font-semibold text-black">${{ number_format((float) $p->precio, 2, ',', '.') }}</p>
                        <div class="w-[180px]">
                            <livewire:vistas.productos.agregar-al-carrito :product-id="$p->id" :key="'detalle-cart-'.$p->id" />
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Tabla técnica (cada característica es una columna; el valor puede ser un ícono) --}}
    @if($tabla->isNotEmpty())
        <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px]">
            <div class="relative overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-[16px] text-black">
                    <thead class="bg-[#f5f5f5]">
                        <tr>
                            <th class="px-[24px] py-[16px] font-semibold">Código</th>
                            <th class="px-[24px] py-[16px] font-semibold">Descripción</th>
                            @foreach($tabla as $car)
                                <th class="px-[24px] py-[16px] font-semibold">{{ $car->nombre }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-xu-line">
                            <td class="px-[24px] py-[18px]">{{ $p->codigo }}</td>
                            <td class="px-[24px] py-[18px]">{{ $p->title }}</td>
                            @foreach($tabla as $car)
                                <td class="px-[24px] py-[18px]">
                                    @if($car->imagen)
                                        <img src="{{ Storage::url($car->imagen) }}" alt="{{ $car->valor }}" title="{{ $car->valor }}" class="h-[30px] w-auto object-contain">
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
        <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px]">
            <h2 class="text-[26px] md:text-[28px] font-semibold text-black">Descargas</h2>
            <div class="mt-[20px] grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                @foreach($descargas as $d)
                    <x-documento :titulo="$d['label']" :url="$d['url']" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Relacionados --}}
    @if($related->isNotEmpty())
        <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px] pb-[100px]">
            <h2 class="text-[26px] md:text-[28px] font-semibold text-black">Productos relacionados</h2>
            <div class="mt-[20px] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($related as $rel)
                    <x-product-card :product="$rel" :zona="(bool) $cliente" />
                @endforeach
            </div>
        </section>
    @else
        <div class="h-[100px]"></div>
    @endif
</div>
