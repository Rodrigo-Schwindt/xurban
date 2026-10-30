<div>
<style>
@keyframes fatan-fade-up {
    from { opacity: 0; transform: translateY(22px); }
    to   { opacity: 1; transform: translateY(0);    }
}
@keyframes fatan-fade-in {
    from { opacity: 0; }
    to   { opacity: 1; }
}

.fatan-anim-title {
    animation: fatan-fade-up 0.75s cubic-bezier(.25,.46,.45,.94) 0.15s both;
}
.fatan-anim-desc {
    animation: fatan-fade-up 0.75s cubic-bezier(.25,.46,.45,.94) 0.32s both;
}
.fatan-anim-btn-slide {
    animation: fatan-fade-up 0.75s cubic-bezier(.25,.46,.45,.94) 0.50s both;
}

.fatan-reveal {
    opacity: 0;
    transform: translateY(26px);
    transition: opacity 0.7s ease, transform 0.7s ease;
}
.fatan-reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}
.fatan-reveal-delay {
    transition-delay: 0.15s;
}

@media (max-width: 1199px) {
    #banner {
        height: 520px !important;
    }
    .banner-content-inner {
        top: 230px !important;
        max-width: 100% !important;
        padding-left: 28px !important;
        padding-right: 28px !important;
    }
    .banner-content-inner p {
        font-size: 34px !important;
        max-width: 90% !important;
    }
    .fatan-banner-btn {
        margin-bottom: 56px !important;
    }
    .productos-section {
        padding-left: 16px !important;
        padding-right: 16px !important;
    }
    .productos-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }
}

@media (max-width: 767px) {
    #banner {
        height: 400px !important;
    }
    .banner-content-inner {
        top: 168px !important;
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
    .banner-content-inner h1 {
        font-size: 28px !important;
    }
    .banner-content-inner p {
        font-size: 16px !important;
        line-height: 1.5 !important;
        max-width: 100% !important;
    }
    .fatan-banner-btn {
        margin-bottom: 24px !important;
        width: 160px !important;
    }
}

@media (max-width: 899px) {
    .productos-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
}

