<div>
    @php
        $usd = fn ($v) => 'USD ' . number_format((float) $v, 2, ',', '.');
        $select = 'min-w-0 w-full h-[38px] border border-xu-gray rounded-[4px] pl-[10px] pr-9 text-[15px] text-black bg-white appearance-none focus:outline-none focus:border-xu-blue bg-no-repeat bg-[right_10px_center] bg-[length:14px]';
        $chevron = "background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23000' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/%3E%3C/svg%3E\")";
    @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[95px] pb-[70px]" x-data="{ orden: false }">
        <h1 class="sr-only">Productos</h1>

        {{-- Buscador + orden de compra --}}
        <div class="flex flex-col sm:flex-row gap-3">
            <label class="relative flex-1">
                <span class="sr-only">Buscar</span>
                <svg class="absolute left-[10px] top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-black pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                <input type="search" wire:model.live.debounce.400ms="busqueda" placeholder="Buscar"
                       class="w-full h-[38px] border border-xu-gray rounded-[4px] pl-[38px] pr-3 text-[15px] focus:outline-none focus:border-xu-blue">
            </label>
            <x-btn @click="orden = true" class="sm:w-[216px]">Subir Orden de compra</x-btn>
        </div>

        {{-- Filtros --}}
        <div class="mt-[24px] grid grid-cols-[minmax(0,1fr)] md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_133px_133px] gap-[16px] md:gap-[24px]">
            <select wire:model.live="categoria" class="{{ $select }}" style="{{ $chevron }}" aria-label="Categoría">
                <option value="">Categoría</option>
                @foreach($raices as $c)<option value="{{ $c->id }}">{{ $c->title }}</option>@endforeach
            </select>
            <select wire:model.live="subcategoria" class="{{ $select }}" style="{{ $chevron }}" aria-label="Subcategoría" @disabled($subcategorias->isEmpty())>
                <option value="">Subcategoría</option>
                @foreach($subcategorias as $c)<option value="{{ $c->id }}">{{ $c->title }}</option>@endforeach
            </select>
            <select wire:model.live="producto" class="{{ $select }}" style="{{ $chevron }}" aria-label="Producto">
                <option value="">Producto</option>
                @foreach($opcionesProducto as $p)<option value="{{ $p->id }}">{{ $p->codigo ? $p->codigo . ' — ' : '' }}{{ $p->title }}</option>@endforeach
            </select>
            <x-btn wire:click="buscar">Buscar</x-btn>
            <x-btn variant="outline" wire:click="limpiarFiltros">Limpiar filtros</x-btn>
        </div>

        {{-- Tabla --}}
        <div class="mt-[37px] relative overflow-x-auto" wire:loading.class="opacity-60">
            <table class="w-full min-w-[960px] text-[15px] text-black">
                <thead class="bg-[#f5f5f5]">
                    <tr class="text-left">
                        <th class="py-[15px] pl-[63px] font-medium">Producto</th>
                        <th class="py-[15px] font-medium text-right pr-6">Precio</th>
                        <th class="py-[15px] font-medium text-center">Descuento</th>
                        <th class="py-[15px] font-medium text-center">Cantidad</th>
                        <th class="py-[15px] font-medium text-center">Subtotal</th>
                        <th class="py-[15px] font-medium text-center">Stock</th>
                        <th class="py-[15px] w-[120px]"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-xu-line border-b border-xu-line">
                    @forelse($productos as $p)
                        @php
                            $cantidad = (int) ($cantidades[$p->id] ?? 1);
                            $neto = $cliente->precioConDescuento((float) $p->precio_usd, $p->product_category_id);
                            $etiqueta = $cliente->etiquetaDescuento($p->product_category_id);
                        @endphp
                        <tr wire:key="pz-{{ $p->id }}">
                            <td class="py-[8px]">
                                <a wire:navigate href="{{ route('producto.detalle', $p->id) }}" class="flex items-center gap-[10px] group">
                                    <span class="size-[50px] shrink-0 border border-xu-gray rounded-[4px] overflow-hidden bg-white">
                                        @if($p->cover_url)<img src="{{ $p->cover_url }}" alt="" class="size-full object-contain" loading="lazy">@endif
                                    </span>
                                    <span>
                                        @if($p->codigo)<span class="block text-[12px] text-xu-deep">{{ $p->codigo }}</span>@endif
                                        <span class="block group-hover:text-xu-blue">{{ $p->title }}</span>
                                    </span>
                                </a>
                            </td>
                            @if($p->vendibleDistribuidor())
                                <td class="text-right pr-6 whitespace-nowrap">{{ $usd($p->precio_usd) }}</td>
                                <td class="text-center whitespace-nowrap">
                                    <span class="block text-green-700">{{ $usd($neto) }}</span>
                                    @if($etiqueta)<span class="block text-[10px] text-green-700/80">{{ $etiqueta }}</span>@endif
                                </td>
                                <td class="text-center">
                                    <span class="inline-flex items-center h-[32px] border border-xu-gray rounded-[4px]">
                                        <button type="button" wire:click="decrementar({{ $p->id }})" class="w-7 h-full cursor-pointer" aria-label="Restar">−</button>
                                        <input type="text" inputmode="numeric" wire:model.blur="cantidades.{{ $p->id }}" aria-label="Cantidad"
                                               class="w-9 h-full text-center border-x border-xu-gray focus:outline-none">
                                        <button type="button" wire:click="incrementar({{ $p->id }})" class="w-7 h-full cursor-pointer" aria-label="Sumar">+</button>
                                    </span>
                                </td>
                                <td class="text-center whitespace-nowrap">{{ $usd($neto * $cantidad) }}</td>
                            @else
                                <td colspan="4" class="text-center text-[14px] text-xu-text">Consultar precio</td>
                            @endif
                            <td class="text-center">
                                <span class="inline-block size-[10px] rounded-full {{ $p->con_stock ? 'bg-[#2ea44f]' : 'bg-[#e01e1e]' }}"
                                      title="{{ $p->con_stock ? 'Con stock' : 'Sin stock' }}"></span>
                                <span class="sr-only">{{ $p->con_stock ? 'Con stock' : 'Sin stock' }}</span>
                            </td>
                            <td>
                                <div class="flex justify-end gap-[10px]">
                                    <a wire:navigate href="{{ route('producto.detalle', $p->id) }}" class="size-[38px] flex items-center justify-center border border-xu-deep rounded-[4px] text-xu-deep hover:bg-xu-deep hover:text-white transition" title="Ver producto">
                                        <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.8"/></svg>
                                    </a>
                                    @if($p->vendibleDistribuidor())
                                        <button type="button" wire:click="agregarAlCarrito({{ $p->id }})" class="size-[38px] flex items-center justify-center gap-0.5 rounded-[4px] bg-xu-deep text-white hover:brightness-125 cursor-pointer" title="Agregar al carrito">
                                            <span class="text-[14px] leading-none">+</span><img src="{{ asset('img/icons/cart.svg') }}" alt="" width="16" height="16">
                                        </button>
                                    @else
                                        <a wire:navigate href="{{ route('cotizaciones.create', ['product' => $p->id]) }}" class="h-[38px] px-3 flex items-center rounded-[4px] bg-xu-deep text-white text-[13px]">Consultar</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-16 text-center text-xu-text">No encontramos productos con esos filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-10">{{ $productos->links('vendor.pagination.xurban') }}</div>

        {{-- Modal: subir orden de compra --}}
        <div x-show="orden" x-cloak class="fixed inset-0 z-[150] flex items-center justify-center px-4" @keydown.escape.window="orden = false">
            <div class="absolute inset-0 bg-black/50" @click="orden = false"></div>
            <form method="POST" action="{{ route('cliente.orden-compra') }}" enctype="multipart/form-data"
                  class="relative bg-white rounded-[6px] shadow-2xl w-full max-w-[480px] p-6 space-y-4" role="dialog" aria-modal="true" aria-labelledby="oc-titulo">
                @csrf
                <h2 id="oc-titulo" class="text-[22px] font-semibold text-black">Subir orden de compra</h2>
                <p class="text-[14px] text-xu-text">Adjuntá tu orden (PDF, Excel o imagen). La procesamos y te confirmamos el pedido por mail.</p>
                <div>
                    <label for="oc-archivo" class="block text-[15px]">Archivo*</label>
                    <input id="oc-archivo" type="file" name="archivo" required accept=".pdf,.xls,.xlsx,.csv,.jpg,.jpeg,.png"
                           class="mt-1 w-full text-[14px] file:mr-3 file:px-4 file:py-2 file:rounded file:border-0 file:bg-xu-deep file:text-white">
                </div>
                <div>
                    <label for="oc-comentario" class="block text-[15px]">Comentario</label>
                    <textarea id="oc-comentario" name="comentario" rows="3" maxlength="2000" class="mt-1 w-full border border-xu-gray rounded-[4px] p-2 text-[15px] focus:outline-none focus:border-xu-blue"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <x-btn variant="outline" @click="orden = false">Cancelar</x-btn>
                    <x-btn type="submit">Enviar orden</x-btn>
                </div>
            </form>
        </div>
    </section>
</div>
