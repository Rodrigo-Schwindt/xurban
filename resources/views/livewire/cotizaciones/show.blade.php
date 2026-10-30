@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.cotizaciones.index') }}" class="text-sm text-slate-500 hover:text-[#222969] inline-flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver
            </a>
            <h2 class="text-xl font-semibold text-slate-800">Cotizacion #{{ $cotizacion->id }}</h2>
            <p class="text-sm text-slate-500 mt-1">Recibida el {{ $cotizacion->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.cotizaciones.estado', $cotizacion) }}" class="flex gap-2 flex-wrap">
            @csrf
            @method('PATCH')
            <select name="estado" class="f-select w-44">
                <option value="pendiente" @selected($cotizacion->estado === 'pendiente')>Pendiente</option>
                <option value="respondida" @selected($cotizacion->estado === 'respondida')>Respondida</option>
                <option value="descartada" @selected($cotizacion->estado === 'descartada')>Descartada</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Guardar estado</button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Datos de contacto</div>
            <div class="p-5 space-y-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Nombre</p>
                    <p class="text-slate-800 font-medium">{{ $cotizacion->nombre }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Email</p>
                    <a href="mailto:{{ $cotizacion->email }}" class="text-[#222969] hover:underline">{{ $cotizacion->email }}</a>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Celular</p>
                    <a href="tel:{{ $cotizacion->celular }}" class="text-[#222969] hover:underline">{{ $cotizacion->celular }}</a>
                </div>
                @if($cotizacion->cliente)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Cliente registrado</p>
                    <a href="{{ route('clientes.edit', $cotizacion->cliente) }}" class="text-[#222969] hover:underline">{{ $cotizacion->cliente->nombre }}</a>
                </div>
                @endif
            </div>
        </section>

        <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Estado interno</div>
            <div class="p-5 space-y-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Estado</p>
                    <p class="text-slate-800 font-medium">{{ $cotizacion->estado_label }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Leida</p>
                    <p class="text-slate-800">{{ $cotizacion->leida_at ? $cotizacion->leida_at->format('d/m/Y H:i') : 'No' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Mail al admin</p>
                    @if($cotizacion->mail_sent_at)
                    <p class="text-green-700">Enviado el {{ $cotizacion->mail_sent_at->format('d/m/Y H:i') }}</p>
                    @elseif($cotizacion->mail_error)
                    <p class="text-red-700 break-words">{{ $cotizacion->mail_error }}</p>
                    @else
                    <p class="text-slate-500">Sin enviar</p>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Trabajo a cotizar</div>
        <div class="p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm mb-6">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Cantidad</p>
                    <p class="text-slate-800 font-medium">{{ number_format($cotizacion->cantidad, 0, ',', '.') }}</p>
                </div>
                @if($cotizacion->empresa)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Empresa</p>
                    <p class="text-slate-800 font-medium">{{ $cotizacion->empresa }}</p>
                </div>
                @endif
                @if($cotizacion->diametro_mm)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Diametro</p>
                    <p class="text-slate-800 font-medium">{{ number_format((float) $cotizacion->diametro_mm, 2, ',', '.') }} mm</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Largo</p>
                    <p class="text-slate-800 font-medium">{{ number_format((float) $cotizacion->largo_mm, 2, ',', '.') }} mm</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Terminacion</p>
                    <p class="text-slate-800 font-medium">{{ $cotizacion->terminacion_superficial }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Material</p>
                    <p class="text-slate-800 font-medium">{{ $cotizacion->calidad_material }}</p>
                </div>
                @endif
                <div class="sm:col-span-2">
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Producto/Categoria</p>
                    <p class="text-slate-800 font-medium">{{ $cotizacion->producto_label }}</p>
                    @if($cotizacion->categoria_label)
                    <p class="text-xs text-slate-500 mt-1">{{ $cotizacion->categoria_label }}</p>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-xs text-slate-400 uppercase font-semibold mb-2">Detalle</p>
                <div class="min-h-[90px] rounded-lg border border-slate-100 bg-slate-50 p-4 text-sm text-slate-700 whitespace-pre-line">
                    {{ $cotizacion->detalle ?: 'Sin detalle adicional.' }}
                </div>
            </div>
        </div>
    </section>

    <div class="flex justify-end">
        <form action="{{ route('admin.cotizaciones.destroy', $cotizacion) }}" method="POST" onsubmit="return confirm('Eliminar esta cotizacion?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Eliminar cotizacion</button>
        </form>
    </div>
</div>
@endsection
