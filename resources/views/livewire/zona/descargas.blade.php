<div>
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[95px] pb-[100px]">
        <h1 class="text-[28px] font-semibold text-black mb-[24px]">Descargas</h1>
        @if($documentos->isEmpty())
            <p class="py-16 text-center text-[16px] text-xu-text">Todavía no hay archivos para descargar.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                @foreach($documentos as $doc)
                    <x-documento :titulo="$doc->titulo" :url="$doc->archivo ? Storage::url($doc->archivo) : null" :icono="$doc->icono" />
                @endforeach
            </div>
        @endif
    </section>
</div>
