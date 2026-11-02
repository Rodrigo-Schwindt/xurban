@extends('layouts.admin')
@section('content')
@php
    $editando = $product->exists;
    $features = old('features') ? collect(old('features')) : $product->features->map(fn ($f) => ['texto' => $f->texto, 'orden' => $f->orden, 'icono_actual' => $f->icono]);
    $caracteristicas = old('caracteristicas') ? collect(old('caracteristicas')) : $product->characteristics->map(fn ($c) => ['nombre' => $c->nombre, 'valor' => $c->valor, 'orden' => $c->orden, 'imagen_actual' => $c->imagen]);
    $variantesIni = old('variantes_json') ? json_decode(old('variantes_json'), true) : ($product->variantes ?: ['columnas' => [], 'filas' => []]);
    $usosSel = collect(old('usos', $product->usos->pluck('id')->all()))->map(fn ($v) => (int) $v)->all();
@endphp
<div class="animate-fadeIn bg-white border border-slate-100 rounded-xl shadow-sm p-6 md:p-8 space-y-8">

    <div class="flex items-center gap-3">
        <a href="{{ route('products.index') }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="text-xl font-semibold text-slate-800">{{ $editando ? $product->title : 'Nuevo producto' }}</h2>
        @if($editando && $product->visible)
            <a href="{{ route('producto.detalle', $product->id) }}" target="_blank" class="ml-auto btn btn-ghost btn-sm">Ver en el sitio</a>
        @endif
    </div>

    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ $editando ? route('products.update', $product->id) : route('products.store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @if($editando) @method('PUT') @endif

        {{-- Datos generales --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="p-title" class="f-label">Título <span class="text-red-400">*</span></label>
                <input id="p-title" type="text" name="title" value="{{ old('title', $product->title) }}" required class="f-input">
            </div>
            <div>
                <label for="p-codigo" class="f-label">Código</label>
                <input id="p-codigo" type="text" name="codigo" value="{{ old('codigo', $product->codigo) }}" class="f-input f-input-mono" placeholder="30350001">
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
                <label for="p-precio" class="f-label">Precio tienda online ($ pesos, IVA incluido)</label>
                <input id="p-precio" type="number" name="precio" value="{{ old('precio', $product->precio) }}" min="0" step="0.01" class="f-input">
                <p class="f-hint">Lo paga el público en la tienda. Sin precio (o con "Solicitar cotización") se muestra <b>Consultar</b>.</p>
            </div>
            <div>
                <label for="p-precio-usd" class="f-label">Precio distribuidores (USD de lista, sin IVA)</label>
                <input id="p-precio-usd" type="number" name="precio_usd" value="{{ old('precio_usd', $product->precio_usd) }}" min="0" step="0.01" class="f-input">
                <p class="f-hint">En la zona privada se le aplican los descuentos de cada cliente. Sin precio el distribuidor ve "Consultar precio".</p>
            </div>
            <div>
                <label for="p-iva" class="f-label">Alícuota de IVA (pedidos de distribuidores)</label>
                <select id="p-iva" name="iva" class="f-select">
                    @foreach(['21' => '21%', '10.5' => '10,5%', '27' => '27%', '0' => 'Exento'] as $valor => $label)
                        <option value="{{ $valor }}" @selected((float) old('iva', $product->iva ?? 21) === (float) $valor)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="p-unidades" class="f-label">Unidades por paquete</label>
                <input id="p-unidades" type="number" name="unidades_por_paquete" value="{{ old('unidades_por_paquete', $product->unidades_por_paquete) }}" min="1" step="1" class="f-input">
            </div>
            <div class="md:col-span-2 flex flex-wrap gap-x-8 gap-y-3">
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="visible" value="1" {{ old('visible', $editando ? $product->visible : true) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#222969]">
                    <span class="text-sm font-medium text-slate-700">Visible en el sitio</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="con_stock" value="1" {{ old('con_stock', $editando ? $product->con_stock : true) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#222969]">
                    <span class="text-sm font-medium text-slate-700">Con stock</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="destacado" value="1" {{ old('destacado', $product->destacado) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#222969]">
                    <span class="text-sm font-medium text-slate-700">Destacado (se muestra primero en la home)</span>
                </label>
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" name="solicitar_cotizacion" value="1" {{ old('solicitar_cotizacion', $product->solicitar_cotizacion) ? 'checked' : '' }} class="w-4 h-4 rounded accent-[#222969]">
                    <span class="text-sm font-medium text-slate-700">Solicitar cotización (botón Consultar)</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <label for="p-descripcion" class="f-label">Descripción</label>
                <textarea id="p-descripcion" name="descripcion" rows="4" class="f-textarea" data-editor="160">{{ old('descripcion', $product->descripcion) }}</textarea>
            </div>
        </div>

        {{-- Usos --}}
        <hr class="border-slate-100">
        <div>
            <div class="flex items-center justify-between">
                <span class="sec-label">Usos (filtro "Usos" del catálogo)</span>
                <a href="{{ route('admin.usos.index') }}" class="text-xs text-[#222969] hover:underline">Administrar usos</a>
            </div>
            @if($usos->isEmpty())
                <p class="text-sm text-slate-400 mt-2">Todavía no hay usos cargados.</p>
            @else
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($usos as $uso)
                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 text-sm cursor-pointer has-[:checked]:border-[#222969] has-[:checked]:bg-[#222969]/5">
                            <input type="checkbox" name="usos[]" value="{{ $uso->id }}" @checked(in_array($uso->id, $usosSel, true)) class="accent-[#222969]">
                            {{ $uso->title }}
                        </label>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Imágenes --}}
        <hr class="border-slate-100">
        <div>
            <span class="sec-label">Imágenes</span>
            @if($product->images->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3 mb-4">
                @foreach($product->images as $img)
                <div class="relative border border-slate-200 rounded-lg overflow-hidden bg-white" id="img-{{ $img->id }}">
                    <img src="{{ Storage::url($img->image) }}" alt="" class="w-full h-28 object-contain bg-slate-50">
                    <div class="p-2 space-y-1.5">
                        <label class="flex items-center gap-1.5 text-xs cursor-pointer">
                            <input type="radio" name="cover_image" value="{{ $img->id }}" {{ $img->is_cover ? 'checked' : '' }} class="accent-[#222969]">
                            <span class="text-slate-600">Portada</span>
                        </label>
                        <div class="flex items-center gap-1">
                            <span class="text-xs text-slate-400">Orden:</span>
                            <input type="text" name="image_orden[{{ $img->id }}]" value="{{ $img->orden }}" aria-label="Orden de la imagen"
                                   class="w-14 border border-slate-200 rounded px-1.5 py-0.5 text-xs f-input-mono focus:outline-none focus:border-[#222969]">
                        </div>
                        <button type="button" onclick="deleteImage({{ $img->id }})" class="text-xs text-red-400 hover:text-red-600 cursor-pointer transition">Eliminar</button>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
            <label class="upload-zone block cursor-pointer mt-2" for="images-add">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p>Agregar imágenes <span class="text-xs">(múltiple)</span></p>
                <input type="file" name="images[]" id="images-add" multiple accept="image/*" class="hidden" onchange="previewNewImages(this)">
            </label>
            <p class="upload-hint"><b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Tamaño ideal:</b> 800×800 px, fondo blanco &nbsp;·&nbsp; <b>Peso máx:</b> 4 MB c/u</p>
            <div id="new-images-preview" class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3"></div>
            <input type="hidden" name="cover_index" id="cover-index" value="">
        </div>

        {{-- Descargas --}}
        <hr class="border-slate-100">
        <div>
            <span class="sec-label">Descargas de la ficha (también se usan en RES 18/25)</span>
            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach(\App\Models\Product::DESCARGAS as $campo => $label)
                    <div class="border border-slate-200 rounded-lg p-3">
                        <label for="p-{{ $campo }}" class="f-label">{{ $label }}</label>
                        @if($product->{$campo})
                            <div class="flex items-center gap-3 mb-2 text-sm">
                                <a href="{{ Storage::url($product->{$campo}) }}" target="_blank" class="text-[#222969] hover:underline truncate flex-1">Ver archivo actual</a>
                                <label class="flex items-center gap-1.5 text-red-500 cursor-pointer">
                                    <input type="checkbox" name="remove_{{ $campo }}" value="1" class="accent-red-500"> Quitar
                                </label>
                            </div>
                        @endif
                        <input id="p-{{ $campo }}" type="file" name="{{ $campo }}" accept=".pdf,.xlsx,.xls,.doc,.docx,.jpg,.jpeg,.png" class="file-input">
                    </div>
                @endforeach
            </div>
            <p class="upload-hint"><b>Formatos:</b> PDF, Word, Excel o imagen &nbsp;·&nbsp; <b>Peso máximo:</b> 10 MB</p>
        </div>

        {{-- Atributos destacados --}}
        <hr class="border-slate-100">
        <div>
            <div class="flex items-center justify-between mb-1">
                <span class="sec-label">Atributos destacados (ícono + texto, ej. "Enganche dorsal")</span>
                <button type="button" onclick="addFeature()" class="btn btn-success btn-xs">+ Agregar</button>
            </div>
            <div id="features-list" class="space-y-2 mt-2">
                @foreach($features as $i => $f)
                <div class="grid grid-cols-12 gap-2 items-center feature-row">
                    <div class="col-span-1">
                        @if(! empty($f['icono_actual']))
                            <img src="{{ Storage::url($f['icono_actual']) }}" alt="" class="h-9 w-9 rounded-full object-contain bg-slate-50 border border-slate-200">
                        @endif
                        <input type="hidden" name="features[{{ $i }}][icono_actual]" value="{{ $f['icono_actual'] ?? '' }}">
                    </div>
                    <div class="col-span-5"><input type="text" name="features[{{ $i }}][texto]" value="{{ $f['texto'] ?? '' }}" class="f-input text-sm py-1.5" aria-label="Texto"></div>
                    <div class="col-span-4"><input type="file" name="features[{{ $i }}][icono]" accept="image/*" class="file-input text-xs" aria-label="Ícono"></div>
                    <div class="col-span-1"><input type="text" name="features[{{ $i }}][orden]" value="{{ $f['orden'] ?? '' }}" class="f-input text-sm py-1.5 f-input-mono" aria-label="Orden"></div>
                    <div class="col-span-1 flex justify-center"><button type="button" onclick="this.closest('.feature-row').remove()" class="text-slate-300 hover:text-red-400 cursor-pointer text-xl leading-none" aria-label="Quitar">×</button></div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Tabla técnica --}}
        <hr class="border-slate-100">
        <div>
            <div class="flex items-center justify-between mb-1">
                <span class="sec-label">Tabla técnica (cada fila es una columna de la tabla; el valor puede ser texto o un ícono)</span>
                <button type="button" onclick="addCharacteristic()" class="btn btn-success btn-xs">+ Agregar fila</button>
            </div>
            <div id="characteristics-list" class="space-y-2 mt-2">
                <div class="grid grid-cols-12 gap-2 text-xs font-semibold text-slate-400 px-1">
                    <div class="col-span-3">Columna</div>
                    <div class="col-span-3">Valor</div>
                    <div class="col-span-4">Ícono (opcional)</div>
                    <div class="col-span-1">Orden</div>
                    <div class="col-span-1"></div>
                </div>
                @foreach($caracteristicas as $i => $c)
                <div class="grid grid-cols-12 gap-2 items-center characteristic-row">
                    <div class="col-span-3"><input type="text" name="caracteristicas[{{ $i }}][nombre]" value="{{ $c['nombre'] ?? '' }}" class="f-input text-sm py-1.5" aria-label="Columna"></div>
                    <div class="col-span-3"><input type="text" name="caracteristicas[{{ $i }}][valor]" value="{{ $c['valor'] ?? '' }}" class="f-input text-sm py-1.5" aria-label="Valor"></div>
                    <div class="col-span-4 flex items-center gap-2">
                        @if(! empty($c['imagen_actual']))
                            <img src="{{ Storage::url($c['imagen_actual']) }}" alt="" class="h-8 w-auto max-w-[48px] object-contain">
                        @endif
                        <input type="hidden" name="caracteristicas[{{ $i }}][imagen_actual]" value="{{ $c['imagen_actual'] ?? '' }}">
                        <input type="file" name="caracteristicas[{{ $i }}][imagen]" accept="image/*" class="file-input text-xs" aria-label="Ícono">
                    </div>
                    <div class="col-span-1"><input type="text" name="caracteristicas[{{ $i }}][orden]" value="{{ $c['orden'] ?? '' }}" class="f-input text-sm py-1.5 f-input-mono" aria-label="Orden"></div>
                    <div class="col-span-1 flex justify-center"><button type="button" onclick="this.closest('.characteristic-row').remove()" class="text-slate-300 hover:text-red-400 cursor-pointer text-xl leading-none" aria-label="Quitar">×</button></div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Tabla de variantes (familias de Izajes): reemplaza a la tabla técnica en la ficha --}}
        <hr class="border-slate-100">
        <div x-data="editorVariantes(@js($variantesIni))">
            <input type="hidden" name="variantes_json" :value="json()">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                <span class="sec-label">Tabla de variantes (familia de productos: cada fila es un código con sus datos)</span>
                <div class="flex gap-2">
                    <button type="button" @click="pegando = ! pegando" class="btn btn-ghost btn-xs">Pegar desde Excel</button>
                    <button type="button" @click="agregarColumna()" class="btn btn-ghost btn-xs">+ Columna</button>
                    <button type="button" @click="agregarFila()" class="btn btn-success btn-xs" :disabled="! columnas.length">+ Fila</button>
                </div>
            </div>
            <p class="text-xs text-slate-400">Si el producto tiene variantes se muestra como familia: tarjeta sin código en el listado y esta tabla en la ficha (en lugar de la tabla técnica). Las columnas seguidas con el mismo "grupo" comparten un título arriba, ej. "Capacidad nominal (kg)" sobre Tiro D. / Lazo / "U". El ancho (px) es opcional; si todas las columnas lo tienen, se respeta exacto.</p>

            <div x-show="pegando" x-cloak class="mt-3 p-3 rounded-lg bg-slate-50 border border-slate-100 space-y-2">
                <label for="variantes-pegado" class="block text-xs text-slate-500">Copiá las celdas en Excel y pegalas acá. Si todavía no hay columnas, la primera fila se usa como títulos.</label>
                <textarea id="variantes-pegado" x-model="pegado" rows="5" class="f-input text-xs font-mono" placeholder="81000101-SAG	Esl. Mult. 1R Argolla-Gancho	1000	800	2000	60401000"></textarea>
                <label class="flex items-center gap-2 text-xs text-slate-600"><input type="checkbox" x-model="reemplazar" class="accent-[#222969]"> Reemplazar las filas actuales</label>
                <button type="button" @click="importar()" class="btn btn-primary btn-xs">Importar filas</button>
            </div>

            <template x-if="columnas.length">
                <div class="mt-3 overflow-x-auto">
                    <table class="text-sm border-separate border-spacing-1">
                        <thead>
                            <tr class="text-xs text-slate-400">
                                <th class="text-left font-semibold w-14 pr-2">Título</th>
                                <template x-for="(c, ci) in columnas" :key="'t' + ci">
                                    <th class="min-w-[140px]">
                                        <div class="flex items-center gap-1">
                                            <input type="text" x-model="c.titulo" placeholder="Ej: Código" class="f-input text-sm py-1.5 font-semibold" aria-label="Título de la columna">
                                            <button type="button" @click="quitarColumna(ci)" class="text-slate-300 hover:text-red-400 cursor-pointer text-xl leading-none" aria-label="Quitar columna">×</button>
                                        </div>
                                    </th>
                                </template>
                            </tr>
                            <tr class="text-xs text-slate-400">
                                <th class="text-left font-semibold pr-2">Grupo</th>
                                <template x-for="(c, ci) in columnas" :key="'g' + ci">
                                    <th><input type="text" x-model="c.grupo" placeholder="(opcional)" class="f-input text-xs py-1" aria-label="Grupo de la columna"></th>
                                </template>
                            </tr>
                            <tr class="text-xs text-slate-400">
                                <th class="text-left font-semibold pr-2">Ancho</th>
                                <template x-for="(c, ci) in columnas" :key="'a' + ci">
                                    <th><input type="number" min="40" max="1120" x-model.number="c.ancho" placeholder="px" class="f-input text-xs py-1 f-input-mono" aria-label="Ancho de la columna"></th>
                                </template>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(f, fi) in filas" :key="'f' + fi">
                                <tr>
                                    <td class="text-xs text-slate-400 pr-2">
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="mover(fi, -1)" class="hover:text-slate-700 cursor-pointer" aria-label="Subir">↑</button>
                                            <button type="button" @click="mover(fi, 1)" class="hover:text-slate-700 cursor-pointer" aria-label="Bajar">↓</button>
                                            <button type="button" @click="filas.splice(fi, 1)" class="text-slate-300 hover:text-red-400 cursor-pointer text-lg leading-none" aria-label="Quitar fila">×</button>
                                        </div>
                                    </td>
                                    <template x-for="(c, ci) in columnas" :key="'c' + fi + '-' + ci">
                                        <td><input type="text" x-model="f[ci]" class="f-input text-sm py-1.5" :aria-label="c.titulo || 'Valor'"></td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <p class="mt-1 text-xs text-slate-400" x-text="filas.length + (filas.length === 1 ? ' variante' : ' variantes')"></p>
                </div>
            </template>
        </div>

        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">{{ $editando ? 'Guardar cambios' : 'Crear producto' }}</button>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>

<template id="tpl-feature">
    <div class="grid grid-cols-12 gap-2 items-center feature-row">
        <div class="col-span-1"></div>
        <div class="col-span-5"><input type="text" data-name="texto" placeholder="Ej: Enganche dorsal" class="f-input text-sm py-1.5" aria-label="Texto"></div>
        <div class="col-span-4"><input type="file" data-name="icono" accept="image/*" class="file-input text-xs" aria-label="Ícono"></div>
        <div class="col-span-1"><input type="text" data-name="orden" class="f-input text-sm py-1.5 f-input-mono" aria-label="Orden"></div>
        <div class="col-span-1 flex justify-center"><button type="button" onclick="this.closest('.feature-row').remove()" class="text-slate-300 hover:text-red-400 cursor-pointer text-xl leading-none" aria-label="Quitar">×</button></div>
    </div>
</template>
<template id="tpl-characteristic">
    <div class="grid grid-cols-12 gap-2 items-center characteristic-row">
        <div class="col-span-3"><input type="text" data-name="nombre" placeholder="Ej: Largo (m)" class="f-input text-sm py-1.5" aria-label="Columna"></div>
        <div class="col-span-3"><input type="text" data-name="valor" placeholder="Ej: 3m" class="f-input text-sm py-1.5" aria-label="Valor"></div>
        <div class="col-span-4"><input type="file" data-name="imagen" accept="image/*" class="file-input text-xs" aria-label="Ícono"></div>
        <div class="col-span-1"><input type="text" data-name="orden" class="f-input text-sm py-1.5 f-input-mono" aria-label="Orden"></div>
        <div class="col-span-1 flex justify-center"><button type="button" onclick="this.closest('.characteristic-row').remove()" class="text-slate-300 hover:text-red-400 cursor-pointer text-xl leading-none" aria-label="Quitar">×</button></div>
    </div>
</template>

<script>
function editorVariantes(ini) {
    return {
        columnas: (ini.columnas || []).map(c => ({ titulo: c.titulo || '', grupo: c.grupo || '', ancho: c.ancho || '' })),
        filas: (ini.filas || []).map(f => [...f]),
        pegando: false, pegado: '', reemplazar: false,
        agregarColumna() { this.columnas.push({ titulo: '', grupo: '', ancho: '' }); this.filas.forEach(f => f.push('')); },
        quitarColumna(i) {
            if (! confirm('¿Quitar la columna y sus valores?')) return;
            this.columnas.splice(i, 1); this.filas.forEach(f => f.splice(i, 1));
        },
        agregarFila() { this.filas.push(this.columnas.map(() => '')); },
        mover(i, d) {
            const j = i + d; if (j < 0 || j >= this.filas.length) return;
            [this.filas[i], this.filas[j]] = [this.filas[j], this.filas[i]];
        },
        // Celdas copiadas de Excel: filas separadas por salto de línea y columnas por tabulación
        importar() {
            const lineas = this.pegado.replace(/\r/g, '').split('\n').filter(l => l.trim() !== '').map(l => l.split('\t').map(v => v.trim()));
            if (! lineas.length) return;
            if (! this.columnas.length) {
                this.columnas = lineas.shift().map(t => ({ titulo: t, grupo: '', ancho: '' }));
            } else if (lineas[0].join('|').toLowerCase() === this.columnas.map(c => c.titulo).join('|').toLowerCase()) {
                lineas.shift();
            }
            const n = this.columnas.length;
            const nuevas = lineas.map(l => Array.from({ length: n }, (_, i) => l[i] ?? ''));
            this.filas = this.reemplazar ? nuevas : this.filas.concat(nuevas);
            this.pegado = ''; this.pegando = false;
        },
        json() {
            const columnas = this.columnas.map(c => ({ titulo: c.titulo, grupo: c.grupo || null, ancho: c.ancho ? parseInt(c.ancho) : null }));
            const filas = this.filas.filter(f => f.some(v => String(v ?? '').trim() !== ''));
            return columnas.some(c => c.titulo.trim() !== '') ? JSON.stringify({ columnas, filas }) : '';
        },
    };
}

document.addEventListener('DOMContentLoaded', () => {
    
});

// Índices altos para no chocar con las filas existentes
let filaSeq = 1000;
function agregarFila(tplId, listaId, prefijo) {
    const nodo = document.getElementById(tplId).content.firstElementChild.cloneNode(true);
    const i = filaSeq++;
    nodo.querySelectorAll('[data-name]').forEach(el => el.name = `${prefijo}[${i}][${el.dataset.name}]`);
    document.getElementById(listaId).appendChild(nodo);
}
function addFeature() { agregarFila('tpl-feature', 'features-list', 'features'); }
function addCharacteristic() { agregarFila('tpl-characteristic', 'characteristics-list', 'caracteristicas'); }

function previewNewImages(input) {
    const container = document.getElementById('new-images-preview');
    container.innerHTML = '';
    Array.from(input.files).forEach((file, i) => {
        const div = document.createElement('div');
        div.className = 'relative border border-slate-200 rounded-lg overflow-hidden bg-white';
        const img = document.createElement('img');
        img.className = 'w-full h-28 object-contain bg-slate-50';
        img.alt = 'Nueva imagen';
        img.src = URL.createObjectURL(file);
        div.appendChild(img);
        div.insertAdjacentHTML('beforeend', `<div class="p-2"><label class="flex items-center gap-1.5 text-xs cursor-pointer"><input type="radio" name="new_cover_radio" value="${i}" onchange="document.getElementById('cover-index').value=${i}" class="accent-[#222969]"> <span class="text-slate-600">Portada</span></label></div>`);
        container.appendChild(div);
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
