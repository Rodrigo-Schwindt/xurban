@if($sliders->hasPages())
    <nav class="pagination flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-5 border-t border-slate-100" aria-label="Paginación">

        {{-- Resumen --}}
        <p class="text-sm text-slate-500">
            Mostrando
            <span class="font-medium text-slate-700">{{ $sliders->firstItem() ?? 0 }}</span>
            –
            <span class="font-medium text-slate-700">{{ $sliders->lastItem() ?? 0 }}</span>
            de
            <span class="font-medium text-slate-700">{{ $sliders->total() }}</span>
        </p>

        {{-- Controles --}}
        <div class="flex items-center gap-1.5">
            {{-- Anterior --}}
            @if ($sliders->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </span>
            @else
                <a href="{{ $sliders->previousPageUrl() }}" rel="prev" aria-label="Anterior"
                   class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#222969] hover:text-[#222969] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
            @endif

            {{-- Números (rango compacto) --}}
            @if ($sliders->currentPage() > 3)
                <a href="{{ $sliders->url(1) }}" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors">1</a>
                <span class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">…</span>
            @endif

            @foreach ($sliders->getUrlRange(max(1, $sliders->currentPage() - 2), min($sliders->lastPage(), $sliders->currentPage() + 2)) as $page => $url)
                @if ($page == $sliders->currentPage())
                    <span aria-current="page" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg bg-[#222969] text-white text-sm font-semibold select-none">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors">{{ $page }}</a>
                @endif
            @endforeach

            @if ($sliders->currentPage() < $sliders->lastPage() - 2)
                <span class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">…</span>
                <a href="{{ $sliders->url($sliders->lastPage()) }}" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors">{{ $sliders->lastPage() }}</a>
            @endif

            {{-- Siguiente --}}
            @if ($sliders->hasMorePages())
                <a href="{{ $sliders->nextPageUrl() }}" rel="next" aria-label="Siguiente"
                   class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#222969] hover:text-[#222969] transition-colors">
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
