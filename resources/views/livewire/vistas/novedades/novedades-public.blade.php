<div>
    <x-breadcrumb :items="[['label' => 'Blog']]" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] pb-[83px]">
        <h1 class="sr-only">Blog</h1>

        @if($novedades->isEmpty())
            <p class="py-20 text-center text-[16px] text-xu-text">Todavía no hay publicaciones en esta categoría.</p>
        @endif

        {{-- 3 columnas: la primera fila son 3 notas y desde la segunda el sidebar ocupa la tercera columna --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:grid-flow-row-dense" wire:loading.class="opacity-50">
            @foreach($novedades as $novedad)
                <div wire:key="nov-{{ $novedad->id }}">
                    <x-novedad-card :novedad="$novedad" />
                </div>
            @endforeach

            <aside class="md:col-span-2 lg:col-span-1 lg:col-start-3 lg:row-start-2 lg:row-span-6 order-first lg:order-none">
                @include('livewire.vistas.novedades.partials.categorias', ['activa' => $category])
            </aside>
        </div>

        @if($novedades->hasPages())
            <div class="mt-12">
                {{ $novedades->links('vendor.pagination.xurban') }}
            </div>
        @endif
    </section>
</div>
