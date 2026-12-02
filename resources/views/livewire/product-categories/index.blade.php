@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">

    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif
    <div id="alert-success" class="hidden alert-success"></div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-xl font-semibold text-slate-800">Categorías de Productos <span class="text-slate-400 font-normal text-base">({{ $categoryRows->count() }})</span></h2>
        <a href="{{ route('product-categories.create') }}" class="btn btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Nueva Categoría
        </a>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <form method="GET" action="{{ route('product-categories.index') }}">
            <div class="relative">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por título…" class="f-input pl-9">
                <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            @if($search !== '')
            <p class="f-hint mt-2">Mostrando coincidencias con su categoría padre para dar contexto. <a href="{{ route('product-categories.index') }}" class="text-[#222969] hover:underline">Ver árbol completo</a></p>
            @endif
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-center w-20">Orden</th>
                    <th class="px-4 py-3 text-center w-16 hidden sm:table-cell">Img</th>
                    <th class="px-4 py-3 text-left">Título</th>
                    <th class="px-4 py-3 text-center w-24 hidden lg:table-cell">Cotiz.</th>
                    <th class="px-4 py-3 text-center w-24 hidden sm:table-cell">Visible</th>
                    <th class="px-4 py-3 text-center w-24" title="Aparece en la grilla de categorías de la home">Destacada</th>
                    <th class="px-4 py-3 text-center w-32">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($categoryRows as $cat)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3 text-center font-mono text-slate-500">{{ $cat->orden ?? '—' }}</td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">
                        @if($cat->image)
                        <img src="{{ Storage::url($cat->image) }}" alt="{{ $cat->title }}" class="h-9 w-9 object-contain rounded-lg mx-auto border border-slate-200 bg-white">
                        @else
                        <div class="h-9 w-9 rounded-lg mx-auto bg-slate-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        @endif
                    </td>
                    <td class="px-4 py-3" style="padding-left: {{ 16 + $cat->depth * 20 }}px">
                        <span class="block {{ $cat->depth === 0 ? 'font-semibold text-slate-800' : 'font-medium text-slate-700' }}">{{ $cat->title }}</span>
                        @if($cat->parent)
                        <span class="block text-xs text-slate-400 mt-0.5">{{ $cat->parent->fullPath() }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center hidden lg:table-cell">{{ $cat->solicitar_cotizacion ? 'Si' : '—' }}</td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">{{ $cat->visible ? '✅' : '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <button type="button" onclick="toggleDestacado({{ $cat->id }}, this)" class="text-lg hover:scale-110 transition cursor-pointer" title="Destacar en la home">
                            {{ $cat->destacado ? '⭐' : '—' }}
                        </button>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('product-categories.edit', $cat->id) }}" class="tbl-edit" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <button onclick="deleteCategory({{ $cat->id }})" class="tbl-del cursor-pointer" title="Eliminar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7"class="px-4 py-10 text-center text-slate-400 text-sm">No hay categorías.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<script>
function toggleDestacado(id, btn) {
    fetch('/admin/product-categories/' + id + '/destacado', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    }).then(r => r.json()).then(d => { if (d.success) btn.textContent = d.destacado ? '⭐' : '—'; });
}
function deleteCategory(id) {
    if (!confirm('¿Eliminar esta categoría?')) return;
    fetch('/admin/product-categories/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    }).then(r => r.json()).then(d => { if (d.success) window.location.reload(); });
}
</script>
@endsection
