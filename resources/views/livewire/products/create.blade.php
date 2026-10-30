@extends('layouts.admin')
@section('content')
<div class="animate-fadeIn bg-white border border-slate-100 rounded-xl shadow-sm p-6 md:p-8 space-y-8">

    <div class="flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-xl font-semibold text-slate-800">Nuevo Producto</h2>
    </div>

    @if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf

        {{-- Info básica --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="p-title" class="f-label">Título <span class="text-red-400">*</span></label>
                <input id="p-title" type="text" name="title" value="{{ old('title') }}" required class="f-input">
            </div>
            <div>
                <label for="p-cat" class="f-label">Categoría</label>
                @include('partials.category-select', [
                    'categories' => $categories,
                    'selected' => old('product_category_id'),
                    'name' => 'product_category_id',
                    'id' => 'p-cat',
                    'clearLabel' => '— Sin categoría —',
                ])
            </div>
            <div>
                <label for="p-orden" class="f-label">Orden</label>
                <input id="p-orden" type="text" name="orden" value="{{ old('orden') }}" class="f-input f-input-mono" placeholder="AA">
            </div>
            <div>
                <label for="p-precio" class="f-label">Precio por unidad ($)</label>
                <input id="p-precio" type="number" name="precio" value="{{ old('precio') }}" min="0" step="0.01" class="f-input" placeholder="0.00">
            </div>
            <div>
                <label for="p-unidades" class="f-label">Unidades por paquete</label>
                <input id="p-unidades" type="number" name="unidades_por_paquete" value="{{ old('unidades_por_paquete') }}" min="1" step="1" class="f-input" placeholder="1">
            </div>
            <div class="flex flex-col justify-end gap-3">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input id="p-visible" type="checkbox" name="visible" value="1" {{ old('visible', true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded accent-[#CC0000] border-slate-300 cursor-pointer">
                    <span class="text-sm font-medium text-slate-700">Visible en el sitio</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input id="p-destacado" type="checkbox" name="destacado" value="1" {{ old('destacado') ? 'checked' : '' }}
                           class="w-4 h-4 rounded accent-[#CC0000] border-slate-300 cursor-pointer">
                    <span class="text-sm font-medium text-slate-700">Destacado</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input id="p-cotizacion" type="checkbox" name="solicitar_cotizacion" value="1" {{ old('solicitar_cotizacion') ? 'checked' : '' }}
                           class="w-4 h-4 rounded accent-[#CC0000] border-slate-300 cursor-pointer">
                    <span class="text-sm font-medium text-slate-700">Solicitar cotizacion</span>
                </label>
            </div>
        </div>

        <hr class="border-slate-100">

        {{-- Ficha técnica --}}
        <div>
            <span class="sec-label">Ficha técnica</span>
            <label class="upload-zone block mt-2" for="p-ficha">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p>Seleccionar archivo</p>
                <input id="p-ficha" type="file" name="ficha_tecnica" class="hidden" accept=".pdf,.xlsx,.xls,.doc,.docx">
            </label>
            <p class="upload-hint"><b>Formatos:</b> PDF, Excel, Word &nbsp;·&nbsp; <b>Peso máximo:</b> 10 MB</p>
        </div>

        <hr class="border-slate-100">

        {{-- Imágenes --}}
        <div>
            <span class="sec-label">Imágenes del producto</span>
            <div class="mt-2 space-y-3">
                <label class="upload-zone block cursor-pointer" for="images-input">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p>Seleccionar imágenes <span class="text-xs">(múltiple)</span></p>
                    <input type="file" name="images[]" id="images-input" multiple accept="image/*" class="hidden" onchange="previewNewImages(this)">
                </label>
                <p class="upload-hint">
                    <b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Tamaño ideal:</b> 800×800 px (1:1) &nbsp;·&nbsp; <b>Peso máx:</b> 5 MB c/u<br>
                    La primera imagen seleccionada será la portada. Podés cambiarla marcando otra.
                </p>
                <div id="new-images-preview" class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-2"></div>
                <input type="hidden" name="cover_index" id="cover-index" value="0">
            </div>
        </div>

        <hr class="border-slate-100">

        {{-- Características --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="sec-label">Características</span>
                <button type="button" onclick="addCharacteristic()" class="btn btn-success btn-xs">
                    + Agregar fila
                </button>
            </div>
            <div id="characteristics-list" class="space-y-2">
                <div class="grid grid-cols-12 gap-2 text-xs font-semibold text-slate-400 px-1">
                    <div class="col-span-4">Nombre</div>
                    <div class="col-span-5">Valor</div>
                    <div class="col-span-2">Orden</div>
                    <div class="col-span-1"></div>
                </div>
            </div>
        </div>

        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">Guardar Producto</button>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>

<script>
let charCount = 0;

function addCharacteristic(nombre = '', valor = '', orden = '') {
    const i = charCount++;
    const div = document.createElement('div');
    div.className = 'grid grid-cols-12 gap-2 items-center characteristic-row';
    div.innerHTML = `
        <div class="col-span-4"><input type="text" name="caracteristicas[${i}][nombre]" value="${nombre}" placeholder="Ej: Medida" class="f-input text-sm py-1.5"></div>
        <div class="col-span-5"><input type="text" name="caracteristicas[${i}][valor]" value="${valor}" placeholder="Ej: 1/4 x 3/8" class="f-input text-sm py-1.5"></div>
        <div class="col-span-2"><input type="text" name="caracteristicas[${i}][orden]" value="${orden}" placeholder="aa" class="f-input text-sm py-1.5 f-input-mono"></div>
        <div class="col-span-1 flex justify-center">
            <button type="button" onclick="this.closest('.characteristic-row').remove()" class="text-slate-300 hover:text-red-400 cursor-pointer text-xl leading-none transition">×</button>
        </div>
    `;
    document.getElementById('characteristics-list').appendChild(div);
}

function previewNewImages(input) {
    const container = document.getElementById('new-images-preview');
    container.innerHTML = '';
    document.getElementById('cover-index').value = '0';
    Array.from(input.files).forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.className = 'relative border border-slate-200 rounded-lg overflow-hidden bg-white';
            div.innerHTML = `
                <img src="${e.target.result}" class="w-full h-28 object-contain bg-slate-50">
                <label class="flex items-center gap-1.5 px-2 py-1.5 text-xs cursor-pointer hover:bg-red-50 transition">
                    <input type="radio" name="cover_radio" value="${i}" ${i===0?'checked':''} onchange="document.getElementById('cover-index').value=${i}" class="accent-[#CC0000]">
                    <span class="text-slate-600">Portada</span>
                </label>
            `;
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endsection
