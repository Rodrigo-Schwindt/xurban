<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Líneas de vida', 'href' => route('lineas-vida.index')], ['label' => $linea->titulo]]" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] grid grid-cols-1 min-[76.25rem]:grid-cols-[600px_1fr] gap-8 min-[76.25rem]:gap-6 items-start">
        <div class="aspect-[600/450] rounded-[4px] overflow-hidden bg-slate-100">
            @if($linea->imagen)
                <img src="{{ Storage::url($linea->imagen) }}" alt="{{ $linea->titulo }}" class="size-full object-cover">
            @endif
        </div>
        <div class="min-[76.25rem]:pt-[52px]">
            <h1 class="text-[28px] md:text-[30px] leading-[35px] font-semibold text-[#111010]">{{ $linea->titulo }}</h1>
            @if($linea->subtitulo)
                <p class="mt-[32px] text-[16px] leading-[1.5] text-black">{{ $linea->subtitulo }}</p>
            @endif
            @if($linea->descripcion)
                <div class="xu-check-list mt-[11px] text-[16px] leading-[24px] text-black">{!! $linea->descripcion !!}</div>
            @endif
        </div>
    </section>

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px] pb-[100px]">
        <h2 class="text-[28px] md:text-[30px] leading-[35px] font-semibold text-[#111010]">Completá el formulario</h2>
        <p class="mt-[3px] text-[16px] leading-[1.5] text-black">Dejanos tus datos y nos pondremos en contacto con vos a la brevedad.</p>
        <div class="mt-[40px] max-w-[808px] mx-auto">
            <livewire:vistas.contact.formulario-contacto :origen="'Línea de vida: ' . $linea->titulo" />
        </div>
    </section>
</div>
