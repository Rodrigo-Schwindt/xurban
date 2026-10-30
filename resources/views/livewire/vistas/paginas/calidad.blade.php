<div>
    <x-breadcrumb :items="[['label' => 'Calidad']]" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[61px] grid grid-cols-1 lg:grid-cols-[600px_1fr] gap-8 lg:gap-6 items-center">
        <div class="aspect-[600/450] rounded-[4px] overflow-hidden bg-slate-100">
            @if($pagina->imagen)
                <img src="{{ Storage::url($pagina->imagen) }}" alt="{{ $pagina->titulo }}" class="size-full object-cover">
            @endif
        </div>
        <div class="lg:pl-[24px]">
            <h1 class="text-[28px] md:text-[30px] font-semibold text-black">{{ $pagina->titulo ?: 'Compromiso de calidad' }}</h1>
            @if($pagina->texto)
                <div class="xu-rich mt-[30px] text-[16px] leading-[1.5] text-black">{!! $pagina->texto !!}</div>
            @endif
        </div>
    </section>

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] pb-[130px]">
        @if($documentos->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                @foreach($documentos as $doc)
                    <x-documento :titulo="$doc->titulo" :url="$doc->archivo ? Storage::url($doc->archivo) : null" :icono="$doc->icono" />
                @endforeach
            </div>
        @endif
    </section>
</div>
