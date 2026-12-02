@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', [
        'titulo' => $linea->exists ? 'Editar línea de vida' : 'Nueva línea de vida',
        'volver' => route('admin.lineas-vida.index'),
    ])

    <form method="POST" action="{{ $linea->exists ? route('admin.lineas-vida.update', $linea) : route('admin.lineas-vida.store') }}" enctype="multipart/form-data"
          class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
        @csrf
        @if($linea->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <div class="md:col-span-3">
                <label for="lv-titulo" class="f-label">Título <span class="text-red-400">*</span></label>
                <input id="lv-titulo" type="text" name="titulo" value="{{ old('titulo', $linea->titulo) }}" required class="f-input" placeholder="Líneas de vida rígidas">
            </div>
            <div>
                <label for="lv-orden" class="f-label">Orden</label>
                <input id="lv-orden" type="text" name="orden" value="{{ old('orden', $linea->orden) }}" class="f-input f-input-mono" placeholder="1">
            </div>
        </div>
        <div>
            <label for="lv-subtitulo" class="f-label">Bajada</label>
            <input id="lv-subtitulo" type="text" name="subtitulo" value="{{ old('subtitulo', $linea->subtitulo) }}" class="f-input" placeholder="Estación de trabajo en altura para transporte.">
        </div>
        <div>
            <label for="lv-descripcion" class="f-label">Descripción / beneficios</label>
            <textarea id="lv-descripcion" name="descripcion" rows="6" class="f-textarea" data-editor="220">{{ old('descripcion', $linea->descripcion) }}</textarea>
            <p class="f-hint">Usá una lista con viñetas: en el sitio cada ítem se muestra con un check.</p>
        </div>
        @include('partials.admin.archivo', [
            'name' => 'imagen', 'label' => 'Imagen', 'actual' => $linea->imagen, 'requerido' => ! $linea->exists,
            'hint' => '<b>Tamaño ideal:</b> 1200×900 px (4:3) &nbsp;·&nbsp; <b>Peso máx:</b> 5 MB',
        ])
        <label class="flex items-center gap-2.5 cursor-pointer select-none">
            <input type="checkbox" name="visible" value="1" @checked(old('visible', $linea->visible)) class="w-4 h-4 rounded accent-[#222969]">
            <span class="text-sm font-medium text-slate-700">Visible en el sitio</span>
        </label>
        <label class="flex items-center gap-2.5 cursor-pointer select-none">
            <input type="checkbox" name="destacado" value="1" @checked(old('destacado', $linea->destacado)) class="w-4 h-4 rounded accent-[#222969]">
            <span class="text-sm font-medium text-slate-700">Destacada (aparece en la home)</span>
        </label>

        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">{{ $linea->exists ? 'Guardar cambios' : 'Crear' }}</button>
            <a href="{{ route('admin.lineas-vida.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
