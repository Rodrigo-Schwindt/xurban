@extends('layouts.admin')
@section('content')
<div class="animate-fadeIn bg-white border border-slate-100 rounded-xl shadow-sm p-6 md:p-8 space-y-8">

    <div class="flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-xl font-semibold text-slate-800">{{ $product->title }}</h2>
    </div>

    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="p-title" class="f-label">Título <span class="text-red-400">*</span></label>
                <input id="p-title" type="text" name="title" value="{{ old('title', $product->title) }}" required class="f-input">
            </div>
            <div>
                <label for="p-cat" class="f-label">Categoría</label>
                @include('partials.category-select', [
                    'categories' => $categories,
                    'selected' => old('product_category_id', $product->product_category_id),
                    'name' => 'product_category_id',
                    'id' => 'p-cat',
                    'clearLabel' => '— Sin categoría —',
                ])
            </div>
            <div>
                <label for="p-orden" class="f-label">Orden</label>
                <input id="p-orden" type="text" name="orden" value="{{ old('orden', $product->orden) }}" class="f-input f-input-mono" placeholder="AA">
            </div>
            <div>
                <label for="p-precio" class="f-label">Precio por unidad ($)</label>
                <input id="p-precio" type="number" name="precio" value="{{ old('precio', $product->precio) }}" min="0" step="0.01" class="f-input">
            </div>
            <div>
                <label for="p-unidades" class="f-label">Unidades por paquete</label>
                <input id="p-unidades" type="number" name="unidades_por_paquete" value="{{ old('unidades_por_paquete', $product->unidades_por_paquete) }}" min="1" step="1" class="f-input">
            </div>
            <div class="flex flex-col justify-end gap-3">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input id="p-visible" type="checkbox" name="visible" value="1" {{ old('visible', $product->visible) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#CC0000]">
                    <span class="text-sm font-medium text-slate-700">Visible en el sitio</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input id="p-destacado" type="checkbox" name="destacado" value="1" {{ old('destacado', $product->destacado) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#CC0000]">
                    <span class="text-sm font-medium text-slate-700">Destacado</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input id="p-cotizacion" type="checkbox" name="solicitar_cotizacion" value="1" {{ old('solicitar_cotizacion', $product->solicitar_cotizacion) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#CC0000]">
                    <span class="text-sm font-medium text-slate-700">Solicitar cotizacion</span>
                </label>
            </div>
        </div>

        <hr class="border-slate-100">

        {{-- Ficha técnica --}}
        <div>
            <span class="sec-label">Ficha técnica</span>
            @if($product->ficha_tecnica)
            <div class="flex items-center gap-3 mt-2 mb-3 p-3 bg-slate-50 rounded-lg border border-slate-200">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <a href="{{ Storage::url($product->ficha_tecnica) }}" target="_blank" class="text-sm text-slate-600 hover:underline flex-1 truncate">Ver archivo actual</a>
                <label class="flex items-center gap-1.5 text-sm text-red-500 cursor-pointer">
                    <input type="checkbox" name="remove_ficha" value="1" class="accent-red-500"> Eliminar
                </label>
            </div>
            @endif
            <label class="upload-zone block cursor-pointer" for="p-ficha">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p>{{ $product->ficha_tecnica ? 'Reemplazar archivo' : 'Seleccionar archivo' }}</p>
                <input id="p-ficha" type="file" name="ficha_tecnica" class="hidden" accept=".pdf,.xlsx,.xls,.doc,.docx">
            </label>
            <p class="upload-hint"><b>Formatos:</b> PDF, Excel, Word &nbsp;·&nbsp; <b>Peso máximo:</b> 10 MB</p>
        </div>

        <hr class="border-slate-100">

        {{-- Imágenes existentes --}}
        <div>
            <span class="sec-label">Imágenes actuales</span>
            @if($product->images->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3 mb-4" id="existing-images">
                @foreach($product->images as $img)
                <div class="relative border border-slate-200 rounded-lg overflow-hidden bg-white" id="img-{{ $img->id }}">
                    <img src="{{ Storage::url($img->image) }}" class="w-full h-28 object-contain bg-slate-50">
                    <div class="p-2 space-y-1.5">
                        <label class="flex items-center gap-1.5 text-xs cursor-pointer">
                            <input type="radio" name="cover_image" value="{{ $img->id }}" {{ $img->is_cover ? 'checked' : '' }} class="accent-[#CC0000]">
                            <span class="text-slate-600">Portada</span>
                        </label>
                        <div class="flex items-center gap-1">
                            <span class="text-xs text-slate-400">Orden:</span>
                            <input type="text" name="image_orden[{{ $img->id }}]" value="{{ $img->orden }}"
                                   class="w-14 border border-slate-200 rounded px-1.5 py-0.5 text-xs f-input-mono focus:outline-none focus:border-[#CC0000]">
                        </div>
                        <button type="button" onclick="deleteImage({{ $img->id }})"
                                class="text-xs text-red-400 hover:text-red-600 cursor-pointer transition">Eliminar</button>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-400 mt-2 mb-3">Sin imágenes cargadas.</p>
            @endif

            <span class="sec-label block mt-1">Agregar imágenes</span>
            <label class="upload-zone block cursor-pointer mt-2" for="images-add">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p>Seleccionar imágenes <span class="text-xs">(múltiple)</span></p>
                <input type="file" name="images[]" id="images-add" multiple accept="image/*" class="hidden" onchange="previewNewImages(this)">
            </label>
            <p class="upload-hint"><b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Tamaño ideal:</b> 800×800 px &nbsp;·&nbsp; <b>Peso máx:</b> 5 MB c/u</p>
            <div id="new-images-preview" class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3"></div>
            <input type="hidden" name="cover_index" id="cover-index" value="">
        </div>

        <hr class="border-slate-100">

        {{-- Características --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="sec-label">Características</span>
                <button type="button" onclick="addCharacteristic()" class="btn btn-success btn-xs">+ Agregar fila</button>
            </div>
            <div id="characteristics-list" class="space-y-2">
                <div class="grid grid-cols-12 gap-2 text-xs font-semibold text-slate-400 px-1">
                    <div class="col-span-4">Nombre</div>
                    <div class="col-span-5">Valor</div>
                    <div class="col-span-2">Orden</div>
                    <div class="col-span-1"></div>
                </div>
                @foreach($product->characteristics as $char)
                <div class="grid grid-cols-12 gap-2 items-center characteristic-row">
                    <div class="col-span-4"><input type="text" name="caracteristicas[{{ $loop->index }}][nombre]" value="{{ $char->nombre }}" class="f-input text-sm py-1.5"></div>
                    <div class="col-span-5"><input type="text" name="caracteristicas[{{ $loop->index }}][valor]" value="{{ $char->valor }}" class="f-input text-sm py-1.5"></div>
                    <div class="col-span-2"><input type="text" name="caracteristicas[{{ $loop->index }}][orden]" value="{{ $char->orden }}" class="f-input text-sm py-1.5 f-input-mono"></div>
                    <div class="col-span-1 flex justify-center">
                        <button type="button" onclick="this.closest('.characteristic-row').remove()" class="text-slate-300 hover:text-red-400 cursor-pointer text-xl leading-none transition">×</button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>

<script>
let charCount = {{ $product->characteristics->count() }};

function addCharacteristic(nombre = '', valor = '', orden = '') {
    const i = charCount++;
    const div = document.createElement('div');
    div.className = 'grid grid-cols-12 gap-2 items-center characteristic-row';
    div.innerHTML = `
        <div class="col-span-4"><input type="text" name="caracteristicas[${i}][nombre]" value="${nombre}" placeholder="Ej: Medida" class="f-input text-sm py-1.5"></div>
        <div class="col-span-5"><input type="text" name="caracteristicas[${i}][valor]" value="${valor}" placeholder="Ej: 1/4 x 3/8" class="f-input text-sm py-1.5"></div>
        <div class="col-span-2"><input type="text" name="caracteristicas[${i}][orden]" value="${orden}" placeholder="aa" class="f-input text-sm py-1.5 f-input-mono"></div>
        <div class="col-span-1 flex justify-center"><button type="button" onclick="this.closest('.characteristic-row').remove()" class="text-slate-300 hover:text-red-400 cursor-pointer text-xl leading-none transition">×</button></div>
    `;
    document.getElementById('characteristics-list').appendChild(div);
}

function previewNewImages(input) {
    const container = document.getElementById('new-images-preview');
    container.innerHTML = '';
    Array.from(input.files).forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.className = 'relative border border-slate-200 rounded-lg overflow-hidden bg-white';
            div.innerHTML = `
                <img src="${e.target.result}" alt="Nueva imagen" class="w-full h-28 object-contain bg-slate-50">
                <div class="p-2"><label class="flex items-center gap-1.5 text-xs cursor-pointer"><input type="radio" name="new_cover_radio" value="${i}" onchange="document.getElementById('cover-index').value=${i}" class="accent-[#CC0000]"> <span class="text-slate-600">Portada</span></label></div>
            `;
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

function deleteImage(id) {
    if (!confirm('¿Eliminar esta imagen?')) return;
    fetch(`/admin/products/image/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    }).then(r => r.json()).then(d => { if (d.success) document.getElementById('img-' + id)?.remove(); });
}
</script>
@endsection
