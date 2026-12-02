@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', ['titulo' => 'Compradores tienda online', 'contador' => $total])

    <p class="text-sm text-slate-500">
        Personas que crearon su cuenta desde el ícono de usuario del sitio para comprar en la tienda online. <b>No necesitan aprobación</b>: pueden comprar apenas se registran.
        Los distribuidores (zona privada) están en <a href="{{ route('clientes.index') }}" class="text-[#222969] underline">Cuentas de distribuidores</a>.
    </p>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <form method="GET" action="{{ route('admin.compradores.index') }}" class="flex gap-3">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, email, celular, CUIT o localidad…" class="f-input pl-9" aria-label="Buscar compradores">
                <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
            @if($search !== '')
                <a href="{{ route('admin.compradores.index') }}" class="btn btn-ghost">Limpiar</a>
            @endif
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-left">Comprador</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Celular</th>
                    <th class="px-4 py-3 text-left hidden lg:table-cell">Localidad</th>
                    <th class="px-4 py-3 text-center">Compras</th>
                    <th class="px-4 py-3 text-right hidden sm:table-cell">Total pagado</th>
                    <th class="px-4 py-3 text-left hidden lg:table-cell">Registro</th>
                    <th class="px-4 py-3 text-center w-28">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($compradores as $c)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3">
                        <span class="block font-medium text-slate-800">{{ $c->nombre }}</span>
                        <a href="mailto:{{ $c->email }}" class="block text-xs text-slate-500 hover:text-[#222969]">{{ $c->email }}</a>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">{{ $c->celular ?: '—' }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell">{{ collect([$c->localidad, $c->provincia])->filter()->implode(', ') ?: '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($c->ventas_count)
                            <a href="{{ route('admin.ventas.index', ['search' => $c->email]) }}" class="inline-flex items-center justify-center min-w-7 h-7 px-2 rounded-full bg-[#222969]/10 text-[#222969] font-semibold hover:bg-[#222969]/20" title="Ver sus compras">{{ $c->ventas_count }}</a>
                        @else
                            <span class="text-slate-400">0</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right hidden sm:table-cell font-mono">{{ $c->total_pagado ? '$' . number_format((float) $c->total_pagado, 2, ',', '.') : '—' }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell text-slate-500">
                        {{ $c->created_at?->format('d/m/Y') }}
                        @if($c->ventas_max_created_at)
                            <span class="block text-xs">Última compra: {{ \Illuminate\Support\Carbon::parse($c->ventas_max_created_at)->format('d/m/Y') }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <button type="button" onclick="xuDelete('{{ route('admin.compradores.destroy', $c) }}', '¿Eliminar la cuenta de {{ addslashes($c->nombre) }}? Sus compras se conservan en Ventas tienda online.')" class="tbl-del cursor-pointer" title="Eliminar cuenta">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400 text-sm">{{ $search !== '' ? 'Ningún comprador coincide con la búsqueda.' : 'Todavía no se registró ningún comprador.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $compradores->links() }}</div>
</div>
@endsection
