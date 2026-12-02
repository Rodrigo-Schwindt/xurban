<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Blog']]" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] pb-[83px]">
        <h1 class="sr-only">Blog</h1>

        {{-- Fila de arriba: destacadas. Con más de 3 pasa a carrusel (sin dots) --}}
        @if($destacadas->isNotEmpty())
            <h2 class="sr-only">Destacadas</h2>
            @if($destacadas->count() > 3)
                {{-- La key cambia con el filtro: Livewire reemplaza el carrusel entero en vez de tocar el DOM de Swiper --}}
                <div wire:ignore wire:key="destacadas-{{ $category ?: 'todas' }}" class="mb-6">
                    <div class="swiper overflow-hidden"
                         x-data="{
                             swiper: null,
                             init() {
                                 this.swiper = new Swiper(this.$el, {
                                     slidesPerView: 1, spaceBetween: 24, loop: true, grabCursor: true,
                                     autoplay: { delay: 5000, disableOnInteraction: false, pauseOnMouseEnter: true },
                                     breakpoints: { 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } },
                                 });
                             },
                             destroy() { this.swiper?.destroy(true, true); },
                         }">
                        <div class="swiper-wrapper">
                            @foreach($destacadas as $novedad)
                                <div class="swiper-slide !h-auto [&>a]:h-full">
                                    <x-novedad-card :novedad="$novedad" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div wire:key="destacadas-grid" class="mb-6 grid grid-cols-1 md:grid-cols-2 min-[76.25rem]:grid-cols-3 gap-6">
                    @foreach($destacadas as $novedad)
                        <x-novedad-card :novedad="$novedad" />
                    @endforeach
                </div>
            @endif
        @endif

        {{-- Abajo: todas las novedades (2 por fila) a la izquierda y el sidebar de categorías a la derecha --}}
        <div class="grid grid-cols-1 min-[76.25rem]:grid-cols-3 gap-6">
            <div id="listado-blog" class="min-[76.25rem]:col-span-2 order-last min-[76.25rem]:order-none scroll-mt-[190px]">
                @if($novedades->isEmpty())
                    <p class="py-20 text-center text-[16px] text-xu-text">Todavía no hay publicaciones en esta categoría.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" wire:loading.class="opacity-50">
                        @foreach($novedades as $novedad)
                            <div wire:key="nov-{{ $novedad->id }}">
                                <x-novedad-card :novedad="$novedad" />
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($novedades->hasPages())
                    <div class="mt-10">
                        {{ $novedades->onEachSide(1)->links('vendor.pagination.xurban', ['scrollTo' => '#listado-blog']) }}
                    </div>
                @endif
            </div>

            <aside>
                @include('livewire.vistas.novedades.partials.categorias', ['activa' => $category])
            </aside>
        </div>
    </section>
</div>
