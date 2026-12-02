@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">
                Pedidos <span class="text-slate-400 font-normal text-base">({{ $pedidos->total() }})</span>
            </h2>
            <p class="text-sm text-slate-500 mt-1">Pedidos que los distribuidores hacen desde el Carrito de la zona privada (los ven en “Mis pedidos”).</p>
        </div>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <form method="GET" action="{{ route('admin.pedidos.index') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-[1fr_180px_180px_150px_150px_auto] gap-3">
            <div class="relative">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nº de pedido o cliente..."
                       class="f-input pl-9">
                <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="estado" class="f-select">
                <option value="todos" @selected($estado === 'todos')>Todos los estados</option>
                <option value="pendientes" @selected($estado === 'pendientes')>Pendientes</option>
                <option value="entregados" @selected($estado === 'entregados')>Entregados</option>
                <option value="cancelados" @selected($estado === 'cancelados')>Cancelados</option>
            </select>

            <select name="forma_pago" class="f-select">
                <option value="todos" @selected($formaPago === 'todos')>Todas las formas de pago</option>
                @foreach($formasPago as $fp)
                <option value="{{ $fp }}" @selected($formaPago === $fp)>{{ ucfirst(str_replace('_', ' ', $fp)) }}</option>
                @endforeach
            </select>

            <input type="date" name="fecha_desde" value="{{ $fechaDesde }}" class="f-input" title="Fecha desde">
            <input type="date" name="fecha_hasta" value="{{ $fechaHasta }}" class="f-input" title="Fecha hasta">

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm justify-center">Filtrar</button>
                @if($search !== '' || $estado !== 'todos' || $formaPago !== 'todos' || $fechaDesde !== '' || $fechaHasta !== '')
                <a href="{{ route('admin.pedidos.index') }}" class="btn btn-ghost btn-sm justify-center">Limpiar</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-left">Nº Pedido</th>
                    <th class="px-4 py-3 text-left">Fecha</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Forma de pago</th>
                    <th class="px-4 py-3 text-center hidden lg:table-cell">Items</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-center w-28">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($pedidos as $pedido)
                <tr class="hover:bg-slate-50/60 transition {{ $pedido->estado === 'pendiente' ? 'bg-red-50/30' : '' }}">
                    <td class="px-4 py-3 font-medium text-slate-800 whitespace-nowrap">{{ $pedido->numero_pedido }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="font-medium text-slate-800">{{ ($pedido->fecha_compra ?? $pedido->created_at)->format('d/m/Y') }}</div>
                        <div class="text-xs text-slate-400">{{ ($pedido->fecha_compra ?? $pedido->created_at)->format('H:i') }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800">{{ $pedido->cliente?->nombre ?? '—' }}</div>
                        <div class="text-xs text-slate-400">{{ $pedido->cliente?->email }}</div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        {{ $pedido->forma_pago ? ucfirst(str_replace('_', ' ', $pedido->forma_pago)) : '—' }}
                    </td>
                    <td class="px-4 py-3 text-center hidden lg:table-cell">{{ $pedido->items_count }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap font-medium">
                        USD {{ number_format((float) $pedido->total, 2, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        @php
                            [$estadoClasses, $estadoLabel] = [
                                'entregado' => ['bg-green-100 text-green-700', 'Entregado'],
                                'cancelado' => ['bg-slate-100 text-slate-600', 'Cancelado'],
                                'pendiente' => ['bg-amber-100 text-amber-700', 'Pendiente'],
                            ][$pedido->estado];
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $estadoClasses }}">
                            {{ $estadoLabel }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.pedidos.show', $pedido) }}" class="text-blue-600 hover:text-blue-800" title="Ver">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('admin.pedidos.print', $pedido) }}" target="_blank" class="text-slate-500 hover:text-slate-800" title="Imprimir">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-10 text-center text-slate-400">No hay pedidos.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $pedidos->links() }}</div>
</div>
@endsection
