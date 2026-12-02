@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', [
        'titulo' => 'Líneas de vida', 'contador' => $lineas->count(),
        'accion' => ['url' => route('admin.lineas-vida.create'), 'label' => 'Nueva línea de vida'],
    ])

    <p class="text-sm text-slate-500">Las marcadas como destacadas (⭐) aparecen en la home. Cada una tiene su página con formulario de consulta; los mensajes llegan a <a href="{{ route('admin.contacto-mensajes.index') }}" class="text-[#222969] hover:underline">Mensajes de contacto</a>.</p>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-center w-20">Orden</th>
                    <th class="px-4 py-3 text-left w-32">Imagen</th>
                    <th class="px-4 py-3 text-left">Título</th>
                    <th class="px-4 py-3 text-center w-24 hidden sm:table-cell">Visible</th>
                    <th class="px-4 py-3 text-center w-24" title="Aparece en la home">Destacada</th>
                    <th class="px-4 py-3 text-center w-32">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($lineas as $linea)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3 text-center font-mono text-slate-500">{{ $linea->orden ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if($linea->imagen)
                            <img src="{{ Storage::url($linea->imagen) }}" alt="" class="h-14 w-24 object-cover rounded-lg border border-slate-200">
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="block font-medium text-slate-800">{{ $linea->titulo }}</span>
                        @if($linea->subtitulo)<span class="block text-xs text-slate-400 mt-0.5">{{ $linea->subtitulo }}</span>@endif
                    </td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">{{ $linea->visible ? '✅' : '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <button type="button" onclick="toggleDestacado('{{ route('admin.lineas-vida.toggle-destacado', $linea) }}', this)" class="text-lg hover:scale-110 transition cursor-pointer" title="Destacar en la home">
                            {{ $linea->destacado ? '⭐' : '—' }}
                        </button>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.lineas-vida.edit', $linea) }}" class="tbl-edit" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <button type="button" onclick="xuDelete('{{ route('admin.lineas-vida.destroy', $linea) }}', '¿Eliminar esta línea de vida?')" class="tbl-del cursor-pointer" title="Eliminar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">Todavía no hay líneas de vida.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<script>
function toggleDestacado(url, btn) {
    fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    }).then(r => r.json()).then(d => { if (d.success) btn.textContent = d.destacado ? '⭐' : '—'; });
}
</script>
@endsection
