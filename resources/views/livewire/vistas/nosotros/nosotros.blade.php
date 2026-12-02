<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Nosotros']]" />

    @php
        $n = $nosotros;
        // title_1..3 / description_1..3 / image_1..3 = tarjetas Misión, Visión, Valores (image_N es el ícono)
        $tarjetas = collect([1, 2, 3])->map(fn ($i) => [
            'titulo' => $n?->{"title_$i"} ?: ['Misión', 'Visión', 'Valores'][$i - 1],
            'texto'  => $n?->{"description_$i"},
            'icono'  => $n?->{"image_$i"} ? Storage::url($n->{"image_$i"}) : asset('img/icons/' . ['mision', 'vision', 'valores'][$i - 1] . '.svg'),
        ])->filter(fn ($t) => filled($t['texto']));
        $media = $n?->image_4;
        $mediaEsVideo = $media && preg_match('/\.(mp4|webm|ogg)$/i', $media);
    @endphp

    {{-- Quiénes somos --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] pb-[60px] grid grid-cols-1 min-[76.25rem]:grid-cols-[600px_1fr] gap-8 min-[76.25rem]:gap-6 items-start">
        <div class="aspect-[600/480] rounded-[4px] overflow-hidden bg-slate-100">
            @if($n?->image)
                <img src="{{ Storage::url($n->image) }}" alt="{{ $n->title ?: 'Quiénes somos' }}" class="size-full object-cover">
            @endif
        </div>
        <div class="min-[76.25rem]:pt-[52px]">
            <h1 class="text-[28px] md:text-[30px] leading-[35px] font-semibold text-[#111010]">{{ $n?->title ?: 'Quiénes somos' }}</h1>
            @if($n?->description)
                <div class="xu-rich mt-[32px] text-[16px] leading-[1.5] text-black">{!! $n->description !!}</div>
            @endif
        </div>
    </section>

    {{-- ¿Por qué elegirnos? --}}
    @if($tarjetas->isNotEmpty())
        <section class="bg-[#f8f8f8] py-[60px] md:pt-[68px] md:pb-[79px]">
            <div class="max-w-[1224px] mx-auto px-4 xl:px-0">
                <h2 class="text-[26px] md:text-[32px] leading-[normal] font-semibold text-[#111010]">{{ $n?->title_4 ?: '¿Por qué elegirnos?' }}</h2>
                <div class="mt-[26px] grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($tarjetas as $t)
                        <article class="bg-white rounded-[4px] min-h-[392px] px-[24px] pt-[61px] pb-[24px] flex flex-col items-center text-center">
                            <img src="{{ $t['icono'] }}" alt="" width="60" height="60" class="size-[60px] object-contain">
                            <h3 class="mt-[32px] text-[24px] leading-[normal] font-semibold text-[#111010]">{{ $t['titulo'] }}</h3>
                            <div class="xu-rich mt-[7px] text-[16px] leading-[1.5] text-black">{!! $t['texto'] !!}</div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Imagen / video final --}}
    @if($media)
        <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[55px] pb-[65px]">
            <div class="aspect-[1224/582] rounded-[4px] overflow-hidden bg-slate-100">
                @if($mediaEsVideo)
                    <video src="{{ Storage::url($media) }}" controls playsinline preload="metadata" class="size-full object-cover"></video>
                @else
                    <img src="{{ Storage::url($media) }}" alt="" loading="lazy" class="size-full object-cover">
                @endif
            </div>
        </section>
    @endif
</div>
