@extends('layouts.admin')
@section('content')
@php
    $urlPublica = ['home' => route('home'), 'calidad' => route('calidad'), 'res-18-25' => route('res-18-25'), 'experiencia-de-usuario' => route('experiencia')][$slug];
@endphp
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', ['titulo' => $titulo])

    <form method="POST" action="{{ route('admin.paginas.update', $slug) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        @if($slug === 'home')
            @php
                $iconosStats = \App\Http\Controllers\Admin\PaginaController::ICONOS_STATS;
                $statsFilas = collect(array_values(old('stats', $pagina->extra('stats') ?: \App\Http\Controllers\Admin\PaginaController::STATS_DEFAULT)))
                    ->map(fn ($s, $i) => [
                        'key'       => 'f' . $i,
                        'icono'     => $s['icono'] ?? array_key_first($iconosStats),
                        'preview'   => \App\Http\Controllers\Admin\PaginaController::iconoStatUrl($s['icono'] ?? null),
                        'destacado' => $s['destacado'] ?? '',
                        'texto'     => $s['texto'] ?? '',
                    ])->values();
                $iconosPredefinidos = collect($iconosStats)->map(fn ($label, $clave) => [
                    'clave' => $clave, 'label' => $label, 'url' => asset("img/icons/{$clave}.svg"),
                ])->values();
            @endphp

            <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-4">
                <span class="sec-label">Hero</span>
                <p class="text-sm text-slate-500">El título, el texto y la imagen o video del encabezado se cargan en <a href="{{ route('sliders.index') }}" class="text-[#222969] hover:underline">Sliders</a>. Si hay más de uno, rotan automáticamente.</p>
            </div>

            <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-4">
                <span class="sec-label">Bloque "Experiencia" (estadísticas)</span>
                <div>
                    <label for="h-stats-titulo" class="f-label">Frase de la derecha</label>
                    <input id="h-stats-titulo" type="text" name="stats_titulo" value="{{ old('stats_titulo', $pagina->extra('stats_titulo')) }}" class="f-input" placeholder="Experiencia que protege. Innovación que impulsa.">
                </div>
                <div x-data="statsEditor(@js($statsFilas), @js($iconosPredefinidos))" class="space-y-3">
                    <template x-for="(s, i) in filas" :key="s.key">
                        <div class="border border-slate-100 rounded-lg p-3 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                            <div class="md:col-span-4">
                                <span class="f-label">Ícono</span>
                                <div class="flex items-center gap-3">
                                    <span class="size-14 shrink-0 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-center overflow-hidden">
                                        <img :src="s.preview" alt="" class="max-w-10 max-h-10 object-contain">
                                    </span>
                                    <div class="min-w-0 flex-1 space-y-1.5">
                                        <input type="hidden" :name="`stats[${s.key}][icono]`" :value="s.icono">
                                        <select class="f-select !py-1.5 text-xs" :aria-label="`Ícono predefinido fila ${i + 1}`" @change="elegirPredefinido(s, $event)">
                                            <option value="">Elegir predefinido…</option>
                                            <template x-for="p in predefinidos" :key="p.clave">
                                                <option :value="p.clave" x-text="p.label" :selected="s.icono === p.clave && !s.subido"></option>
                                            </template>
                                        </select>
                                        <input type="file" :name="`stats[${s.key}][icono_archivo]`" accept=".svg,.png,.jpg,.jpeg,.webp" :aria-label="`Subir ícono fila ${i + 1}`"
                                               class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200"
                                               @change="subir(s, $event)">
                                    </div>
                                </div>
                            </div>
                            <div class="md:col-span-3">
                                <label :for="`h-stat-dest-${s.key}`" class="f-label">Destacado (en azul)</label>
                                <input :id="`h-stat-dest-${s.key}`" type="text" :name="`stats[${s.key}][destacado]`" x-model="s.destacado" maxlength="80" class="f-input" placeholder="+50 años">
                            </div>
                            <div class="md:col-span-4">
                                <label :for="`h-stat-texto-${s.key}`" class="f-label">Texto</label>
                                <input :id="`h-stat-texto-${s.key}`" type="text" :name="`stats[${s.key}][texto]`" x-model="s.texto" maxlength="160" class="f-input" placeholder="de experiencia en la industria">
                            </div>
                            <div class="md:col-span-1 flex md:flex-col items-center justify-end gap-1 pb-1">
                                <button type="button" @click="mover(i, -1)" :disabled="i === 0" class="text-slate-400 hover:text-slate-700 disabled:opacity-30 cursor-pointer" title="Subir">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                </button>
                                <button type="button" @click="mover(i, 1)" :disabled="i === filas.length - 1" class="text-slate-400 hover:text-slate-700 disabled:opacity-30 cursor-pointer" title="Bajar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <button type="button" @click="filas.splice(i, 1)" class="tbl-del cursor-pointer" title="Quitar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                    <p x-show="filas.length === 0" class="text-sm text-slate-400">Sin estadísticas: si guardás así, la home muestra las 3 de ejemplo.</p>
                    <button type="button" @click="agregar()" class="btn btn-ghost btn-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Agregar estadística
                    </button>
                </div>
                <p class="f-hint">Ícono: subí un SVG o PNG cuadrado (ideal 48×48 px, máx. 2 MB) o elegí uno predefinido. Las filas sin destacado ni texto no se guardan.</p>
                <script>
                    function statsEditor(filas, predefinidos) {
                        let n = 0;
                        return {
                            filas: filas.map(f => ({ ...f, subido: !predefinidos.some(p => p.clave === f.icono) })),
                            predefinidos,
                            agregar() {
                                const p = predefinidos[0];
                                this.filas.push({ key: 'n' + Date.now() + (n++), icono: p.clave, preview: p.url, subido: false, destacado: '', texto: '' });
                            },
                            mover(i, d) {
                                const [f] = this.filas.splice(i, 1);
                                this.filas.splice(i + d, 0, f);
                            },
                            elegirPredefinido(s, e) {
                                const p = predefinidos.find(p => p.clave === e.target.value);
                                if (!p) return;
                                s.icono = p.clave; s.preview = p.url; s.subido = false;
                                const file = e.target.closest('div').querySelector('input[type=file]');
                                if (file) file.value = '';
                            },
                            subir(s, e) {
                                const f = e.target.files[0];
                                if (!f) return;
                                s.preview = URL.createObjectURL(f);
                                s.subido = true;
                                const select = e.target.closest('div').querySelector('select');
                                if (select) select.value = '';
                            },
                        };
                    }
                </script>
            </div>

            <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-4">
                <span class="sec-label">Productos destacados</span>
                <div>
                    <label for="h-cat" class="f-label">Categoría que se muestra en la home</label>
                    <select id="h-cat" name="categoria_destacada_id" class="f-select">
                        <option value="">— Automática (primera categoría con venta online) —</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" @selected((string) old('categoria_destacada_id', $pagina->extra('categoria_destacada_id')) === (string) $cat->id)>{{ $cat->title }}</option>
                        @endforeach
                    </select>
                    <p class="f-hint">Se muestran 4 productos de esa categoría, primero los marcados como <b>Destacado</b>.</p>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-4">
                <span class="sec-label">Banner "Conocé nuestros distribuidores"</span>
                <div>
                    <label for="h-dist-titulo" class="f-label">Título</label>
                    <input id="h-dist-titulo" type="text" name="distribuidores_titulo" value="{{ old('distribuidores_titulo', $pagina->extra('distribuidores_titulo')) }}" class="f-input" placeholder="Conocé nuestros distribuidores">
                </div>
                @include('partials.admin.archivo', [
                    'name' => 'distribuidores_imagen', 'label' => 'Imagen de fondo', 'actual' => $pagina->extra('distribuidores_imagen'),
                    'hint' => '<b>Tamaño ideal:</b> 2450×500 px &nbsp;·&nbsp; <b>Peso máx:</b> 5 MB',
                ])
            </div>
        @else
            <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
                @if($slug !== 'res-18-25')
                    <div>
                        <label for="pg-titulo" class="f-label">Título</label>
                        <input id="pg-titulo" type="text" name="titulo" value="{{ old('titulo', $pagina->titulo) }}" class="f-input"
                               placeholder="{{ $slug === 'calidad' ? 'Compromiso de calidad' : 'Opcional: se muestra arriba del formulario' }}">
                    </div>
                @endif
                <div>
                    <label for="pg-texto" class="f-label">Texto</label>
                    <textarea id="pg-texto" name="texto" rows="6" class="f-textarea" data-editor="220">{{ old('texto', $pagina->texto) }}</textarea>
                    @if($slug === 'experiencia-de-usuario')
                        <p class="f-hint">Opcional. Las solicitudes que llegan desde esta página se ven en <a href="{{ route('admin.solicitudes-certificado.index') }}" class="text-[#222969] hover:underline">Solicitudes de certificado</a>.</p>
                    @endif
                </div>
                @if($slug !== 'experiencia-de-usuario')
                    @include('partials.admin.archivo', [
                        'name' => 'imagen', 'label' => $slug === 'res-18-25' ? 'Imagen (portada del video)' : 'Imagen', 'actual' => $pagina->imagen,
                        'hint' => '<b>Tamaño ideal:</b> 1200×' . ($slug === 'res-18-25' ? '960' : '900') . ' px &nbsp;·&nbsp; <b>Peso máx:</b> 5 MB',
                    ])
                @endif

                @if($slug === 'res-18-25')
                    @php $videoEsArchivo = $pagina->video && ! preg_match('#^https?://#', $pagina->video); @endphp
                    <div class="border-t border-slate-100 pt-5 space-y-4">
                        <span class="sec-label">Video</span>
                        <div>
                            <label for="pg-video-url" class="f-label">Link de YouTube o Vimeo</label>
                            <input id="pg-video-url" type="url" name="video_url" value="{{ old('video_url', $videoEsArchivo ? '' : $pagina->video) }}" class="f-input" placeholder="https://www.youtube.com/watch?v=…">
                        </div>
                        <div>
                            <label for="pg-video-archivo" class="f-label">…o subir un archivo de video</label>
                            @if($videoEsArchivo)
                                <div class="flex items-center gap-3 mb-2 p-2.5 bg-slate-50 rounded-lg border border-slate-200 text-sm">
                                    <a href="{{ Storage::url($pagina->video) }}" target="_blank" class="text-[#222969] hover:underline flex-1">Ver video actual</a>
                                    <label class="flex items-center gap-1.5 text-red-500 cursor-pointer"><input type="checkbox" name="remove_video" value="1" class="accent-red-500"> Quitar</label>
                                </div>
                            @endif
                            <input id="pg-video-archivo" type="file" name="video_archivo" accept="video/mp4,video/webm" class="file-input">
                            <p class="upload-hint"><b>Formatos:</b> MP4 o WebM &nbsp;·&nbsp; <b>Peso máx:</b> 50 MB. Para videos largos conviene YouTube.</p>
                        </div>
                    </div>
                @endif
            </div>

            @if($slug === 'calidad')
                @php $cantDocs = \App\Models\Documento::seccion('calidad')->count(); @endphp
                <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="sec-label">Documentos descargables</span>
                        <p class="text-sm text-slate-500 mt-1">Se listan debajo del texto de la página. Hay {{ $cantDocs }} {{ $cantDocs === 1 ? 'documento cargado' : 'documentos cargados' }}.</p>
                    </div>
                    <a href="{{ route('admin.documentos.index', ['seccion' => 'calidad']) }}" class="btn btn-ghost btn-sm">Administrar documentos</a>
                </div>
            @endif
        @endif

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ $urlPublica }}" target="_blank" class="btn btn-ghost">Ver en el sitio</a>
        </div>
    </form>
</div>
@endsection
