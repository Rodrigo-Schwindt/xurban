@extends('layouts.admin')
@section('content')
<div class="animate-fadeIn">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('product-categories.index') }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-xl font-semibold text-slate-800">Editar Categoria</h2>
    </div>
    @if($errors->any())
    <div class="alert-error mb-4">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
    @endif
    <form method="POST" action="{{ route('product-categories.update', $category->id) }}" enctype="multipart/form-data" class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
        @csrf @method('PUT')
        <div>
            <label for="pc-title" class="f-label">Titulo <span class="text-red-400">*</span></label>
            <input id="pc-title" type="text" name="title" value="{{ old('title', $category->title) }}" required class="f-input">
        </div>
        <div>
            <label for="pc-parent" class="f-label">Categoria padre</label>
            @include('partials.category-select', [
                'categories' => $parentCategories,
                'selected' => old('parent_id', $category->parent_id),
            ])
        </div>
        <div>
            <label for="pc-orden" class="f-label">Orden</label>
            <input id="pc-orden" type="text" name="orden" value="{{ old('orden', $category->orden) }}" class="f-input f-input-mono" placeholder="AA">
        </div>
        <div>
            <label for="pc-descripcion" class="f-label">Descripcion</label>
            <textarea id="pc-descripcion" name="descripcion" rows="4" class="f-input" placeholder="Texto opcional para grupos informativos o de cotizacion">{{ old('descripcion', $category->descripcion) }}</textarea>
        </div>
        <div class="space-y-3">
            <label for="pc-image" class="f-label">Imagen de categoria</label>
            @if($category->image)
            <img src="{{ Storage::url($category->image) }}" alt="{{ $category->title }}" class="h-28 w-full object-contain rounded-lg border border-slate-200 bg-white">
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remove_image" value="1" class="w-4 h-4 rounded accent-[#222969]">
                Eliminar imagen actual
            </label>
            @endif
            <input id="pc-image" type="file" name="image" accept="image/*" class="file-input">
            <p class="f-hint">Se usa en cards de categorias con solicitar cotizacion.</p>
        </div>
        <label class="flex items-center gap-2.5 cursor-pointer select-none">
            <input id="pc-visible" type="checkbox" name="visible" value="1" {{ old('visible', $category->visible) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#222969]">
            <span class="text-sm font-medium text-slate-700">Visible en el sitio</span>
        </label>
        <label class="flex items-center gap-2.5 cursor-pointer select-none">
            <input id="pc-destacado" type="checkbox" name="destacado" value="1" {{ old('destacado', $category->destacado) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#222969]">
            <span class="text-sm font-medium text-slate-700">Destacada (aparece en la grilla de categorías de la home)</span>
        </label>
        <label class="flex items-center gap-2.5 cursor-pointer select-none">
            <input id="pc-cotizacion" type="checkbox" name="solicitar_cotizacion" value="1" {{ old('solicitar_cotizacion', $category->solicitar_cotizacion) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#222969]">
            <span class="text-sm font-medium text-slate-700">Solicitar cotizacion</span>
        </label>
        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('product-categories.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
