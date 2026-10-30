@extends('layouts.admin')
@section('content')
@php
    $money = fn ($v) => '$' . number_format((float) $v, 2, ',', '.');
    $colores = ['pendiente_pago' => 'bg-amber-50 text-amber-700', 'pagada' => 'bg-green-50 text-green-700', 'en_preparacion' => 'bg-blue-50 text-blue-700',
                'enviada' => 'bg-indigo-50 text-indigo-700', 'entregada' => 'bg-slate-100 text-slate-600', 'cancelada' => 'bg-red-50 text-red-600'];
@endphp
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', ['titulo' => 'Ventas de la tienda', 'contador' => $ventas->total()])

    <form method="GET" action="{{ route('admin.ventas.index') }}" class="bg-white border border-slate-100 rounded-xl shadow-sm p-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por N°, nombre o email…" class="f-input pl-9" aria-label="Buscar">
            <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <select name="estado" class="f-select sm:!w-56" onchange="this.form.submit()" aria-label="Estado">
            <option value="">Todos los estados</option>
            @foreach(\App\Models\Venta::ESTADOS as $clave => $label)
                <option value="{{ $clave }}" @selected($estado === $clave)>{{ $label }}</option>
            @endforeach
        </select>
    </form>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-left">N° / Fecha</th>
                    <th class="px-4 py-3 text-left">Comprador</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Envío / Pago</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-center w-20"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($ventas as $v)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3">
                        <span class="block font-mono font-medium text-slate-800">{{ $v->numero }}</span>
                        <span class="block text-xs text-slate-400">{{ $v->created_at->format('d/m/Y H:i') }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="block text-slate-800">{{ $v->nombre }}</span>
                        <span class="block text-xs text-slate-400">{{ $v->email }}</span>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell text-xs text-slate-500">{{ $v->envio_detalle }}<br>{{ $v->forma_pago_label }}</td>
                    <td class="px-4 py-3 text-right font-medium whitespace-nowrap">{{ $money($v->total) }}</td>
                    <td class="px-4 py-3 text-center"><span class="text-xs px-2 py-1 rounded-full {{ $colores[$v->estado] ?? '' }}">{{ $v->estado_label }}</span></td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('admin.ventas.show', $v) }}" class="tbl-edit" title="Ver">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">Todavía no hay ventas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $ventas->links('vendor.pagination.admin') }}
</div>
@endsection
