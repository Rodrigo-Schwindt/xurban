@php
    $activeImgId = (string) ($product->images->firstWhere('is_cover', true)?->id ?? $product->images->first()?->id ?? '');
@endphp
<div x-data="{
        activeImg: '{{ $activeImgId }}',
        modalOpen: false,
        imgs: {{ Illuminate\Support\Js::from($product->images->pluck('id')->map(fn($id) => (string) $id)) }},
        next() { const i = this.imgs.indexOf(this.activeImg); this.activeImg = this.imgs[(i + 1) % this.imgs.length]; },
        prev() { const i = this.imgs.indexOf(this.activeImg); this.activeImg = this.imgs[(i - 1 + this.imgs.length) % this.imgs.length]; }
     }"
     class="w-full">

    <style>
        @media (max-width: 1199px) {
            .pd-wrap {
                padding-left: 24px !important;
                padding-right: 24px !important;
            }
            .pd-detail-grid {
                grid-template-columns: 1fr !important;
            }
            .pd-gallery {
                flex-direction: column-reverse !important;
                gap: 16px !important;
            }
            .pd-thumbs {
                flex-direction: row !important;
                width: 100% !important;
                gap: 12px !important;
                overflow-x: auto;
                padding-bottom: 4px;
            }
            .pd-thumbs button {
                width: 64px !important;
                height: 64px !important;
                flex-shrink: 0;
            }
            .pd-main-image {
                width: 100% !important;
                height: auto !important;
                aspect-ratio: 1 / 1;
                max-width: 496px;
                margin: 0 auto;
            }
            .pd-related-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
            }
        }

        @media (max-width: 899px) {
            .pd-related-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }

        @media (max-width: 639px) {
            .pd-related-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    {{-- Breadcrumb --}}
    <div class="pd-wrap max-w-[1224px] mx-auto px-6 lg:px-0 pt-[24px] pb-[24px]">
        <nav class="flex items-center gap-1 text-[13px] text-[#555]">
            <a wire:navigate href="/" class="hover:text-[#F00] transition-colors">Inicio</a>
            <span class="mx-1">/</span>
            <a wire:navigate href="{{ route('productos.public') }}" class="hover:text-[#F00] transition-colors">Productos</a>
            @if($product->category)
            <span class="mx-1">/</span>
            <a wire:navigate href="{{ route('productos.public', ['category' => $product->product_category_id]) }}" class="hover:text-[#F00] transition-colors">{{ $product->category->fullPath() }}</a>
            @endif
            <span class="mx-1">/</span>
            <span class="text-[#111]">{{ $product->title }}</span>
        </nav>
    </div>

    {{-- Detalle --}}
    <section class="pd-wrap max-w-[1224px] mx-auto px-6 lg:px-0 pb-[72px]">
        <div class="pd-detail-grid grid grid-cols-1 lg:grid-cols-2 gap-[24px]">

            {{-- Galería --}}
            <div class="pd-gallery flex gap-[23px] {{ $product->images->count() > 1 ? '' : 'lg:justify-end' }}">
                {{-- Thumbnails --}}
                @if($product->images->count() > 1)
                <div class="pd-thumbs flex flex-col gap-[16px] w-[72px] flex-shrink-0">
                    @foreach($product->images as $img)
                    <button type="button"
                            x-on:click="activeImg = '{{ $img->id }}'"
                            class="w-[80px] h-[80px] border-2 transition-colors overflow-hidden  flex items-center justify-center cursor-pointer"
                            :class="activeImg === '{{ $img->id }}' ? 'border-[#F00]' : 'border-[#DDDDE0] hover:border-[#aaa]'">
                        <img src="{{ Storage::url($img->image) }}" alt="{{ $product->title }}" class="max-h-full max-w-full object-cover ">
                    </button>
                    @endforeach
                </div>
                @endif

                {{-- Imagen principal --}}
                <div class="pd-main-image border border-[#DDDDE0] flex items-center rounded-[6px] overflow-hidden justify-center  flex-shrink-0 @if($product->images->isNotEmpty()) cursor-zoom-in @endif" style="width:496px; height:496px;"
                     @if($product->images->isNotEmpty()) x-on:click="modalOpen = true" @endif>
                    @foreach($product->images as $img)
                    <img src="{{ Storage::url($img->image) }}" alt="{{ $product->title }}"
                         class="w-full h-full object-contain transition-opacity duration-200"
                         x-show="activeImg === '{{ $img->id }}'"
                         x-cloak>
                    @endforeach
                    @if($product->images->isEmpty())
                    <div class="text-slate-300">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Info --}}
            <div class="flex flex-col">
                @if($product->category)
                <p class="text-[#F00] text-[14px] font-semibold uppercase  mb-3">
                    {{ $product->category->fullPath() }}
                </p>
                @endif

                <h1 class="text-[#111] text-[32px] font-semibold  mb-6">
                    {{ $product->title }}
                </h1>

                @if($product->characteristics->count() > 0)
                <div class="mb-8">
                    <p class="text-[#74716A] text-[14px] font-bold uppercase  pb-3 border-b border-[#DDDDE0]">Características</p>
                    <table class="w-full text-[16px]">
                        <tbody>
                            @foreach($product->characteristics as $char)
                            <tr class="border-b border-[#DDDDE0]">
                                <td class="py-3 text-[#111] font-normal w-1/2">{{ $char->nombre }}</td>
                                <td class="py-3 text-[#111] font-semibold text-right">{{ $char->valor }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <div class="flex gap-3 mt-auto">
                    @if($product->ficha_tecnica)
                    <a href="{{ Storage::url($product->ficha_tecnica) }}" target="_blank"
                       class="flex flex-1 h-[41px] items-center justify-center text-[#F00] text-[16px] font-normal transition-colors hover:bg-[#F00] hover:text-white"
                       style="border:1.5px solid #F00; border-radius:4px;">
                        Ficha técnica
                    </a>
                    @endif
                    <a wire:navigate href="{{ $product->requiresQuote() ? route('cotizaciones.create', ['product' => $product->id]) : route('contacto') }}"
                       class="flex flex-1 h-[41px] items-center justify-center text-white text-[16px] font-normal transition-colors"
                       style="background:#F00; border-radius:4px;"
                       onmouseover="this.style.background='#cc0000'" onmouseout="this.style.background='#F00'"
                       onfocus="this.style.background='#cc0000'" onblur="this.style.background='#F00'">
                        {{ $product->requiresQuote() ? 'Solicitar cotizacion' : 'Consultar' }}
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- Productos relacionados --}}
    @if($related->count() > 0)
    <section class="py-[40px] ">
        <div class="pd-wrap max-w-[1224px] mx-auto px-6 lg:px-0">
            <h2 class="text-[#111] text-[32px] font-bold mb-[24px]">Productos relacionados</h2>
            <div class="pd-related-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[20px]">
                @foreach($related as $rel)
                @php $relCover = $rel->images->firstWhere('is_cover', true) ?? $rel->images->first() @endphp
                <a href="{{ $rel->requiresQuote() ? route('cotizaciones.create', ['product' => $rel->id]) : route('producto.detalle', $rel->id) }}" wire:navigate
                   class="flex flex-col h-full bg-white border border-[#DDDDE0] overflow-hidden cursor-pointer group no-underline rounded-[8px]">
                    <div class="w-full relative flex items-center justify-center" style="height:260px;">
                        @if($relCover)
                        <img src="{{ Storage::url($relCover->image) }}" alt="{{ $rel->title }}"
                             loading="lazy" class="max-h-full max-w-full object-cover transition duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(0deg, rgba(0,0,0,0.02) 0%, rgba(0,0,0,0.02) 100%);"></div>
                        @else
                        <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        @endif
                    </div>
                    <div class="p-4 flex flex-col flex-1">
                        @if($rel->category)
                        <p class="text-[#F00] text-[14px] font-semibold uppercase tracking-wide mb-2">{{ $rel->category->fullPath() }}</p>
                        @endif
                        <h3 class="text-[#202020] text-[16px] font-medium leading-[130%] mb-4 line-clamp-2 group-hover:text-[#F00] transition-colors duration-200">{{ $rel->title }}</h3>
                        <div class="mt-auto inline-flex h-[46px] w-full px-4 items-center justify-center text-[#F00] text-[16px] font-normal transition-colors duration-200 group-hover:bg-[#F00] group-hover:text-white"
                             style="border:1px solid #F00; border-radius:6px;">
                            {{ $rel->requiresQuote() ? 'Solicitar cotizacion' : 'Mas informacion' }}
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Modal imagen --}}
    @if($product->images->isNotEmpty())
    <div x-cloak
         x-show="modalOpen"
         x-on:keydown.escape.window="modalOpen = false"
         @if($product->images->count() > 1)
         x-on:keydown.arrow-right.window="modalOpen && next()"
         x-on:keydown.arrow-left.window="modalOpen && prev()"
         @endif
         x-transition.opacity.duration.200ms
         class="fixed inset-0 z-[60] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 sm:p-8"
         x-on:click="modalOpen = false">

        {{-- Botón cerrar --}}
        <button type="button"
                x-on:click.stop="modalOpen = false"
                aria-label="Cerrar"
                class="absolute top-5 right-5 flex items-center justify-center w-10 h-10 rounded-full text-white/80 hover:text-white hover:bg-white/10 transition-colors cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        @if($product->images->count() > 1)
        {{-- Flecha anterior --}}
        <button type="button"
                x-on:click.stop="prev()"
                aria-label="Anterior"
                class="absolute left-4 sm:left-6 top-1/2 -translate-y-1/2 flex items-center justify-center w-11 h-11 rounded-full text-white/80 hover:text-white bg-white/5 hover:bg-white/15 transition-colors cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        {{-- Flecha siguiente --}}
        <button type="button"
                x-on:click.stop="next()"
                aria-label="Siguiente"
                class="absolute right-4 sm:right-6 top-1/2 -translate-y-1/2 flex items-center justify-center w-11 h-11 rounded-full text-white/80 hover:text-white bg-white/5 hover:bg-white/15 transition-colors cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        @endif

        {{-- Imagen ampliada --}}
        <div class="relative max-w-[90vw] max-h-[85vh]"
             x-show="modalOpen"
             x-transition.scale.duration.200ms
             x-on:click.stop>
            @foreach($product->images as $img)
            <img src="{{ Storage::url($img->image) }}" alt="{{ $product->title }}"
                 class="max-w-[90vw] max-h-[85vh] object-contain select-none"
                 x-show="activeImg === '{{ $img->id }}'"
                 x-cloak>
            @endforeach
        </div>
    </div>
    @endif

</div>
