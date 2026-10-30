<section class="overflow-hidden w-full" x-data="{ shown: false }" x-intersect.once.threshold.0.1="shown = true">

    @if($nosotros)
    <div class="nosotros-outer flex flex-col min-[1000px]:flex-row w-full" style="min-height:600px;">

        {{-- Imagen --}}
        <div
            class="w-full min-[1000px]:w-1/2 flex-shrink-0 bg-[#111] transition-all duration-1000 ease-out"
            style="min-height:400px;"
            :class="shown ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-10'"
        >
            @if($nosotros?->image_home)
            <img
                src="{{ Storage::url($nosotros->image_home) }}"
                alt="{{ $nosotros->title_home }}"
                class="w-full h-full object-cover object-center"
                style="display:block;"
            >
            @endif
        </div>

        {{-- Texto --}}
        <div
            class="w-full min-[1000px]:w-1/2 flex flex-col justify-center bg-[#202020] transition-all duration-1000 delay-200 ease-out"
            style="padding: 64px 72px;"
            :class="shown ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-10'"
        >
            <h2 class="text-white font-semibold leading-[120%] mb-[28px]" style="font-size:32px;">
                {{ html_entity_decode($nosotros->title_home) }}
            </h2>

            <div class="text-white text-[16px] font-normal leading-[170%] opacity-80 nosotros-desc max-w-[530px]" style="line-height: 150%;">
                {!! str_replace('&nbsp;', ' ', $nosotros->description_home) !!}
            </div>

            <div class="mt-[40px]">
                <a
                    wire:navigate
                    href="/nosotros"
                    class="nosotros-btn inline-flex h-[46px] w-[178px] px-[28px] justify-center items-center text-white text-[16px]  leading-[150%] transition-colors duration-300"
                    style="background:#F00; border-radius:6px;"
                    onmouseover="this.style.background='#cc0000';"
                    onmouseout="this.style.background='#F00';"
                    onfocus="this.style.background='#cc0000';"
                    onblur="this.style.background='#F00';"
                >
                    Más información
                </a>
            </div>
        </div>

    </div>
    @endif

    <style>
        @media (max-width: 999px) {
            .nosotros-outer > div:first-child {
                min-height: 300px !important;
            }
            .nosotros-outer > div:last-child {
                padding: 48px 32px !important;
            }
        }
        @media (max-width: 639px) {
            .nosotros-outer > div:last-child {
                padding: 36px 24px !important;
            }
        }
        .nosotros-desc p {
            margin-bottom: 1rem;
            display: block;
        }
    </style>
</section>
