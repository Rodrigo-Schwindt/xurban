<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Calidad']]" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] grid grid-cols-1 min-[76.25rem]:grid-cols-[600px_1fr] gap-8 min-[76.25rem]:gap-6 items-start">
        <div class="aspect-[600/450] rounded-[8px] overflow-hidden bg-slate-100">
            @if($pagina->imagen)
                <img src="{{ Storage::url($pagina->imagen) }}" alt="{{ $pagina->titulo }}" class="size-full object-cover">
            @endif
        </div>
        <div class="min-[76.25rem]:pt-[53px]">
            <h1 class="text-[28px] md:text-[32px] leading-[normal] font-semibold text-black">{{ $pagina->titulo ?: 'Compromiso de calidad' }}</h1>
            @if($pagina->texto)
                <div class="xu-rich mt-[40px] text-[16px] leading-[1.5] text-black">{!! $pagina->texto !!}</div>
            @endif
        </div>
    </section>

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] pb-[259px]">
        @if($documentos->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($documentos as $doc)
                    <x-documento :titulo="$doc->titulo" :url="$doc->archivo ? Storage::url($doc->archivo) : null" :icono="$doc->icono" />
                @endforeach
            </div>
        @endif
    </section>
</div>
