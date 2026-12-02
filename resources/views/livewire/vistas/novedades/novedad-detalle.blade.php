<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Blog', 'href' => route('novedades.public')], ['label' => $novedad->title]]" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px] pb-[60px] grid grid-cols-1 min-[76.25rem]:grid-cols-[1fr_392px] gap-10 min-[76.25rem]:gap-6">
        <article>
            @if($novedad->image)
                <div class="aspect-[16/9] rounded-[9px] overflow-hidden bg-slate-100">
                    <img src="{{ Storage::url($novedad->image) }}" alt="{{ $novedad->title }}" class="size-full object-cover">
                </div>
            @endif
            <div class="mt-[24px] flex flex-wrap items-center gap-x-4 gap-y-1 text-[14px]">
                @foreach($novedad->novcategories as $cat)
                    <a wire:navigate href="{{ route('novedades.public', ['category' => $cat->id]) }}" class="font-semibold uppercase text-xu-blue hover:underline">{{ $cat->title }}</a>
                @endforeach
                <time datetime="{{ $novedad->created_at?->toDateString() }}" class="text-xu-text">{{ $novedad->created_at?->translatedFormat('d \d\e F \d\e Y') }}</time>
            </div>
            <h1 class="mt-[8px] text-[28px] md:text-[34px] leading-[1.2] text-[#202020]">{{ $novedad->title }}</h1>
            <div class="xu-rich mt-[24px] text-[16px] leading-[1.6] text-black">{!! $novedad->description !!}</div>
        </article>

        <aside class="flex flex-col gap-10">
            @include('livewire.vistas.novedades.partials.categorias', ['activa' => null, 'enlaces' => true])

            @if($relacionadas->isNotEmpty())
                <div>
                    <p class="pb-[10px] border-b border-xu-line text-[20px] font-semibold text-black">Últimas publicaciones</p>
                    <ul class="mt-4 flex flex-col gap-4">
                        @foreach($relacionadas as $rel)
                            <li>
                                <a wire:navigate href="{{ route('novedad.detalle', $rel->id) }}" class="group flex gap-3 items-center">
                                    <span class="size-[72px] shrink-0 rounded-[4px] overflow-hidden bg-slate-100">
                                        @if($rel->image)
                                            <img src="{{ Storage::url($rel->image) }}" alt="" loading="lazy" class="size-full object-cover">
                                        @endif
                                    </span>
                                    <span class="text-[15px] leading-[1.3] text-black group-hover:text-xu-blue line-clamp-3">{{ $rel->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </section>
</div>
