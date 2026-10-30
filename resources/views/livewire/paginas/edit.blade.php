@extends('layouts.admin')
@section('content')
@php
    $urlPublica = ['home' => route('home'), 'calidad' => route('calidad'), 'res-18-25' => route('res-18-25'), 'experiencia-de-usuario' => route('experiencia')][$slug];
@endphp
<div class="space-y-6 animate-fadeIn max-w-4xl">
    @include('partials.admin.encabezado', ['titulo' => $titulo])

    <form method="POST" action="{{ route('admin.paginas.update', $slug) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        @if($slug === 'home')
            @php
                $stats = old('stats', $pagina->extra('stats', []));
                $stats = array_pad($stats, 3, ['icono' => 'experiencia', 'destacado' => '', 'texto' => '']);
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
                @foreach($stats as $i => $s)
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-3">
                            <label for="h-stat-icono-{{ $i }}" class="f-label">Ícono</label>
                            <select id="h-stat-icono-{{ $i }}" name="stats[{{ $i }}][icono]" class="f-select">
                                @foreach(\App\Http\Controllers\Admin\PaginaController::ICONOS_STATS as $clave => $label)
                                    <option value="{{ $clave }}" @selected(($s['icono'] ?? '') === $clave)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <label for="h-stat-dest-{{ $i }}" class="f-label">Destacado (en azul)</label>
                            <input id="h-stat-dest-{{ $i }}" type="text" name="stats[{{ $i }}][destacado]" value="{{ $s['destacado'] ?? '' }}" class="f-input" placeholder="+50 años">
                        </div>
                        <div class="md:col-span-6">
                            <label for="h-stat-texto-{{ $i }}" class="f-label">Texto</label>
                            <input id="h-stat-texto-{{ $i }}" type="text" name="stats[{{ $i }}][texto]" value="{{ $s['texto'] ?? '' }}" class="f-input" placeholder="de experiencia en la industria">
                        </div>
                    </div>
                @endforeach
                <p class="f-hint">Dejá una fila vacía para ocultarla.</p>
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
        @endif

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ $urlPublica }}" target="_blank" class="btn btn-ghost">Ver en el sitio</a>
        </div>
    </form>
</div>
@endsection
