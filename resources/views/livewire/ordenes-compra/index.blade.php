@extends('layouts.admin')
@section('content')
@php $colores = ['pendiente' => 'bg-amber-50 text-amber-700', 'procesada' => 'bg-green-50 text-green-700', 'rechazada' => 'bg-red-50 text-red-600']; @endphp
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', ['titulo' => 'Órdenes de compra', 'contador' => $ordenes->total()])
    <p class="text-sm text-slate-500">Archivos que suben los distribuidores con "Subir orden de compra" en la zona privada.</p>

    <form method="GET" action="{{ route('admin.ordenes-compra.index') }}" class="flex gap-3">
        <select name="estado" class="f-select !w-56" onchange="this.form.submit()" aria-label="Estado">
            <option value="">Todos los estados</option>
            @foreach(\App\Models\OrdenCompra::ESTADOS as $clave => $label)
                <option value="{{ $clave }}" @selected($estado === $clave)>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-left">Fecha</th>
                    <th class="px-4 py-3 text-left">Distribuidor</th>
                    <th class="px-4 py-3 text-left">Archivo / comentario</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-center w-16"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($ordenes as $o)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $o->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">
                        @if($o->cliente)
                            <a href="{{ route('clientes.edit', $o->cliente) }}" class="text-slate-800 hover:underline">{{ $o->cliente->nombre }}</a>
                            <span class="block text-xs text-slate-400">{{ $o->cliente->email }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ Storage::url($o->archivo_path) }}" target="_blank" class="text-[#222969] hover:underline">{{ $o->archivo_nombre ?: 'Ver archivo' }}</a>
                        @if($o->comentario)<p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $o->comentario }}</p>@endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <form method="POST" action="{{ route('admin.ordenes-compra.estado', $o) }}">
                            @csrf @method('PATCH')
                            <select name="estado" onchange="this.form.submit()" class="text-xs px-2 py-1 rounded-full border-0 {{ $colores[$o->estado] ?? '' }}" aria-label="Estado">
                                @foreach(\App\Models\OrdenCompra::ESTADOS as $clave => $label)
                                    <option value="{{ $clave }}" @selected($o->estado === $clave)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <button type="button" onclick="xuDelete('{{ route('admin.ordenes-compra.destroy', $o) }}', '¿Eliminar esta orden de compra?')" class="tbl-del cursor-pointer" title="Eliminar">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400 text-sm">No hay órdenes de compra.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $ordenes->links('vendor.pagination.admin') }}
</div>
@endsection
