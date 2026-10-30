@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn max-w-3xl">
    @include('partials.admin.encabezado', ['titulo' => 'Usos de productos', 'contador' => $usos->count()])

    <p class="text-sm text-slate-500">Son las aplicaciones que se filtran en el bloque "Usos" del catálogo (ej. Construcción, Petróleo, Transporte). Se asignan a cada producto desde su ficha.</p>

    <form method="POST" action="{{ route('admin.usos.store') }}" class="bg-white border border-slate-100 rounded-xl shadow-sm p-4 flex flex-col sm:flex-row gap-3 sm:items-end">
        @csrf
        <div class="flex-1">
            <label for="uso-nuevo" class="f-label">Nuevo uso</label>
            <input id="uso-nuevo" type="text" name="title" required class="f-input" placeholder="Ej: Construcción">
        </div>
        <div class="sm:w-28">
            <label for="uso-orden" class="f-label">Orden</label>
            <input id="uso-orden" type="text" name="orden" class="f-input f-input-mono">
        </div>
        <button type="submit" class="btn btn-primary">Agregar</button>
    </form>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm divide-y divide-slate-50">
        @forelse($usos as $uso)
            <form method="POST" action="{{ route('admin.usos.update', $uso) }}" class="flex flex-wrap items-center gap-3 px-4 py-3">
                @csrf @method('PUT')
                <input type="text" name="orden" value="{{ $uso->orden }}" class="f-input f-input-mono !w-20" aria-label="Orden">
                <input type="text" name="title" value="{{ $uso->title }}" required class="f-input flex-1 min-w-[160px]" aria-label="Nombre">
                <span class="text-xs text-slate-400 w-24">{{ $uso->products_count }} producto(s)</span>
                <button type="submit" class="btn btn-ghost btn-sm">Guardar</button>
                <button type="button" onclick="xuDelete(@js(route('admin.usos.destroy', $uso)), @js('¿Eliminar el uso “' . $uso->title . '”? Se quita de los productos que lo tengan.'))" class="tbl-del cursor-pointer" title="Eliminar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </form>
        @empty
            <p class="px-4 py-10 text-center text-slate-400 text-sm">Todavía no hay usos cargados.</p>
        @endforelse
    </div>
</div>
@endsection
