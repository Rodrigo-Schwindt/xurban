@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginación"
         class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

        {{-- Resumen --}}
        <p class="text-sm text-slate-500">
            Mostrando
            <span class="font-medium text-slate-700">{{ $paginator->firstItem() ?? 0 }}</span>
            –
            <span class="font-medium text-slate-700">{{ $paginator->lastItem() ?? 0 }}</span>
            de
            <span class="font-medium text-slate-700">{{ $paginator->total() }}</span>
        </p>

        {{-- Controles --}}
        <div class="flex items-center gap-1.5">
            {{-- Anterior --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Anterior"
                   class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#CC0000] hover:text-[#CC0000] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
            @endif

            {{-- Números --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg bg-[#CC0000] text-white text-sm font-semibold select-none">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#CC0000] hover:text-[#CC0000] transition-colors">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Siguiente --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Siguiente"
                   class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#CC0000] hover:text-[#CC0000] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
