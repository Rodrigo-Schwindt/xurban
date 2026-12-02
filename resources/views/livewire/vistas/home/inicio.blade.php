<div class="xu-home">
    {{-- ───────── Hero (sliders: imagen o video) ───────── --}}
    @php
        $esVideo = fn ($path) => $path && preg_match('/\.(mp4|webm|ogg)$/i', $path);
    @endphp
    <section class="xu-hero relative h-[420px] md:h-[550px] bg-xu-dark overflow-hidden"
             x-data="{ i: 0, n: {{ max(1, $sliders->count()) }}, t: null,
                       start() { if (this.n > 1) this.t = setInterval(() => this.i = (this.i + 1) % this.n, 7000) } }"
             x-init="start()">
        @forelse($sliders as $slider)
            <div class="absolute inset-0 transition-opacity duration-700" :class="i === {{ $loop->index }} ? 'opacity-100' : 'opacity-0 pointer-events-none'">
                @if($esVideo($slider->image))
                    <video src="{{ Storage::url($slider->image) }}" autoplay muted loop playsinline class="absolute inset-0 size-full object-cover"></video>
                @elseif($slider->image)
                    <img src="{{ Storage::url($slider->image) }}" alt="" class="absolute inset-0 size-full object-cover" @if(! $loop->first) loading="lazy" @endif>
                @endif
                <div class="absolute inset-0" style="background-image: linear-gradient(180deg, #000 0%, rgba(102,102,102,0) 100%), linear-gradient(90deg, rgba(0,0,0,.2), rgba(0,0,0,.2));"></div>

                <div class="xu-hero-content relative h-full max-w-[1224px] mx-auto px-4 xl:px-0 pt-[110px] md:pt-[152px] text-white transition-all duration-700 ease-out motion-reduce:transition-none"
                     :class="i === {{ $loop->index }} ? 'opacity-100 translate-y-0 delay-300' : 'opacity-0 translate-y-6'">
                    @if($slider->title)
                        <h1 class="text-[28px] md:text-[36px] leading-[normal] max-w-[600px]">{{ $slider->title }}</h1>
                    @endif
                    {{-- La descripción se carga con CKEditor: viene como HTML (<p>…</p>) --}}
                    @if(filled(trim(strip_tags(str_replace('&nbsp;', ' ', (string) $slider->description)))))
                        <div class="mt-[17px] text-[16px] leading-[normal] max-w-[480px] [&_p]:m-0 [&_p+p]:mt-2 [&_a]:underline">
                            {!! strip_tags($slider->description, '<p><br><strong><b><em><i><u><a><span>') !!}
                        </div>
                    @endif
                    @if($slider->url)
                        <x-btn :href="$slider->url" class="mt-[22px] w-[170px]" :target="$slider->button_target ?: '_self'">
                            {{ $slider->button_text ?: 'Conocé más' }}
                        </x-btn>
                    @endif
                </div>
            </div>
        @empty
            <div class="xu-hero-content relative h-full max-w-[1224px] mx-auto px-4 xl:px-0 pt-[152px] text-white">
                <h1 class="text-[36px] leading-[normal]">Protección sin límites</h1>
                <p class="mt-[17px] text-[16px] leading-[normal]">Soluciones integrales para trabajo en altura e izaje.</p>
            </div>
        @endforelse

        @if($sliders->count() > 1)
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2">
                @foreach($sliders as $slider)
                    <button type="button" @click="i = {{ $loop->index }}; clearInterval(t); start()"
                            class="h-[6px] rounded-full transition-all cursor-pointer" :class="i === {{ $loop->index }} ? 'w-8 bg-white' : 'w-[6px] bg-white/50'"
                            aria-label="Ir al slide {{ $loop->iteration }}"></button>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ───────── Nuestras categorías ───────── --}}
    @if($categorias->isNotEmpty())
        <section class="bg-xu-gradient py-[50px] md:pb-[88px]">
            <div class="max-w-[1224px] mx-auto px-4 xl:px-0">
                <h2 class="text-[26px] md:text-[32px] leading-[normal] font-semibold text-white">Nuestras categorías</h2>
                <div class="mt-[20px] grid grid-cols-1 sm:grid-cols-2 min-[76.25rem]:grid-cols-3 gap-6">
                    @foreach($categorias as $cat)
                        <a wire:navigate href="{{ route('productos.public', ['category' => $cat->id]) }}"
                           class="group relative block aspect-[4/3] sm:aspect-[392/481] rounded-[4px] overflow-hidden bg-xu-navy">
                            @if($cat->image)
                                <img src="{{ Storage::url($cat->image) }}" alt="{{ $cat->title }}" loading="lazy" class="absolute inset-0 size-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-b from-[rgba(102,102,102,0)] to-[rgba(0,0,0,0.5)]"></div>
                            <p class="absolute inset-x-[5%] bottom-[5.6%] text-center text-[24px] text-white">{{ $cat->title }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ───────── Líneas de vida ───────── --}}
    @if($lineas->isNotEmpty())
        <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[37px]">
            <div class="xu-section-heading flex items-start justify-between gap-4">
                <h2 class="mt-[5px] text-[26px] md:text-[32px] leading-[normal] font-semibold text-[#111010]">Líneas de vida</h2>
                <x-btn variant="outline" :href="route('lineas-vida.index')" wire:navigate class="w-[126px]">Ver todas</x-btn>
            </div>
            <div class="mt-[20px] grid grid-cols-1 sm:grid-cols-2 min-[76.25rem]:grid-cols-3 gap-6">
                @foreach($lineas as $linea)
                    <a wire:navigate href="{{ route('lineas-vida.show', $linea->id) }}" class="group block aspect-[392/294] rounded-[4px] overflow-hidden bg-slate-100">
                        @if($linea->imagen)
                            <img src="{{ Storage::url($linea->imagen) }}" alt="{{ $linea->titulo }}" loading="lazy" class="size-full object-cover group-hover:scale-[1.03] transition-transform duration-500">
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ───────── Experiencia (estadísticas) ───────── --}}
    @php
        $stats = $home->extra('stats') ?: \App\Http\Controllers\Admin\PaginaController::STATS_DEFAULT;
        $statsTitulo = $home->extra('stats_titulo') ?: 'Experiencia que protege. Innovación que impulsa.';
    @endphp
    <section class="mt-[50px] bg-[#f8f8f8]">
        <div class="max-w-[1224px] mx-auto px-4 xl:px-0 py-[32px]">
        <div class="grid grid-cols-1 min-[76.25rem]:grid-cols-[1fr_auto] gap-8 items-center min-[76.25rem]:pl-[104px] min-[76.25rem]:pr-[61px]">
            <ul class="flex flex-col gap-[15px]">
                @foreach($stats as $stat)
                    <li class="xu-stat flex items-center gap-[24px]">
                        <span class="size-[80px] shrink-0 bg-white rounded-[4px] flex items-center justify-center">
                            <img src="{{ \App\Http\Controllers\Admin\PaginaController::iconoStatUrl($stat['icono'] ?? null) }}" alt="" width="48" height="48" class="size-[48px] object-contain">
                        </span>
                        <p class="text-[18px] md:text-[20px] leading-[26px] max-w-[354px]">
                            <span class="text-xu-deep">{{ $stat['destacado'] ?? '' }}</span>
                            <span class="text-black">{{ $stat['texto'] ?? '' }}</span>
                        </p>
                    </li>
                @endforeach
            </ul>
            <p class="text-[26px] md:text-[32px] leading-[41px] font-semibold text-[#111010] min-[76.25rem]:w-[367px]">{{ $statsTitulo }}</p>
        </div>
        </div>
    </section>

    {{-- ───────── Productos destacados de una categoría ───────── --}}
    @if($destacados->isNotEmpty())
        <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[68px]">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-[26px] md:text-[32px] leading-[normal] font-semibold text-[#111010]">{{ $categoriaDestacada->title }}</h2>
            </div>
            <div class="mt-[20px] grid grid-cols-1 sm:grid-cols-2 min-[76.25rem]:grid-cols-4 gap-6">
                @foreach($destacados as $producto)
                    <x-product-card :product="$producto" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ───────── Banner distribuidores ───────── --}}
    @php
        $bannerImg = $home->extra('distribuidores_imagen');
        $bannerTitulo = $home->extra('distribuidores_titulo') ?: 'Conocé nuestros distribuidores';
    @endphp
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[82px]">
        <div class="xu-distributor-banner relative h-[252px] rounded-[4px] overflow-hidden bg-xu-navy flex flex-col items-center pt-[72px] text-center">
            @if($bannerImg)
                <img src="{{ Storage::url($bannerImg) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-[rgba(0,0,0,0.5)] to-[rgba(0,0,0,0)]"></div>
            <p class="relative text-[26px] md:text-[32px] leading-[normal] text-white px-4">{{ $bannerTitulo }}</p>
            <x-btn variant="white" :href="route('donde-comprar')" wire:navigate class="relative mt-[22px] w-[170px]">Ver distribuidores</x-btn>
        </div>
    </section>

    {{-- ───────── Novedades ───────── --}}
    @if($novedades->isNotEmpty())
        <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px] pb-[50px]">
            <div class="xu-section-heading flex items-start justify-between gap-4">
                <h2 class="text-[24px] md:text-[32px] leading-[normal] font-semibold text-[#111010]">Conocé nuestras últimas novedades</h2>
                <x-btn variant="outline" :href="route('novedades.public')" wire:navigate class="w-[126px] shrink-0">Ver todas</x-btn>
            </div>
            <div class="mt-[25px] grid grid-cols-1 md:grid-cols-2 min-[76.25rem]:grid-cols-3 gap-6">
                @foreach($novedades as $novedad)
                    <x-novedad-card :novedad="$novedad" />
                @endforeach
            </div>
        </section>
    @else
        <div class="h-[50px]"></div>
    @endif
</div>
