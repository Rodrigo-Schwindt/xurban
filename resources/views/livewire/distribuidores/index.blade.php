@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', [
        'titulo' => 'Distribuidores', 'contador' => $distribuidores->total(),
        'accion' => ['url' => route('admin.distribuidores.create'), 'label' => 'Nuevo distribuidor'],
    ])

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <form method="GET" action="{{ route('admin.distribuidores.index') }}" class="relative">
            <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, localidad o provincia…" class="f-input pl-9" aria-label="Buscar">
            <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-center w-20">Orden</th>
                    <th class="px-4 py-3 text-left">Distribuidor</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Contacto</th>
                    <th class="px-4 py-3 text-center w-24 hidden sm:table-cell">En mapa</th>
                    <th class="px-4 py-3 text-center w-24 hidden sm:table-cell">Visible</th>
                    <th class="px-4 py-3 text-center w-32">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($distribuidores as $d)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3 text-center font-mono text-slate-500">{{ $d->orden ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="block font-medium text-slate-800">{{ $d->nombre }}</span>
                        <span class="block text-xs text-slate-400 mt-0.5">{{ collect([$d->direccion, $d->localidad, $d->provincia])->filter()->implode(', ') }}</span>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-xs text-slate-500">
                        {{ $d->telefono }}@if($d->telefono && $d->email)<br>@endif{{ $d->email }}
                    </td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell" title="{{ $d->lat ? $d->lat . ', ' . $d->lng : 'Sin coordenadas' }}">{{ $d->lat && $d->lng ? '📍' : '—' }}</td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">{{ $d->visible ? '✅' : '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.distribuidores.edit', $d) }}" class="tbl-edit" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <button type="button" onclick="xuDelete('{{ route('admin.distribuidores.destroy', $d) }}', '¿Eliminar este distribuidor?')" class="tbl-del cursor-pointer" title="Eliminar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">No hay distribuidores{{ $search ? ' para esa búsqueda' : '' }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $distribuidores->links('vendor.pagination.admin') }}
</div>
@endsection
