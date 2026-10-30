@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">
                Mensajes de contacto <span class="text-slate-400 font-normal text-base">({{ $mensajes->total() }})</span>
            </h2>
            <p class="text-sm text-slate-500 mt-1">Consultas enviadas desde el formulario de contacto.</p>
        </div>
        <a href="{{ route('contacto') }}" target="_blank" class="btn btn-ghost btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            Ver formulario
        </a>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <form method="GET" action="{{ route('admin.contacto-mensajes.index') }}" class="grid grid-cols-1 md:grid-cols-[1fr_220px_auto] gap-3">
            <div class="relative">
                <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre, empresa, email..."
                       class="f-input pl-9">
                <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="estado" class="f-select">
                <option value="todos" @selected($estado === 'todos')>Todos los estados</option>
                <option value="pendiente" @selected($estado === 'pendiente')>Pendientes</option>
                <option value="respondido" @selected($estado === 'respondido')>Respondidos</option>
                <option value="descartado" @selected($estado === 'descartado')>Descartados</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm justify-center">Filtrar</button>
                @if($search !== '' || $estado !== 'todos')
                <a href="{{ route('admin.contacto-mensajes.index') }}" class="btn btn-ghost btn-sm justify-center">Limpiar</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-left">Fecha</th>
                    <th class="px-4 py-3 text-left">Contacto</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Mensaje</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-center hidden sm:table-cell">Mail</th>
                    <th class="px-4 py-3 text-center w-28">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($mensajes as $mensaje)
                <tr class="hover:bg-slate-50/60 transition {{ $mensaje->leida_at ? '' : 'bg-red-50/30' }}">
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="font-medium text-slate-800">{{ $mensaje->created_at->format('d/m/Y') }}</div>
                        <div class="text-xs text-slate-400">{{ $mensaje->created_at->format('H:i') }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800">{{ $mensaje->name }}</div>
                        <div class="text-xs text-slate-400">{{ $mensaje->email }}</div>
                        @if($mensaje->company)
                        <div class="text-xs text-slate-400">{{ $mensaje->company }}</div>
                        @endif
                        @if($mensaje->origen && $mensaje->origen !== 'Contacto')
                        <span class="inline-block mt-1 text-[11px] px-2 py-0.5 rounded-full bg-[#222969]/10 text-[#222969]">{{ $mensaje->origen }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell max-w-[320px]">
                        <p class="line-clamp-2 text-slate-600">{{ $mensaje->message }}</p>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @php
                            $estadoClasses = [
                                'respondido' => 'bg-green-100 text-green-700',
                                'descartado' => 'bg-slate-100 text-slate-600',
                                'pendiente' => 'bg-amber-100 text-amber-700',
                            ][$mensaje->estado] ?? 'bg-amber-100 text-amber-700';
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $estadoClasses }}">
                            {{ $mensaje->estado_label }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">
                        @if($mensaje->mail_sent_at)
                            <span class="text-green-600 text-xs">Enviado</span>
                        @elseif($mensaje->mail_error)
                            <span class="text-red-600 text-xs">Error</span>
                        @else
                            <span class="text-slate-400 text-xs">Pendiente</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.contacto-mensajes.show', $mensaje) }}" class="text-blue-600 hover:text-blue-800" title="Ver">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-slate-400">No hay mensajes de contacto.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $mensajes->links() }}</div>
</div>
@endsection
