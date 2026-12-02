<div class="xu-page">
    @php
        $migas = [];
        foreach (array_reverse($openCategoryIds) as $cid) {
            $c = $cid === $selectedCategory?->id ? $selectedCategory : \App\Models\ProductCategory::find($cid);
            $migas[] = ['label' => $c->title, 'href' => route('productos.public', ['category' => $c->id])];
        }
        if (! $migas) $migas[] = ['label' => 'Productos'];
    @endphp
    <x-breadcrumb :items="$migas" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] pb-[115px] grid grid-cols-1 min-[76.25rem]:grid-cols-[288px_1fr] gap-6"
             x-data="{ filtros: false }">
        <h1 class="sr-only">{{ $titulo }}</h1>

        {{-- Botón de filtros en mobile --}}
        <button type="button" @click="filtros = !filtros" class="min-[76.25rem]:hidden flex items-center justify-between h-[46px] px-4 border border-xu-gray rounded-[4px] text-[16px]">
            <span>{{ $selectedCategory?->title ?? 'Categorías y usos' }}</span>
            <svg class="w-4 h-4 transition-transform" :class="filtros && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
        </button>

        {{-- Sidebar (medidas del frame "Sujeción de cargas A") --}}
        @php $chevron = '<svg class="w-[12px] h-[6px] shrink-0 transition-transform" viewBox="0 0 12 6" fill="none"><path d="M1 .5l5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>'; @endphp
        <aside class="flex flex-col" :class="filtros ? '' : 'max-[76.25rem]:hidden'">
            <nav aria-label="Categorías" class="border border-xu-gray rounded-[4px] pl-[14px] pr-[13px] pt-[13px] pb-[15px] flex flex-col gap-[18px]">
                @foreach($categoryTree as $root)
                    @php $abierta = in_array($root->id, $openCategoryIds, true); @endphp
                    <div x-data="{ open: {{ $abierta ? 'true' : 'false' }} }" wire:key="root-{{ $root->id }}-{{ $category ?? 'all' }}">
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" wire:click="setCategory({{ $root->id }})" @click="open = true"
                                    class="text-left text-[20px] leading-[normal] text-black cursor-pointer hover:text-xu-blue">
                                {{ $root->title }}
                            </button>
                            @if($root->childrenRecursive->isNotEmpty())
                                <button type="button" @click="open = !open" class="py-2 cursor-pointer" :class="open && '[&_svg]:rotate-180'" :aria-expanded="open" aria-label="Ver subcategorías de {{ $root->title }}">
                                    {!! $chevron !!}
                                </button>
                            @endif
                        </div>
                        @if($root->childrenRecursive->isNotEmpty())
                            <div x-show="open" x-collapse x-cloak>
                                <ul class="pt-[18px] pl-[20px] -mr-[10px] flex flex-col gap-[16px]">
                                    @include('livewire.vistas.productos.partials.arbol-sidebar', ['items' => $root->childrenRecursive, 'nivel' => 0])
                                </ul>
                            </div>
                        @endif
                    </div>
                @endforeach
            </nav>

            @if($usos->isNotEmpty())
                <div x-data="{ open: {{ $uso ? 'true' : 'false' }} }" class="mt-[24px] border border-xu-gray rounded-[4px] pl-[14px] pr-[13px] pt-[15px] pb-[8px]">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between text-[20px] leading-[normal] text-black cursor-pointer" :class="open && '[&_svg]:rotate-180'" :aria-expanded="open">
                        Usos
                        {!! $chevron !!}
                    </button>
                    <div x-show="open" x-collapse x-cloak>
                        <ul class="pt-[16px] pb-[8px] pl-[20px] flex flex-col gap-[16px]">
                            @foreach($usos as $u)
                                <li>
                                    <button type="button" wire:click="setUso({{ $u->id }})"
                                            class="text-left text-[16px] leading-[normal] text-black cursor-pointer hover:text-xu-blue {{ (int) $uso === $u->id ? 'font-semibold' : '' }}">
                                        {{ $u->title }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Las categorías que solo se cotizan (Protección, Izajes) no muestran el filtro de stock, como en el Figma --}}
            @if($mostrarStock)
            <label class="mt-[28px] self-start flex items-center gap-[21px] text-[20px] leading-[normal] text-black cursor-pointer">
                Con stock
                <input type="checkbox" wire:model.live="conStock" class="sr-only peer">
                <span class="relative w-[24px] h-[14px] rounded-full bg-xu-gray transition-colors peer-checked:bg-xu-deep peer-focus-visible:ring-2 peer-focus-visible:ring-xu-blue/40
                             after:absolute after:top-[2px] after:left-[2px] after:size-[10px] after:rounded-full after:bg-white after:transition-transform peer-checked:after:translate-x-[10px]"></span>
            </label>
            @endif

            @if($uso || $search || $conStock)
                <button type="button" wire:click="limpiar" class="mt-[24px] self-start text-[14px] text-xu-text underline hover:text-xu-blue cursor-pointer">Ver todos los productos</button>
            @endif
        </aside>

        {{-- Grilla --}}
        <div>
            @if($search !== '')
                <p class="mb-5 text-[15px] text-xu-text">{{ $products->total() }} resultado(s) para <strong class="text-black font-medium">“{{ $search }}”</strong></p>
            @endif

            <div wire:loading.class="opacity-50" class="transition-opacity">
                @if($products->isEmpty())
                    <p class="py-20 text-center text-[16px] text-xu-text">No hay productos para mostrar con estos filtros.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <div wire:key="prod-{{ $product->id }}">
                                <x-product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($products->hasPages())
                <div class="mt-12">
                    {{ $products->links('vendor.pagination.xurban') }}
                </div>
            @endif
        </div>
    </section>
</div>
