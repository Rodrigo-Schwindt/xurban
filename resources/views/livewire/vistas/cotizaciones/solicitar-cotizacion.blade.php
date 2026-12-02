<div class="xu-page">
    @php
        $migas = [];
        if ($product) {
            $migas[] = ['label' => $product->title, 'href' => route('producto.detalle', $product->id)];
        }
        $migas[] = ['label' => 'Consultar'];
        $input = 'mt-[5px] w-full h-[46px] border border-xu-gray rounded-[4px] px-3 text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15';
    @endphp
    <x-breadcrumb :items="$migas" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px] pb-[100px] grid grid-cols-1 min-[76.25rem]:grid-cols-[392px_1fr] gap-10 min-[76.25rem]:gap-6">
        {{-- Producto consultado --}}
        <div>
            <h1 class="text-[28px] font-semibold text-black">Consultar</h1>
            <p class="mt-2 text-[16px] leading-[1.5] text-black">Dejanos tus datos y un asesor te enviará precio y disponibilidad.</p>

            @if($product)
                <a wire:navigate href="{{ route('producto.detalle', $product->id) }}" class="mt-[30px] flex gap-4 items-center border border-xu-gray rounded-[4px] p-3 hover:border-xu-blue">
                    <span class="size-[90px] shrink-0 bg-white flex items-center justify-center">
                        @if($product->cover_url)
                            <img src="{{ $product->cover_url }}" alt="" class="size-full object-contain">
                        @endif
                    </span>
                    <span>
                        @if($product->codigo)
                            <span class="block text-[12px] font-semibold text-xu-deep">{{ $product->codigo }}</span>
                        @endif
                        <span class="block text-[18px] text-black">{{ $product->title }}</span>
                        @if($category)
                            <span class="block mt-1 text-[13px] text-xu-text">{{ $category->fullPath(' / ') }}</span>
                        @endif
                    </span>
                </a>
            @elseif($category)
                <p class="mt-[30px] text-[16px]">Categoría: <strong class="font-medium">{{ $category->fullPath(' / ') }}</strong></p>
            @endif
        </div>

        {{-- Formulario --}}
        <form wire:submit="submit" novalidate class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-[30px]">
            <div>
                <label for="cot-nombre" class="block text-[16px] leading-[1.5]">Nombre y apellido*</label>
                <input id="cot-nombre" type="text" wire:model="nombre" autocomplete="name" class="{{ $input }}">
                @error('nombre') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="cot-email" class="block text-[16px] leading-[1.5]">Email*</label>
                <input id="cot-email" type="email" wire:model="email" autocomplete="email" class="{{ $input }}">
                @error('email') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="cot-celular" class="block text-[16px] leading-[1.5]">Teléfono*</label>
                <input id="cot-celular" type="tel" wire:model="celular" autocomplete="tel" class="{{ $input }}">
                @error('celular') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="cot-empresa" class="block text-[16px] leading-[1.5]">Empresa</label>
                <input id="cot-empresa" type="text" wire:model="empresa" autocomplete="organization" class="{{ $input }}">
            </div>
            <div>
                <label for="cot-cantidad" class="block text-[16px] leading-[1.5]">Cantidad*</label>
                <input id="cot-cantidad" type="number" min="1" wire:model="cantidad" class="{{ $input }}">
                @error('cantidad') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="cot-detalle" class="block text-[16px] leading-[1.5]">Consulta*</label>
                <textarea id="cot-detalle" wire:model="detalle" rows="5" class="{{ $input }} !h-[140px] py-2 resize-none" placeholder="Contanos qué necesitás: talles, uso, plazos…"></textarea>
                @error('detalle') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="xu-form-actions sm:col-span-2 flex items-center justify-between gap-4">
                <span class="text-[16px]">*Campos Obligatorios</span>
                <x-btn type="submit" class="w-[170px]" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submit">Enviar consulta</span>
                    <span wire:loading wire:target="submit">Enviando…</span>
                </x-btn>
            </div>
            @if($enviados)
                <x-form-enviado wire:key="enviado-{{ $enviados }}" class="sm:col-span-2" mensaje="¡Gracias! Recibimos tu consulta y te responderemos a la brevedad." />
            @endif
        </form>
    </section>
</div>
