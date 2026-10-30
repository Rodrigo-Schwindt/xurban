{{-- Subcategorías del sidebar público (recursivo) --}}
@foreach($items as $item)
    @php $tieneHijos = $item->childrenRecursive->isNotEmpty(); @endphp
    <li x-data="{ open: {{ in_array($item->id, $openCategoryIds, true) ? 'true' : 'false' }} }">
        <div class="flex items-center justify-between gap-2">
            <button type="button" wire:click="setCategory({{ $item->id }})" @click="open = true"
                    class="text-left text-[16px] leading-[normal] text-black cursor-pointer hover:text-xu-blue {{ (int) $category === $item->id ? 'font-semibold' : '' }}">
                {{ $item->title }}
            </button>
            @if($tieneHijos)
                <button type="button" @click="open = !open" class="py-1 cursor-pointer" :class="open && '[&_svg]:rotate-180'" aria-label="Ver subcategorías de {{ $item->title }}">
                    <svg class="w-[10px] h-[5px] transition-transform" viewBox="0 0 12 6" fill="none"><path d="M1 .5l5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            @endif
        </div>
        @if($tieneHijos)
            <div x-show="open" x-collapse x-cloak>
                <ul class="pt-[16.25px] pl-[16px] flex flex-col gap-[16px]">
                    @include('livewire.vistas.productos.partials.arbol-sidebar', ['items' => $item->childrenRecursive, 'nivel' => $nivel + 1])
                </ul>
            </div>
        @endif
    </li>
@endforeach
