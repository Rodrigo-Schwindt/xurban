{{-- Sidebar "Categorías" del blog. $activa = id de la categoría filtrada (o null). $enlaces = usar links en vez de wire:click --}}
@if($categories->isNotEmpty())
    <div x-data="{ open: true }">
        <button type="button" @click="open = !open" class="w-full flex items-center justify-between pb-[12px] border-b border-xu-line text-[20px] leading-[1.2] font-semibold text-[#171717] cursor-pointer" :aria-expanded="open">
            Categorías
            <svg class="w-[24px] h-[24px] -my-1 text-xu-text transition-transform" :class="open || 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 15l6-6 6 6"/></svg>
        </button>
        <ul x-show="open" x-collapse class="mt-[8px] flex flex-col gap-[8px]">
            @foreach($categories as $cat)
                @php $esActiva = (int) ($activa ?? 0) === $cat->id; @endphp
                <li>
                    @if($enlaces ?? false)
                        <a wire:navigate href="{{ route('novedades.public', ['category' => $cat->id]) }}"
                           class="flex items-stretch h-[50px] rounded-[10px] overflow-hidden bg-[rgba(245,245,245,0.5)] hover:bg-[#ececec]">
                    @else
                        <button type="button" wire:click="setCategory({{ $cat->id }})"
                                class="w-full flex items-stretch h-[50px] rounded-[10px] overflow-hidden cursor-pointer {{ $esActiva ? 'bg-xu-blue/10 ring-1 ring-xu-blue' : 'bg-[rgba(245,245,245,0.5)] hover:bg-[#ececec]' }}">
                    @endif
                        <span class="flex-1 flex items-center px-[16px] text-[16px] leading-[1.5] text-[#323232] text-left">{{ $cat->title }}</span>
                        <span class="w-[50px] flex items-center justify-center bg-xu-gradient text-white text-[16px]">{{ $cat->novedades_count }}</span>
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
