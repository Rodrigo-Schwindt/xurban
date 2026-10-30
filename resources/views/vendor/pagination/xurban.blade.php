{{-- Paginación para componentes Livewire públicos (usa gotoPage del trait WithPagination) --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación" class="flex items-center justify-center gap-[6px] text-[15px]">
        @if ($paginator->onFirstPage())
            <span class="size-[38px] flex items-center justify-center rounded-[4px] border border-xu-line text-xu-gray" aria-hidden="true">‹</span>
        @else
            <button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="size-[38px] flex items-center justify-center rounded-[4px] border border-xu-line text-black hover:border-xu-blue cursor-pointer" aria-label="Anterior">‹</button>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-xu-text">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="size-[38px] flex items-center justify-center rounded-[4px] bg-xu-gradient text-white">{{ $page }}</span>
                    @else
                        <button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                                class="size-[38px] flex items-center justify-center rounded-[4px] border border-xu-line text-black hover:border-xu-blue cursor-pointer">{{ $page }}</button>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    class="size-[38px] flex items-center justify-center rounded-[4px] border border-xu-line text-black hover:border-xu-blue cursor-pointer" aria-label="Siguiente">›</button>
        @else
            <span class="size-[38px] flex items-center justify-center rounded-[4px] border border-xu-line text-xu-gray" aria-hidden="true">›</span>
        @endif
    </nav>
@endif
