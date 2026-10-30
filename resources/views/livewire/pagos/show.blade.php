@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.pagos.index') }}" class="text-sm text-slate-500 hover:text-[#222969] inline-flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver
            </a>
            <h2 class="text-xl font-semibold text-slate-800">Comprobante #{{ $pago->id }}</h2>
            <p class="text-sm text-slate-500 mt-1">Recibido el {{ $pago->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.pagos.estado', $pago) }}" class="flex gap-2 flex-wrap">
            @csrf
            @method('PATCH')
            <select name="estado" class="f-select w-44">
                <option value="pendiente" @selected($pago->estado === 'pendiente')>Pendiente</option>
                <option value="revisado" @selected($pago->estado === 'revisado')>Revisado</option>
                <option value="descartado" @selected($pago->estado === 'descartado')>Descartado</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Guardar estado</button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Cliente</div>
            <div class="p-5 space-y-4 text-sm">
                @if($pago->cliente)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Nombre</p>
                    <a href="{{ route('clientes.edit', $pago->cliente) }}" class="text-[#222969] hover:underline font-medium">{{ $pago->cliente->nombre }}</a>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Email</p>
                    <a href="mailto:{{ $pago->cliente->email }}" class="text-[#222969] hover:underline">{{ $pago->cliente->email }}</a>
                </div>
                @if($pago->cliente->telefono)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Telefono</p>
                    <a href="tel:{{ $pago->cliente->telefono }}" class="text-[#222969] hover:underline">{{ $pago->cliente->telefono }}</a>
                </div>
                @endif
                @else
                <p class="text-slate-400">Sin cliente asociado.</p>
                @endif
            </div>
        </section>

        <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Estado interno</div>
            <div class="p-5 space-y-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Estado</p>
                    <p class="text-slate-800 font-medium">{{ $pago->estado_label }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Leido</p>
                    <p class="text-slate-800">{{ $pago->leida_at ? $pago->leida_at->format('d/m/Y H:i') : 'No' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Mail al admin</p>
                    @if($pago->mail_sent_at)
                    <p class="text-green-700">Enviado el {{ $pago->mail_sent_at->format('d/m/Y H:i') }}</p>
                    @elseif($pago->mail_error)
                    <p class="text-red-700 break-words">{{ $pago->mail_error }}</p>
                    @else
                    <p class="text-slate-500">Sin enviar</p>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Datos del comprobante</div>
        <div class="p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm mb-6">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Fecha</p>
                    <p class="text-slate-800 font-medium">{{ $pago->fecha->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Importe</p>
                    <p class="text-slate-800 font-medium">${{ number_format((float) $pago->importe, 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Banco</p>
                    <p class="text-slate-800 font-medium">{{ $pago->banco }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Sucursal</p>
                    <p class="text-slate-800 font-medium">{{ $pago->sucursal }}</p>
                </div>
                @if($pago->facturas)
                <div class="sm:col-span-2 lg:col-span-4">
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Facturas</p>
                    <p class="text-slate-800 font-medium">{{ $pago->facturas }}</p>
                </div>
                @endif
            </div>

            <div class="mb-6">
                <p class="text-xs text-slate-400 uppercase font-semibold mb-2">Observaciones</p>
                <div class="min-h-[70px] rounded-lg border border-slate-100 bg-slate-50 p-4 text-sm text-slate-700 whitespace-pre-line">
                    {{ $pago->observaciones ?: 'Sin observaciones.' }}
                </div>
            </div>

            <div>
                <p class="text-xs text-slate-400 uppercase font-semibold mb-2">Comprobante adjunto</p>
                @if($pago->archivo_url)
                <a href="{{ $pago->archivo_url }}" target="_blank" class="btn btn-ghost btn-sm inline-flex">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                    {{ $pago->archivo_nombre ?: 'Ver archivo' }}
                </a>
                @else
                <p class="text-slate-400 text-sm">Sin archivo adjunto.</p>
                @endif
            </div>
        </div>
    </section>

    <div class="flex justify-end">
        <form action="{{ route('admin.pagos.destroy', $pago) }}" method="POST" onsubmit="return confirm('Eliminar este comprobante?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Eliminar comprobante</button>
        </form>
    </div>
</div>
@endsection
