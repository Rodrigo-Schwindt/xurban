@extends('layouts.admin')

@section('content')
<div class="animate-fadeIn space-y-6">

    <div class="flex items-center gap-3">
        <a href="{{ route('novedades.index') }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-xl font-semibold text-slate-800">Nueva Novedad</h2>
    </div>

    <form action="{{ route('novedades.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-6">
        @csrf

        <div>
            <label class="f-label" for="title">Título <span class="text-red-400">*</span></label>
            <input type="text" id="title" name="title" class="f-input" required>
        </div>

        <div>
            <label class="f-label" for="description">Descripción</label>
            <textarea name="description" id="description" class="f-textarea" rows="4"></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="f-label" for="orden">Orden</label>
                <input type="text" id="orden" name="orden" class="f-input f-input-mono" placeholder="AA">
            </div>
            <div class="flex items-end pb-0.5">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="destacado" class="w-4 h-4 rounded accent-[#CC0000]">
                    <span class="text-sm font-medium text-slate-700">Destacado</span>
                </label>
            </div>
        </div>

        <fieldset>
            <legend class="f-label">Categorías <span class="text-red-400">*</span></legend>
            <div class="border border-slate-200 rounded-lg bg-white max-h-44 overflow-y-auto p-2 space-y-0.5 mt-1">
                @foreach($categories as $cat)
                <label class="flex items-center gap-2.5 px-2 py-1.5 cursor-pointer hover:bg-red-50 rounded-lg transition select-none">
                    <input type="checkbox" name="selectedCategories[]" value="{{ $cat->id }}"
                           class="w-4 h-4 rounded accent-[#CC0000]">
                    <span class="text-sm text-slate-700">{{ $cat->title }}</span>
                </label>
                @endforeach
            </div>
            @error('selectedCategories')
                <p class="f-error">{{ $message }}</p>
            @enderror
        </fieldset>

        {{-- Imagen --}}
        <div>
            <span class="sec-label">Imagen principal</span>
            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <div>
                    <label class="upload-zone block cursor-pointer" for="img1">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p>Seleccionar imagen</p>
                        <input type="file" name="image" id="img1" required accept="image/*" class="hidden" onchange="previewImage(event)">
                    </label>
                    <p class="upload-hint">
                        <b>Formatos:</b> JPG, PNG, WebP<br>
                        <b>Tamaño ideal:</b> 800×800 px (1:1)<br>
                        <b>Peso máx:</b> 3 MB
                    </p>
                </div>
                <div id="imageContainer">
                    <div id="imagePlaceholder" class="w-full h-48 border-2 border-dashed border-slate-200 rounded-xl flex items-center justify-center bg-slate-50">
                        <div class="text-center text-slate-300">
                            <svg class="w-10 h-10 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-xs">Vista previa</p>
                        </div>
                    </div>
                    <div id="imagePreview" class="hidden">
                        <img id="preview-image" src="" alt="Vista previa" class="w-full h-48 object-cover rounded-xl border border-slate-200">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="{{ route('novedades.index') }}" class="btn btn-ghost">Cancelar</a>
            <button type="submit" class="btn btn-primary">Crear Novedad</button>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    if (document.getElementById('description')) CKEDITOR.replace('description');
});

function previewImage(event) {
    const placeholder = document.getElementById('imagePlaceholder');
    const preview = document.getElementById('imagePreview');
    const img = document.getElementById('preview-image');
    if (event.target.files && event.target.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            placeholder.classList.add('hidden');
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(event.target.files[0]);
    } else {
        placeholder.classList.remove('hidden');
        preview.classList.add('hidden');
    }
}
</script>
@endsection