@media (max-width: 639px) {
    .productos-header {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 12px !important;
        margin-bottom: 24px !important;
    }
    .productos-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

@if($sliders->count() > 0)
<div id="banner" style="position:relative; width:100%; height:768px; overflow:hidden; background:#000;">

    @foreach($sliders as $index => $slider)
    @php
        $ext = strtolower(pathinfo($slider->image, PATHINFO_EXTENSION));
        $isVideo = in_array($ext, ['mp4','webm','ogg','mov','avi']);
        $buttonText = trim((string) ($slider->button_text ?? ''));
        $buttonUrl = trim((string) ($slider->url ?? ''));
        $buttonTarget = $slider->button_target === '_blank' ? '_blank' : '_self';
        $showButton = $buttonText !== '' && $buttonUrl !== '';
    @endphp

    <div class="banner-slide" style="position:absolute; inset:0; opacity:{{ $index === 0 ? '1' : '0' }}; transition:opacity 0.7s ease;">

        @if($isVideo)
            <video style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;" autoplay loop muted playsinline>
                <source src="{{ Storage::url($slider->image) }}" type="video/{{ $ext }}">
            </video>
        @else
            <img src="{{ Storage::url($slider->image) }}" alt="{{ $slider->title }}"
                 style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
        @endif

        <div style="position:absolute; inset:0; background:linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.35) 50%, rgba(0,0,0,0.15) 100%);"></div>

        <div class="banner-content-inner" style="position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:0 32px;">
            <h1 style="color:#fff; font-size:78px; font-weight:600; line-height:1.1; margin:0; text-shadow:0 2px 16px rgba(0,0,0,0.5); letter-spacing:-1px;" class="fatan-anim-title">
                {{ html_entity_decode($slider->title) }}
            </h1>
            @if($slider->description)
            <p style="color:rgba(255,255,255,0.85); font-size:24px; font-weight:400; margin-top:16px; max-width:600px; line-height:1.5; letter-spacing:0.3px;" class="fatan-anim-desc">
                {{ html_entity_decode(preg_replace('/(&nbsp;)+$/', '', strip_tags($slider->description))) }}
            </p>
            @endif
            @if($showButton)
            <a href="{{ $buttonUrl }}"
               target="{{ $buttonTarget }}"
               @if($buttonTarget === '_blank') rel="noopener noreferrer" @endif
               style="border:2px solid #F00; color:#F00; border-radius:8px; background:transparent; transition:all 0.3s;"
               onmouseover="this.style.background='#F00';this.style.color='#fff';"
               onmouseout="this.style.background='transparent';this.style.color='#F00';"
               onfocus="this.style.background='#F00';this.style.color='#fff';"
               onblur="this.style.background='transparent';this.style.color='#F00';"
               class="fatan-banner-btn fatan-anim-btn-slide mt-[32px] inline-flex items-center justify-center
                      h-[44px] px-[32px]
                      text-[16px] font-normal leading-[150%] uppercase text-center
                      no-underline">
                {{ $buttonText }}
            </a>
            @endif
        </div>
    </div>
    @endforeach

    @if($sliders->count() > 1)
    <div id="banner-dots" style="position:absolute; bottom:80px; left:50%; transform:translateX(-50%); display:flex; gap:10px; z-index:20; align-items:center;">
        @foreach($sliders as $i => $s)
        <button onclick="bannerGo({{ $i }})"
                id="dot-{{ $i }}"
                style="height:8px; width:{{ $i === 0 ? '56px' : '16px' }}; background:{{ $i === 0 ? '#fff' : 'rgba(255,255,255,0.4)' }}; border:none; border-radius:1px; cursor:pointer; transition:all 0.35s ease; padding:0;">
        </button>
        @endforeach
    </div>
    @endif
</div>

<script>
(function() {
    var slides = document.querySelectorAll('#banner .banner-slide');
    var dots   = document.querySelectorAll('#banner-dots button');
    var total  = slides.length;
    var current = 0;
    var timer;

    function go(n) {
        slides[current].style.opacity = '0';
        if (dots[current]) { dots[current].style.width = '16px'; dots[current].style.background = 'rgba(255,255,255,0.4)'; }
        current = (n + total) % total;
        slides[current].style.opacity = '1';
        if (dots[current]) { dots[current].style.width = '56px'; dots[current].style.background = '#fff'; }
    }

    window.bannerGo = function(n) { clearInterval(timer); go(n); startTimer(); };

    function startTimer() {
        if (total > 1) timer = setInterval(function() { go(current + 1); }, 5000);
    }

    startTimer();
})();
</script>
@endif

{{-- Productos destacados --}}
@if($destacados->count() > 0)
<section class="productos-section max-w-[1224px] mx-auto px-4 lg:px-0 py-[56px]">
    <div class="productos-header flex items-center justify-between mb-[32px]">
        <h2 class="text-[#111] text-[26px] sm:text-[32px] font-bold">Productos destacados</h2>
        <a wire:navigate href="{{ route('productos.public') }}"
           class="inline-flex items-center justify-center h-[40px] px-6 rounded-[6px] border border-[#F00] text-[#F00] text-[14px] font-normal hover:bg-[#F00] hover:text-white transition-colors whitespace-nowrap">
            Ver más
        </a>
    </div>

    <div class="productos-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[24px]">
        @foreach($destacados as $product)
        @php $cover = $product->images->firstWhere('is_cover', true) ?? $product->images->first(); @endphp
        <a href="{{ route('producto.detalle', $product->id) }}" wire:navigate
           class="flex flex-col h-full bg-white border border-[#DDDDE0] overflow-hidden cursor-pointer group no-underline rounded-[8px]">

            {{-- Imagen --}}
            <div class="w-full relative flex items-center justify-center" style="height:260px;">
                @if($cover)
                <img src="{{ Storage::url($cover->image) }}" alt="{{ $product->title }}"
                     loading="lazy" class="max-h-full max-w-full object-cover transition duration-300 group-hover:scale-105">
                <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(0deg, rgba(0,0,0,0.02) 0%, rgba(0,0,0,0.02) 100%);"></div>
                @else
                <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                @endif
            </div>

            {{-- Info --}}
            <div class="p-4 flex flex-col flex-1">
                @if($product->category)
                <p class="text-[#F00] text-[14px] font-semibold uppercase tracking-wide mb-2">
                    {{ $product->category->title }}
                </p>
                @endif
                <h3 class="text-[#202020] text-[16px] font-medium leading-[130%] mb-4 line-clamp-2 group-hover:text-[#F00] transition-colors duration-200">
                    {{ $product->title }}
                </h3>
                <div class="mt-auto inline-flex h-[46px] w-full px-4 items-center justify-center text-[#F00] text-[16px] font-normal transition-colors duration-200 group-hover:bg-[#F00] group-hover:text-white"
                     style="border:1px solid #F00; border-radius:6px;">
                    Mas información
                </div>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

<div class="">
    <div class="fatan-reveal">
        <livewire:vistas.home.nosotros-home />
    </div>
    <div class="fatan-reveal fatan-reveal-delay">
        <livewire:vistas.novedades.destacadas/>
    </div>
</div>

<script>
(function() {
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });

    document.querySelectorAll('.fatan-reveal').forEach(function(el) {
        observer.observe(el);
    });
})();
</script>

</div>
