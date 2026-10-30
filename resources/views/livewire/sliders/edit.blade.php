@extends('layouts.admin')

@section('content')
<div class="animate-fadeIn space-y-6">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('sliders.index') }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="text-xl font-semibold text-slate-800">Slider #{{ $slider->id }}</h2>
        </div>
        <a href="{{ route('sliders.index') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">← Volver</a>
    </div>

    <form id="sliderForm" enctype="multipart/form-data" class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-6">
        @csrf

        {{-- Archivo actual --}}
        <div>
            <span class="sec-label">Archivo actual</span>
            @php
                $ext = strtolower(pathinfo($slider->image, PATHINFO_EXTENSION));
                $isVideo = in_array($ext, ['mp4','webm','ogg','mov','avi']);
            @endphp
            <div class="mt-2 flex items-center gap-4 p-4 border border-slate-200 rounded-xl bg-slate-50">
                @if($isVideo)
                    <video class="h-28 w-auto rounded-lg" controls>
                        <source src="{{ Storage::url($slider->image) }}" type="video/{{ $ext }}">
                        <track kind="captions" src="" label="Sin subtítulos" default>
                    </video>
                @else
                    <img src="{{ Storage::url($slider->image) }}" alt="{{ $slider->title }}" class="h-28 w-auto object-cover rounded-lg border border-slate-200">
                @endif
                <div class="text-sm text-slate-500">
                    <p class="font-medium text-slate-700">{{ basename($slider->image) }}</p>
                    <p class="text-xs mt-0.5">Para cambiar, seleccioná un nuevo archivo abajo</p>
                </div>
            </div>
        </div>

        {{-- Nuevo archivo --}}
        <div>
            <label class="f-label" for="image">Nueva Imagen/Video <span class="text-slate-400 font-normal">(opcional)</span></label>

            <div id="filePreview" class="mb-3 p-3 border border-slate-200 rounded-xl bg-slate-50 hidden">
                <img id="imagePreview" src="" alt="Previsualización" class="h-44 w-full object-cover rounded-lg hidden">
                <video id="videoPreview" class="h-44 w-full object-cover rounded-lg hidden" controls></video>
                <div class="mt-2 flex flex-wrap gap-4 text-xs text-slate-500">
                    <span><b class="text-slate-600">Archivo:</b> <span id="newFileName"></span></span>
                    <span><b class="text-slate-600">Tamaño:</b> <span id="newFileSize"></span> MB</span>
                </div>
            </div>

            <label class="upload-zone block cursor-pointer" for="image">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                <p>Seleccionar nuevo archivo</p>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.gif,.svg,.mp4,.webm,.ogg,.mov,.avi" class="hidden">
            </label>

            <div id="fileLoading" class="mt-2 flex items-center gap-2 text-sm text-slate-500 hidden">
                <div class="h-4 w-4 border-2 border-t-transparent rounded-full animate-spin" style="border-color:var(--as);border-top-color:transparent"></div>
                Procesando…
            </div>
            <p id="image-error" class="f-error hidden"></p>
            <p class="upload-hint">
                <b>Imágenes:</b> JPG, PNG, GIF, SVG &nbsp;·&nbsp; <b>Video:</b> MP4, WebM, MOV, AVI<br>
                <b>Tamaño ideal:</b> 1360×670 px &nbsp;·&nbsp; <b>Peso máx imagen:</b> 5 MB &nbsp;·&nbsp; <b>Peso máx video:</b> 100 MB
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="f-label" for="title">Título</label>
                <input type="text" id="title" name="title" value="{{ $slider->title }}" placeholder="Título del slider" class="f-input">
                <p id="title-error" class="f-error hidden"></p>
            </div>
            <div>
                <label class="f-label" for="button_text">Texto del botón</label>
                <input type="text" id="button_text" name="button_text" value="{{ $slider->button_text }}" placeholder="Ej: Ver productos" class="f-input">
                <p id="button_text-error" class="f-error hidden"></p>
            </div>
            <div>
                <label class="f-label" for="url">Link del botón</label>
                <input type="text" id="url" name="url" value="{{ $slider->url }}" placeholder="Ej: /productos" class="f-input">
                <p id="url-error" class="f-error hidden"></p>
            </div>
            <div>
                <label class="f-label" for="button_target">Apertura del link</label>
                <select id="button_target" name="button_target" class="f-select">
                    <option value="_self" {{ ($slider->button_target ?? '_self') === '_self' ? 'selected' : '' }}>Misma pestaña</option>
                    <option value="_blank" {{ ($slider->button_target ?? '_self') === '_blank' ? 'selected' : '' }}>Nueva pestaña</option>
                </select>
            </div>
        </div>

        <div>
            <label class="f-label" for="description">Descripción</label>
            <textarea id="description" name="description" rows="3" class="f-textarea" placeholder="Descripción opcional">{{ $slider->description }}</textarea>
            <p id="description-error" class="f-error hidden"></p>
        </div>

        <div>
            <label class="f-label" for="orden">Orden <span class="text-red-400">*</span></label>
            <input type="text" id="orden" name="orden" value="{{ $slider->orden }}" placeholder="Ej: AA" class="f-input f-input-mono" style="max-width:160px">
            <p id="orden-error" class="f-error hidden"></p>
            <p class="f-hint">Orden alfabético ascendente (AA → AB → AC…)</p>
        </div>

        <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
            <a href="{{ route('sliders.index') }}" class="btn btn-ghost">Cancelar</a>
            <button type="submit" id="submitBtn" class="btn btn-primary">
                <span id="submitText">Guardar Cambios</span>
                <span id="submitLoading" class="hidden flex items-center gap-2">
                    <div class="h-4 w-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                    Guardando…
                </span>
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('description')) CKEDITOR.replace('description');

    const form         = document.getElementById('sliderForm');
    const imageInput   = document.getElementById('image');
    const filePreview  = document.getElementById('filePreview');
    const imagePreview = document.getElementById('imagePreview');
    const videoPreview = document.getElementById('videoPreview');
    const newFileName  = document.getElementById('newFileName');
    const newFileSize  = document.getElementById('newFileSize');
    const fileLoading  = document.getElementById('fileLoading');
    const submitBtn    = document.getElementById('submitBtn');
    const submitText   = document.getElementById('submitText');
    const submitLoad   = document.getElementById('submitLoading');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) { filePreview.classList.add('hidden'); return; }

        fileLoading.classList.remove('hidden');
        const isVideo = file.type.startsWith('video/');
        const reader = new FileReader();
        reader.onload = function(e) {
            fileLoading.classList.add('hidden');
            if (isVideo) {
                videoPreview.src = e.target.result;
                videoPreview.classList.remove('hidden');
                imagePreview.classList.add('hidden');
            } else {
                imagePreview.src = e.target.result;
                imagePreview.classList.remove('hidden');
                videoPreview.classList.add('hidden');
            }
            newFileName.textContent = file.name;
            newFileSize.textContent = (file.size / 1024 / 1024).toFixed(2);
            filePreview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        clearErrors();
        const formData = new FormData(form);
        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.description) {
            formData.set('description', CKEDITOR.instances.description.getData());
        }
        submitBtn.disabled = true;
        submitText.classList.add('hidden');
        submitLoad.classList.remove('hidden');

        fetch(`{{ route('sliders.update', $slider->id) }}`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showAlert(data.message, 'success');
                setTimeout(() => window.location.href = data.redirect, 900);
            } else {
                if (data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        const el = document.getElementById(`${field}-error`);
                        if (el) { el.textContent = Array.isArray(data.errors[field]) ? data.errors[field][0] : data.errors[field]; el.classList.remove('hidden'); }
                    });
                } else {
                    showAlert(data.message || 'Error al actualizar el slider', 'error');
                }
            }
        })
        .catch(() => showAlert('Error al actualizar el slider', 'error'))
        .finally(() => {
            submitBtn.disabled = false;
            submitText.classList.remove('hidden');
            submitLoad.classList.add('hidden');
        });
    });

    function clearErrors() {
        document.querySelectorAll('[id$="-error"]').forEach(el => { el.classList.add('hidden'); el.textContent = ''; });
    }

    function showAlert(message, type) {
        const cls = type === 'success' ? 'alert-success' : 'alert-error';
        const div = Object.assign(document.createElement('div'), { className: cls, textContent: message });
        form.parentElement.insertBefore(div, form);
        setTimeout(() => div.remove(), 4000);
    }
});
</script>
@endsection
