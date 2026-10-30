@php($pageName = $paginator->getPageName())

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación" class="flex items-center justify-center">
        {{-- Mobile: solo Anterior / Siguiente --}}
        <div class="flex w-full items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center gap-1 h-[40px] px-4 rounded-[6px] border border-[#E5E5E5] text-[#BBB] text-[14px] cursor-default select-none">
                    Anterior
                </span>
            @else
                <button type="button" wire:click="previousPage('{{ $pageName }}')" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-1 h-[40px] px-4 rounded-[6px] border border-[#DDDDE0] text-[#202020] text-[14px] hover:border-[#F00] hover:text-[#F00] transition-colors">
                    Anterior
                </button>
            @endif

            <span class="text-[#777] text-[13px]">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage('{{ $pageName }}')" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-1 h-[40px] px-4 rounded-[6px] border border-[#DDDDE0] text-[#202020] text-[14px] hover:border-[#F00] hover:text-[#F00] transition-colors">
                    Siguiente
                </button>
            @else
                <span class="inline-flex items-center gap-1 h-[40px] px-4 rounded-[6px] border border-[#E5E5E5] text-[#BBB] text-[14px] cursor-default select-none">
                    Siguiente
                </span>
            @endif
        </div>

        {{-- Desktop: Anterior + números + Siguiente --}}
        <div class="hidden sm:flex items-center gap-2">
            {{-- Anterior --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center justify-center h-[40px] w-[40px] rounded-[6px] border border-[#E5E5E5] text-[#CCC] cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </span>
            @else
                <button type="button" wire:click="previousPage('{{ $pageName }}')" wire:loading.attr="disabled" rel="prev" aria-label="Anterior"
                        class="inline-flex items-center justify-center h-[40px] w-[40px] rounded-[6px] border border-[#DDDDE0] text-[#202020] hover:border-[#F00] hover:text-[#F00] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
            @endif

            {{-- Números --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex items-center justify-center h-[40px] min-w-[40px] px-1 text-[#999] select-none">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center h-[40px] min-w-[40px] px-3 rounded-[6px] bg-[#F00] text-white text-[14px] font-medium select-none">{{ $page }}</span>
                        @else
                            <button type="button" wire:click="gotoPage({{ $page }}, '{{ $pageName }}')" wire:loading.attr="disabled"
                                    class="inline-flex items-center justify-center h-[40px] min-w-[40px] px-3 rounded-[6px] border border-[#DDDDE0] text-[#202020] text-[14px] hover:border-[#F00] hover:text-[#F00] transition-colors">{{ $page }}</button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Siguiente --}}
            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage('{{ $pageName }}')" wire:loading.attr="disabled" rel="next" aria-label="Siguiente"
                        class="inline-flex items-center justify-center h-[40px] w-[40px] rounded-[6px] border border-[#DDDDE0] text-[#202020] hover:border-[#F00] hover:text-[#F00] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            @else
                <span aria-disabled="true" class="inline-flex items-center justify-center h-[40px] w-[40px] rounded-[6px] border border-[#E5E5E5] text-[#CCC] cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
