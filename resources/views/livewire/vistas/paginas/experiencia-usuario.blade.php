<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Experiencia de usuario']]" />

    <section class="max-w-[856px] mx-auto px-4 xl:px-0 pt-[31px] pb-[92px]">
        @if($pagina->titulo || $pagina->texto)
            <div class="mb-[30px]">
                @if($pagina->titulo)
                    <h1 class="text-[28px] font-semibold text-[#111010]">{{ $pagina->titulo }}</h1>
                @endif
                @if($pagina->texto)
                    <div class="xu-rich mt-3 text-[16px] leading-[1.5] text-black">{!! $pagina->texto !!}</div>
                @endif
            </div>
        @else
            <h1 class="sr-only">Solicitud de certificado</h1>
        @endif

        @php
            $input = 'mt-[8px] w-full h-[46px] rounded-[4px] bg-white px-3 text-[16px] text-black focus:outline-none focus:ring-2 focus:ring-white/60';
        @endphp
        <form wire:submit="enviar" novalidate class="bg-xu-gradient rounded-[4px] px-6 sm:px-[24px] pt-[30px] pb-[36px] grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-[31px] text-white">
            <div>
                <label for="exp-nombre" class="block text-[16px] leading-[1.5]">Nombre y apellido*</label>
                <input id="exp-nombre" type="text" wire:model="nombre" autocomplete="name" class="{{ $input }}">
                @error('nombre') <p class="mt-1 text-[13px] text-red-200">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="exp-email" class="block text-[16px] leading-[1.5]">Correo electrónico*</label>
                <input id="exp-email" type="email" wire:model="email" autocomplete="email" class="{{ $input }}">
                @error('email') <p class="mt-1 text-[13px] text-red-200">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="exp-lote" class="block text-[16px] leading-[1.5]">N°Lote*</label>
                <input id="exp-lote" type="text" wire:model="lote" class="{{ $input }}">
                @error('lote') <p class="mt-1 text-[13px] text-red-200">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="exp-remito" class="block text-[16px] leading-[1.5]">Remito</label>
                <input id="exp-remito" type="text" wire:model="remito" class="{{ $input }}">
                @error('remito') <p class="mt-1 text-[13px] text-red-200">{{ $message }}</p> @enderror
            </div>
            <div class="hidden sm:block"></div>
            <div class="xu-form-actions sm:mt-[10px] flex items-center justify-between gap-4">
                <span class="text-[16px]">*Campos Obligatorios</span>
                <x-btn type="submit" variant="white" class="w-[184px]" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="enviar">Solicitar certificado</span>
                    <span wire:loading wire:target="enviar">Enviando…</span>
                </x-btn>
            </div>
            @if($enviados)
                <x-form-enviado wire:key="enviado-{{ $enviados }}" :oscuro="true" class="sm:col-span-2" mensaje="Recibimos tu solicitud. Te enviaremos el certificado por email." />
            @endif
        </form>
    </section>
</div>
