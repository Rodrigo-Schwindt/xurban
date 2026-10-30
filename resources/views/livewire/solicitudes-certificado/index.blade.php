@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', ['titulo' => 'Solicitudes de certificado', 'contador' => $solicitudes->total()])

    <form method="GET" action="{{ route('admin.solicitudes-certificado.index') }}" class="bg-white border border-slate-100 rounded-xl shadow-sm p-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, email, lote o remito…" class="f-input pl-9" aria-label="Buscar">
            <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <select name="estado" class="f-select sm:!w-48" onchange="this.form.submit()" aria-label="Estado">
            <option value="">Todos los estados</option>
            @foreach(\App\Models\SolicitudCertificado::ESTADOS as $clave => $label)
                <option value="{{ $clave }}" @selected($estado === $clave)>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-left">Fecha</th>
                    <th class="px-4 py-3 text-left">Solicitante</th>
                    <th class="px-4 py-3 text-left">N° lote</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Remito</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-center w-28">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($solicitudes as $s)
                @php $color = ['pendiente' => 'bg-amber-50 text-amber-700', 'respondida' => 'bg-green-50 text-green-700', 'archivada' => 'bg-slate-100 text-slate-500'][$s->estado] ?? ''; @endphp
                <tr class="hover:bg-slate-50/60 transition {{ $s->estado === 'pendiente' ? 'font-medium' : '' }}">
                    <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $s->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <span class="block text-slate-800">{{ $s->nombre }}</span>
                        <span class="block text-xs text-slate-400">{{ $s->email }}</span>
                    </td>
                    <td class="px-4 py-3 font-mono">{{ $s->lote }}</td>
                    <td class="px-4 py-3 font-mono hidden md:table-cell">{{ $s->remito ?: '—' }}</td>
                    <td class="px-4 py-3 text-center"><span class="text-xs px-2 py-1 rounded-full {{ $color }}">{{ \App\Models\SolicitudCertificado::ESTADOS[$s->estado] ?? $s->estado }}</span></td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.solicitudes-certificado.show', $s) }}" class="tbl-edit" title="Ver">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <button type="button" onclick="xuDelete('{{ route('admin.solicitudes-certificado.destroy', $s) }}', '¿Eliminar esta solicitud?')" class="tbl-del cursor-pointer" title="Eliminar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">No hay solicitudes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $solicitudes->links('vendor.pagination.admin') }}
</div>
@endsection
