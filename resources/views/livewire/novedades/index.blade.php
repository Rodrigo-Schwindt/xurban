@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">

    <div id="alert-success" class="hidden alert-success"></div>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-xl font-semibold text-slate-800">Novedades <span class="text-slate-400 font-normal text-base" id="total-count">({{ $novedades->total() }})</span></h2>
        <a href="{{ route('novedades.create') }}" class="btn btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Nueva Novedad
        </a>
    </div>

    {{-- Search --}}
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <div class="relative">
            <input type="text" id="search-input" value="{{ $search }}" placeholder="Buscar por título…" class="f-input pl-9">
            <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <p class="text-xs text-slate-400 text-center" id="pagination-info">
        Página {{ $novedades->currentPage() }} de {{ $novedades->lastPage() }} · {{ $novedades->firstItem() }}–{{ $novedades->lastItem() }} de {{ $novedades->total() }}
    </p>

    <div id="ajax-wrapper">
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm text-slate-700">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3 text-center w-20">Orden</th>
                        <th class="px-4 py-3 text-left">Título</th>
                        <th class="px-4 py-3 text-center w-20 hidden sm:table-cell">Imagen</th>
                        <th class="px-4 py-3 text-center w-24 hidden sm:table-cell">Dest.</th>
                        <th class="px-4 py-3 text-center w-28">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($novedades as $nov)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="px-4 py-3 text-center font-mono text-slate-500 uppercase">{{ $nov->orden }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $nov->title }}</td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            @if($nov->image)
                                <img src="{{ Storage::url($nov->image) }}" alt="{{ $nov->title }}" class="h-9 w-9 object-cover rounded-lg mx-auto border border-slate-200">
                            @else
                                <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            <button data-id="{{ $nov->id }}" class="btn-toggle-destacado text-lg hover:scale-110 transition cursor-pointer">
                                {{ $nov->destacado ? '⭐' : '—' }}
                            </button>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('novedades.edit', $nov->id) }}" class="tbl-edit" title="Editar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <button data-id="{{ $nov->id }}" class="btn-delete tbl-del cursor-pointer" title="Eliminar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($novedades->count() === 0)
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400 text-sm italic">No hay novedades disponibles.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="pt-4 flex justify-center">
            @if($novedades->lastPage() > 1)
            @php
                $cur = $novedades->currentPage();
                $last = $novedades->lastPage();
                $start = max(1, $cur - 2);
                $end = min($last, $cur + 2);
            @endphp
            <div class="flex items-center gap-1.5">
                {{-- Anterior --}}
                @if($cur > 1)
                <a href="#" data-page="{{ $cur - 1 }}" aria-label="Anterior"
                   class="ajax-page inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#222969] hover:text-[#222969] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                @else
                <span class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </span>
                @endif

                @if($start > 1)
                <a href="#" data-page="1" class="ajax-page inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors">1</a>
                <span class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">…</span>
                @endif

                @for($i = $start; $i <= $end; $i++)
                    @if($i == $cur)
                    <span aria-current="page" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg bg-[#222969] text-white text-sm font-semibold select-none">{{ $i }}</span>
                    @else
                    <a href="#" data-page="{{ $i }}" class="ajax-page inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors">{{ $i }}</a>
                    @endif
                @endfor

                @if($end < $last)
                <span class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">…</span>
                <a href="#" data-page="{{ $last }}" class="ajax-page inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors">{{ $last }}</a>
                @endif

                {{-- Siguiente --}}
                @if($cur < $last)
                <a href="#" data-page="{{ $cur + 1 }}" aria-label="Siguiente"
                   class="ajax-page inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#222969] hover:text-[#222969] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                @else
                <span class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
                @endif
            </div>
            @endif
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const searchInput      = document.getElementById("search-input");
    const alertBox         = document.getElementById("alert-success");
    let currentPage = {{ $novedades->currentPage() }};

    if (searchInput) searchInput.addEventListener("input", () => { currentPage = 1; loadTable(1); });

    document.addEventListener("click", (e) => {
        const pageLink = e.target.closest(".ajax-page");
        if (pageLink) { e.preventDefault(); currentPage = parseInt(pageLink.dataset.page); loadTable(currentPage); }

        const del = e.target.closest(".btn-delete");
        if (del && confirm("¿Eliminar novedad?")) deleteNovedad(del.dataset.id);

        const btn = e.target.closest(".btn-toggle-destacado");
        if (btn) toggleDestacado(btn.dataset.id);
    });

    function loadTable(page = 1) {
        const search = searchInput ? searchInput.value : "";
        fetch(`{{ route('novedades.index') }}?page=${page}&search=${encodeURIComponent(search)}`, { headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then(r => r.json())
        .then(data => {
            if (data.html) {
                document.getElementById("ajax-wrapper").innerHTML = data.html;
                const tc = document.getElementById("total-count"); if (tc) tc.innerText = `(${data.total || 0})`;
                const info = document.getElementById("pagination-info");
                if (info) info.innerText = data.total > 0 ? `Página ${page} de ${data.pages} · ${data.from || 0}–${data.to || 0} de ${data.total}` : "Sin resultados";
            }
        })
        .catch(console.error);
    }

    function deleteNovedad(id) {
        const row = document.querySelector(`.btn-delete[data-id="${id}"]`)?.closest('tr');
        if (row) row.style.opacity = '0.5';
        fetch(`{{ url('/admin/novedades') }}/${id}`, { method: "DELETE", headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}", "X-Requested-With": "XMLHttpRequest" } })
        .then(r => r.json())
        .then(data => {
            if (data.success) { showSuccess(data.success); if (row) row.remove(); loadTable(currentPage); }
            else { if (row) row.style.opacity = '1'; }
        })
        .catch(() => { if (row) row.style.opacity = '1'; });
    }

    function toggleDestacado(id) {
        fetch(`{{ url('/admin/novedades') }}/${id}/destacado`, { method: "POST", headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}", "X-Requested-With": "XMLHttpRequest" } })
        .then(r => r.json())
        .then(data => { if (data.success) { showSuccess(data.success); loadTable(currentPage); } })
        .catch(console.error);
    }

    function showSuccess(msg) {
        if (!alertBox) return;
        alertBox.innerText = msg; alertBox.classList.remove("hidden");
        setTimeout(() => alertBox.classList.add("hidden"), 2500);
    }
});
</script>
@endsection
