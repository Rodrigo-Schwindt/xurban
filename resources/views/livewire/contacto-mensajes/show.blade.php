@extends('layouts.admin')

@section('content')
<div class="space-y-6 animate-fadeIn">
    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.contacto-mensajes.index') }}" class="text-sm text-slate-500 hover:text-[#222969] inline-flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Volver
            </a>
            <h2 class="text-xl font-semibold text-slate-800">Mensaje #{{ $mensaje->id }}</h2>
            <p class="text-sm text-slate-500 mt-1">Recibido el {{ $mensaje->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.contacto-mensajes.estado', $mensaje) }}" class="flex gap-2 flex-wrap">
            @csrf
            @method('PATCH')
            <select name="estado" class="f-select w-44">
                <option value="pendiente" @selected($mensaje->estado === 'pendiente')>Pendiente</option>
                <option value="respondido" @selected($mensaje->estado === 'respondido')>Respondido</option>
                <option value="descartado" @selected($mensaje->estado === 'descartado')>Descartado</option>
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
                    <p class="text-slate-800 font-medium">{{ $mensaje->name }}</p>
                </div>
                @if($mensaje->origen)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Origen</p>
                    <p class="text-slate-800 font-medium">{{ $mensaje->origen }}</p>
                </div>
                @endif
                @if($mensaje->company)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Empresa</p>
                    <p class="text-slate-800 font-medium">{{ $mensaje->company }}</p>
                </div>
                @endif
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Email</p>
                    <a href="mailto:{{ $mensaje->email }}" class="text-[#222969] hover:underline">{{ $mensaje->email }}</a>
                </div>
                @if($mensaje->phone)
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Telefono</p>
                    <a href="tel:{{ $mensaje->phone }}" class="text-[#222969] hover:underline">{{ $mensaje->phone }}</a>
                </div>
                @endif
            </div>
        </section>

        <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Estado interno</div>
            <div class="p-5 space-y-4 text-sm">
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Estado</p>
                    <p class="text-slate-800 font-medium">{{ $mensaje->estado_label }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Leido</p>
                    <p class="text-slate-800">{{ $mensaje->leida_at ? $mensaje->leida_at->format('d/m/Y H:i') : 'No' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 uppercase font-semibold mb-1">Mail al admin</p>
                    @if($mensaje->mail_sent_at)
                    <p class="text-green-700">Enviado el {{ $mensaje->mail_sent_at->format('d/m/Y H:i') }}</p>
                    @elseif($mensaje->mail_error)
                    <p class="text-red-700 break-words">{{ $mensaje->mail_error }}</p>
                    @else
                    <p class="text-slate-500">Sin enviar</p>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <section class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 bg-slate-900 text-white text-sm font-semibold">Mensaje</div>
        <div class="p-5">
            <div class="min-h-[90px] rounded-lg border border-slate-100 bg-slate-50 p-4 text-sm text-slate-700 whitespace-pre-line">
                {{ $mensaje->message }}
            </div>
        </div>
    </section>

    <div class="flex justify-end">
        <form action="{{ route('admin.contacto-mensajes.destroy', $mensaje) }}" method="POST" onsubmit="return confirm('Eliminar este mensaje?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">Eliminar mensaje</button>
        </form>
    </div>
</div>
@endsection
