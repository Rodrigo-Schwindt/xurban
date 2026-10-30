{{-- Subcategorías del sidebar público (recursivo) --}}
@foreach($items as $item)
    @php $tieneHijos = $item->childrenRecursive->isNotEmpty(); @endphp
    <li x-data="{ open: {{ in_array($item->id, $openCategoryIds, true) ? 'true' : 'false' }} }">
        <div class="flex items-center justify-between gap-2">
            <button type="button" wire:click="setCategory({{ $item->id }})" @click="open = true"
                    class="text-left py-[4px] text-[14px] leading-[17px] cursor-pointer hover:text-xu-blue {{ (int) $category === $item->id ? 'font-semibold text-black' : 'text-black' }}"
                    style="padding-left: {{ $nivel * 12 }}px">
                {{ $item->title }}
            </button>
            @if($tieneHijos)
                <button type="button" @click="open = !open" class="p-1 cursor-pointer" aria-label="Ver subcategorías de {{ $item->title }}">
                    <svg class="w-[14px] h-[14px] transition-transform" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                </button>
            @endif
        </div>
        @if($tieneHijos)
            <ul x-show="open" x-collapse x-cloak class="flex flex-col gap-[2px]">
                @include('livewire.vistas.productos.partials.arbol-sidebar', ['items' => $item->childrenRecursive, 'nivel' => $nivel + 1])
            </ul>
        @endif
    </li>
@endforeach
