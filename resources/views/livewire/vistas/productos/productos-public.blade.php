<div>
    @php
        $migas = [];
        foreach (array_reverse($openCategoryIds) as $cid) {
            $c = $cid === $selectedCategory?->id ? $selectedCategory : \App\Models\ProductCategory::find($cid);
            $migas[] = ['label' => $c->title, 'href' => route('productos.public', ['category' => $c->id])];
        }
        if (! $migas) $migas[] = ['label' => 'Productos'];
    @endphp
    <x-breadcrumb :items="$migas" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px] pb-[100px] grid grid-cols-1 lg:grid-cols-[288px_1fr] gap-6"
             x-data="{ filtros: false }">
        <h1 class="sr-only">{{ $titulo }}</h1>

        {{-- Botón de filtros en mobile --}}
        <button type="button" @click="filtros = !filtros" class="lg:hidden flex items-center justify-between h-[46px] px-4 border border-xu-gray rounded-[4px] text-[16px]">
            <span>{{ $selectedCategory?->title ?? 'Categorías y usos' }}</span>
            <svg class="w-4 h-4 transition-transform" :class="filtros && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
        </button>

        {{-- Sidebar --}}
        <aside class="flex flex-col gap-[16px]" :class="filtros ? '' : 'max-lg:hidden'">
            <nav aria-label="Categorías" class="border border-xu-line rounded-[4px] px-[15px] py-[12px]">
                @foreach($categoryTree as $root)
                    @php $abierta = in_array($root->id, $openCategoryIds, true); @endphp
                    <div x-data="{ open: {{ $abierta ? 'true' : 'false' }} }" wire:key="root-{{ $root->id }}-{{ $category ?? 'all' }}">
                        <div class="flex items-center justify-between gap-2 py-[6px]">
                            <button type="button" wire:click="setCategory({{ $root->id }})" @click="open = true"
                                    class="text-left text-[16px] cursor-pointer hover:text-xu-blue {{ (int) $category === $root->id ? 'font-semibold text-xu-blue' : 'text-black' }}">
                                {{ $root->title }}
                            </button>
                            @if($root->childrenRecursive->isNotEmpty())
                                <button type="button" @click="open = !open" class="p-1 cursor-pointer" :aria-expanded="open" aria-label="Ver subcategorías de {{ $root->title }}">
                                    <svg class="w-[16px] h-[16px] transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                                </button>
                            @endif
                        </div>
                        @if($root->childrenRecursive->isNotEmpty())
                            <ul x-show="open" x-collapse x-cloak class="pl-[12px] pb-[6px] flex flex-col gap-[2px]">
                                @include('livewire.vistas.productos.partials.arbol-sidebar', ['items' => $root->childrenRecursive, 'nivel' => 0])
                            </ul>
                        @endif
                    </div>
                @endforeach
            </nav>

            @if($usos->isNotEmpty())
                <div x-data="{ open: {{ $uso ? 'true' : 'false' }} }" class="border border-xu-line rounded-[4px] px-[15px] py-[12px]">
                    <button type="button" @click="open = !open" class="w-full flex items-center justify-between py-[6px] text-[16px] text-black cursor-pointer" :aria-expanded="open">
                        Usos
                        <svg class="w-[16px] h-[16px] transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <ul x-show="open" x-collapse x-cloak class="pl-[12px] pb-[6px] flex flex-col gap-[2px]">
                        @foreach($usos as $u)
                            <li>
                                <button type="button" wire:click="setUso({{ $u->id }})"
                                        class="w-full text-left py-[4px] text-[14px] cursor-pointer hover:text-xu-blue {{ (int) $uso === $u->id ? 'font-semibold text-xu-blue' : 'text-black' }}">
                                    {{ $u->title }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($category || $uso || $search)
                <button type="button" wire:click="limpiar" class="self-start text-[14px] text-xu-text underline hover:text-xu-blue cursor-pointer">Ver todos los productos</button>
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
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-[29px]">
                        @foreach($products as $product)
                            <div wire:key="prod-{{ $product->id }}">
                                <x-product-card :product="$product" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mt-12">
                {{ $products->links('vendor.pagination.xurban') }}
            </div>
        </div>
    </section>
</div>
