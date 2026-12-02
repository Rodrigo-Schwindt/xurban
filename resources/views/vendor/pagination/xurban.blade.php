{{--
    Paginación para componentes Livewire públicos (usa gotoPage del trait WithPagination).
    $scrollTo (opcional): selector al que se scrollea al cambiar de página; por defecto, arriba de todo.
--}}
@php
    $scrollJs = isset($scrollTo)
        ? "document.querySelector('{$scrollTo}')?.scrollIntoView({ behavior: 'smooth', block: 'start' })"
        : "window.scrollTo({ top: 0, behavior: 'smooth' })";
    $pageName = $paginator->getPageName();
    $base = 'h-[40px] min-w-[40px] px-[10px] flex items-center justify-center gap-[6px] rounded-[4px] text-[15px] leading-none transition-colors';
    $activo = 'border border-xu-line text-[#202020] hover:border-xu-blue hover:text-xu-blue cursor-pointer';
    $inactivo = 'border border-xu-line text-xu-gray opacity-50 cursor-not-allowed';
    $flechaIzq = '<svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>';
    $flechaDer = '<svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>';
@endphp
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación" class="flex flex-col items-center gap-[14px]">
        <div class="flex flex-wrap items-center justify-center gap-[8px]">
            @if ($paginator->onFirstPage())
                <span class="{{ $base }} {{ $inactivo }}" aria-hidden="true">{!! $flechaIzq !!}<span class="hidden sm:inline">Anterior</span></span>
            @else
                <button type="button" wire:click="previousPage('{{ $pageName }}')" wire:loading.attr="disabled" x-on:click="{{ $scrollJs }}"
                        class="{{ $base }} {{ $activo }}" aria-label="Página anterior">{!! $flechaIzq !!}<span class="hidden sm:inline">Anterior</span></button>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="h-[40px] min-w-[24px] flex items-end justify-center pb-[10px] text-xu-text" aria-hidden="true">…</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="{{ $base }} bg-xu-gradient text-white font-semibold">{{ $page }}</span>
                        @else
                            <button type="button" wire:click="gotoPage({{ $page }}, '{{ $pageName }}')" wire:loading.attr="disabled" x-on:click="{{ $scrollJs }}"
                                    class="{{ $base }} {{ $activo }}" aria-label="Ir a la página {{ $page }}">{{ $page }}</button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage('{{ $pageName }}')" wire:loading.attr="disabled" x-on:click="{{ $scrollJs }}"
                        class="{{ $base }} {{ $activo }}" aria-label="Página siguiente"><span class="hidden sm:inline">Siguiente</span>{!! $flechaDer !!}</button>
            @else
                <span class="{{ $base }} {{ $inactivo }}" aria-hidden="true"><span class="hidden sm:inline">Siguiente</span>{!! $flechaDer !!}</span>
            @endif
        </div>

        @if ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
            <p class="text-[14px] text-xu-text">
                Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} de {{ $paginator->total() }}
            </p>
        @endif
    </nav>
@endif
