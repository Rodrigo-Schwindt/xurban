@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', [
        'titulo' => 'Certificados de calidad (por lote)', 'contador' => $certificados->total(),
        'accion' => ['url' => route('admin.certificados-lote.create'), 'label' => 'Cargar certificado'],
    ])
    <p class="text-sm text-slate-500">Los distribuidores los buscan en la zona privada por <b>código de producto + N° de lote</b>. También te sirven para responder las <a href="{{ route('admin.solicitudes-certificado.index') }}" class="text-[#222969] hover:underline">solicitudes de certificado</a> del público.</p>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <form method="GET" action="{{ route('admin.certificados-lote.index') }}" class="relative">
            <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por código o lote…" class="f-input pl-9" aria-label="Buscar">
            <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-left">Código</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Producto</th>
                    <th class="px-4 py-3 text-left">Lote</th>
                    <th class="px-4 py-3 text-left hidden sm:table-cell">Fecha</th>
                    <th class="px-4 py-3 text-center">Archivo</th>
                    <th class="px-4 py-3 text-center w-32">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($certificados as $c)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3 font-mono">{{ $c->codigo }}</td>
                    <td class="px-4 py-3 hidden md:table-cell">{{ $c->product?->title ?? '—' }}</td>
                    <td class="px-4 py-3 font-mono">{{ $c->lote }}</td>
                    <td class="px-4 py-3 hidden sm:table-cell">{{ $c->fecha?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-center"><a href="{{ Storage::url($c->archivo) }}" target="_blank" class="text-[#222969] hover:underline text-xs">Ver</a></td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.certificados-lote.edit', $c) }}" class="tbl-edit" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <button type="button" onclick="xuDelete('{{ route('admin.certificados-lote.destroy', $c) }}', '¿Eliminar este certificado?')" class="tbl-del cursor-pointer" title="Eliminar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">No hay certificados cargados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $certificados->links('vendor.pagination.admin') }}
</div>
@endsection
