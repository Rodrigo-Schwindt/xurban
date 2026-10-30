{{-- Sidebar "Categorías" del blog. $activa = id de la categoría filtrada (o null). $enlaces = usar links en vez de wire:click --}}
@if($categories->isNotEmpty())
    <div x-data="{ open: true }">
        <button type="button" @click="open = !open" class="w-full flex items-center justify-between pb-[10px] border-b border-xu-line text-[20px] font-semibold text-black cursor-pointer" :aria-expanded="open">
            Categorías
            <svg class="w-[16px] h-[16px] text-xu-text transition-transform" :class="open || 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 15l6-6 6 6"/></svg>
        </button>
        <ul x-show="open" x-collapse class="mt-[8px] flex flex-col gap-[8px]">
            @foreach($categories as $cat)
                @php $esActiva = (int) ($activa ?? 0) === $cat->id; @endphp
                <li>
                    @if($enlaces ?? false)
                        <a wire:navigate href="{{ route('novedades.public', ['category' => $cat->id]) }}"
                           class="flex items-stretch h-[42px] rounded-[4px] overflow-hidden bg-[#f5f5f5] hover:bg-[#ececec]">
                    @else
                        <button type="button" wire:click="setCategory({{ $cat->id }})"
                                class="w-full flex items-stretch h-[42px] rounded-[4px] overflow-hidden cursor-pointer {{ $esActiva ? 'bg-xu-blue/10 ring-1 ring-xu-blue' : 'bg-[#f5f5f5] hover:bg-[#ececec]' }}">
                    @endif
                        <span class="flex-1 flex items-center px-[10px] text-[15px] text-black text-left">{{ $cat->title }}</span>
                        <span class="w-[42px] flex items-center justify-center bg-xu-gradient text-white text-[14px]">{{ $cat->novedades_count }}</span>
                    @if($enlaces ?? false)
                        </a>
                    @else
                        </button>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
