<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Líneas de vida']]" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] pb-[100px]">
        <h1 class="sr-only">Líneas de vida</h1>
        @if($lineas->isEmpty())
            <p class="text-center text-xu-text py-20">Pronto vas a encontrar acá nuestros proyectos de líneas de vida.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 min-[76.25rem]:grid-cols-3 gap-6">
                @foreach($lineas as $linea)
                    <a wire:navigate href="{{ route('lineas-vida.show', $linea->id) }}"
                       class="group block aspect-[392/294] rounded-[4px] overflow-hidden bg-slate-100" title="{{ $linea->titulo }}">
                        @if($linea->imagen)
                            <img src="{{ Storage::url($linea->imagen) }}" alt="{{ $linea->titulo }}" loading="lazy" class="size-full object-cover group-hover:scale-[1.03] transition-transform duration-500">
                        @else
                            <span class="size-full flex items-center justify-center text-[20px] text-xu-blue">{{ $linea->titulo }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</div>
