<div class="xu-page">
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[78px] pb-[123px]">
        <h1 class="sr-only">Certificados de calidad</h1>

        <form wire:submit="buscar" class="grid grid-cols-1 md:grid-cols-[1fr_1fr_288px] gap-[24px] items-end">
            <div>
                <label for="cert-codigo" class="block text-[16px] leading-[24px] text-black">Código producto</label>
                <input id="cert-codigo" type="text" wire:model="codigo" class="mt-[8px] w-full h-[38px] border border-xu-gray rounded-[4px] px-3 text-[16px] focus:outline-none focus:border-xu-blue" placeholder="Ej. 30350001">
                @error('codigo') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="cert-lote" class="block text-[16px] leading-[24px] text-black">N° de lote</label>
                <input id="cert-lote" type="text" wire:model="lote" class="mt-[8px] w-full h-[38px] border border-xu-gray rounded-[4px] px-3 text-[16px] focus:outline-none focus:border-xu-blue">
                @error('lote') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
            </div>
            <x-btn type="submit" wire:loading.attr="disabled">Buscar</x-btn>
        </form>

        @if($buscado)
            @if($certificado)
                @php $url = Storage::url($certificado->archivo); @endphp
                <div class="mt-[78px] max-w-[808px] mx-auto grid grid-cols-1 md:grid-cols-[392px_1fr] md:h-[392px] border border-xu-line rounded-[4px] overflow-hidden">
                    <div class="bg-[#f8f8f8] aspect-[4/3] md:aspect-auto flex items-center justify-center p-6">
                        @if($certificado->product?->cover_url)
                            <img src="{{ $certificado->product->cover_url }}" alt="" class="max-h-[260px] object-contain">
                        @else
                            <img src="{{ asset('img/brand/icono-x.png') }}" alt="" class="w-20 opacity-30">
                        @endif
                    </div>
                    <div class="p-[24px] flex flex-col justify-center">
                        <h2 class="pb-[14px] border-b border-xu-line text-[24px] leading-[normal] font-semibold text-black">Certificado de calidad</h2>
                        <p class="mt-3 text-[14px] text-xu-text">
                            Producto {{ $certificado->codigo }}@if($certificado->product) — {{ $certificado->product->title }}@endif<br>
                            Lote {{ $certificado->lote }}@if($certificado->fecha) · {{ $certificado->fecha->format('d/m/Y') }}@endif
                        </p>
                        <div class="mt-4 flex gap-4 text-xu-deep">
                            <a href="{{ $url }}" target="_blank" rel="noopener" title="Ver" aria-label="Ver certificado" class="hover:opacity-70">
                                <svg class="w-[24px] h-[24px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.8"/></svg>
                            </a>
                            <a href="{{ $url }}" download title="Descargar" aria-label="Descargar certificado" class="hover:opacity-70">
                                <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M5 20h14"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <p class="mt-[60px] text-center text-[16px] text-xu-text">No encontramos un certificado para ese código y lote. Revisá los datos o <a href="{{ route('contacto') }}" class="text-xu-blue underline">escribinos</a>.</p>
            @endif
        @endif

        @if($generales->isNotEmpty())
            <div class="mt-[80px]">
                <h2 class="text-[22px] font-semibold text-black mb-4">Certificaciones generales</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    @foreach($generales as $doc)
                        <x-documento :titulo="$doc->titulo" :url="$doc->archivo ? Storage::url($doc->archivo) : null" :icono="$doc->icono" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</div>
