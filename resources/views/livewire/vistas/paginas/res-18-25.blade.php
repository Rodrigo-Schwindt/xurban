<div>
    <x-breadcrumb :items="[['label' => 'RES 18/25']]" />

    @php
        $select = 'min-w-0 w-full h-[46px] rounded-[4px] bg-white pl-[10px] pr-10 text-[16px] text-black appearance-none focus:outline-none focus:ring-2 focus:ring-white/60 bg-no-repeat bg-[right_12px_center] bg-[length:14px]';
        $chevron = "background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23000' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/%3E%3C/svg%3E\")";
    @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px]">
        <h1 class="sr-only">RES 18/25 — Documentación de productos</h1>

        {{-- Filtros --}}
        <div class="bg-xu-gradient rounded-[4px] px-4 md:px-[26px] py-[23px] grid grid-cols-[minmax(0,1fr)] md:grid-cols-3 gap-[16px] md:gap-[24px]">
            <label class="block">
                <span class="sr-only">Categoría</span>
                <select wire:model.live="categoriaId" class="{{ $select }}" style="{{ $chevron }}">
                    <option value="">Selecciona una categoría</option>
                    @foreach($categorias->where('visible', true) as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->tree_label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="sr-only">Producto</span>
                <select wire:model.live="productoId" class="{{ $select }}" style="{{ $chevron }}">
                    <option value="">Selecciona un producto</option>
                    @foreach($productos as $p)
                        <option value="{{ $p->id }}">{{ $p->codigo ? $p->codigo . ' — ' : '' }}{{ $p->title }}</option>
                    @endforeach
                </select>
            </label>
            <label class="relative block">
                <span class="sr-only">Buscar por nombre o código</span>
                <input type="search" wire:model.live.debounce.400ms="busqueda" placeholder="Buscar por nombre / código"
                       class="w-full h-[46px] rounded-[4px] bg-white pl-[10px] pr-10 text-[16px] text-black placeholder-black focus:outline-none focus:ring-2 focus:ring-white/60">
                <svg class="absolute right-[12px] top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-black pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
            </label>
        </div>

        {{-- Documentos del producto elegido --}}
        <div class="mt-[29px] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[24px]" wire:loading.class="opacity-60">
            @foreach(\App\Livewire\Vistas\Paginas\Res1825Page::DOCUMENTOS as $campo => $label)
                <x-documento compacto :titulo="$label" :url="$producto?->{$campo} ? Storage::url($producto->{$campo}) : null" />
            @endforeach
        </div>
        @if($producto)
            <p class="mt-3 text-[14px] text-xu-text">Documentación de <strong class="text-black font-medium">{{ $producto->title }}</strong>@if($producto->codigo) ({{ $producto->codigo }})@endif.</p>
        @elseif(trim($busqueda) !== '' && $productos->isEmpty())
            <p class="mt-3 text-[14px] text-xu-text">No encontramos productos con "{{ $busqueda }}".</p>
        @else
            <p class="mt-3 text-[14px] text-xu-text">Elegí un producto para descargar su documentación.</p>
        @endif
    </section>

    {{-- Video / imagen + texto --}}
    @php
        $videoSrc = \App\Support\Embed::videoSrc($pagina->video);
        $videoArchivo = $pagina->video && ! preg_match('#^https?://#', $pagina->video) ? Storage::url($pagina->video) : null;
    @endphp
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[40px] pb-[50px] grid grid-cols-1 lg:grid-cols-[600px_1fr] gap-8 lg:gap-6 items-start">
        <div x-data="{ play: false }" class="relative aspect-[600/480] rounded-[4px] overflow-hidden bg-slate-100">
            @if($pagina->imagen)
                <img x-show="!play" src="{{ Storage::url($pagina->imagen) }}" alt="" class="absolute inset-0 size-full object-cover">
            @endif
            @if($videoSrc || $videoArchivo)
                <button x-show="!play" type="button" @click="play = true" class="absolute inset-0 flex items-center justify-center cursor-pointer group" aria-label="Reproducir video">
                    <img src="{{ asset('img/icons/play-circle.svg') }}" alt="" width="51" height="51" class="group-hover:scale-110 transition-transform">
                </button>
                <template x-if="play">
                    @if($videoArchivo)
                        <video src="{{ $videoArchivo }}" autoplay controls playsinline class="absolute inset-0 size-full object-cover"></video>
                    @else
                        <iframe src="{{ $videoSrc }}?autoplay=1" class="absolute inset-0 size-full" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen title="Video"></iframe>
                    @endif
                </template>
            @endif
        </div>
        @if($pagina->texto)
            <div class="xu-rich lg:pl-[24px] pt-[25px] text-[16px] leading-[1.5] text-black">{!! $pagina->texto !!}</div>
        @endif
    </section>
</div>
