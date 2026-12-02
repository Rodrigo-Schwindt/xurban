<form wire:submit="submit" class="grid grid-cols-1 sm:grid-cols-2 gap-x-[24px] gap-y-[31px]" novalidate>
    @php
        $input = 'mt-[5px] w-full h-[46px] border border-xu-gray rounded-[4px] px-3 text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15';
    @endphp

    <div>
        <label for="fc-name-{{ $this->getId() }}" class="block text-[16px] leading-[1.5] text-black">Nombre y apellido*</label>
        <input id="fc-name-{{ $this->getId() }}" type="text" wire:model="name" autocomplete="name" class="{{ $input }}">
        @error('name') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="fc-email-{{ $this->getId() }}" class="block text-[16px] leading-[1.5] text-black">Email*</label>
        <input id="fc-email-{{ $this->getId() }}" type="email" wire:model="email" autocomplete="email" class="{{ $input }}">
        @error('email') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="fc-phone-{{ $this->getId() }}" class="block text-[16px] leading-[1.5] text-black">Teléfono*</label>
        <input id="fc-phone-{{ $this->getId() }}" type="tel" wire:model="phone" autocomplete="tel" class="{{ $input }}">
        @error('phone') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="fc-company-{{ $this->getId() }}" class="block text-[16px] leading-[1.5] text-black">Empresa</label>
        <input id="fc-company-{{ $this->getId() }}" type="text" wire:model="company" autocomplete="organization" class="{{ $input }}">
        @error('company') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="fc-message-{{ $this->getId() }}" class="block text-[16px] leading-[1.5] text-black">Mensaje*</label>
        <textarea id="fc-message-{{ $this->getId() }}" wire:model="message" rows="4" class="{{ $input }} block !h-[118px] py-2 resize-none"></textarea>
        @error('message') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="xu-form-actions self-end flex items-center justify-between gap-4 pb-[7px]">
        <span class="text-[16px] leading-[1.5] text-black">*Campos Obligatorios</span>
        <x-btn type="submit" class="w-[122px]" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="submit">Enviar</span>
            <span wire:loading wire:target="submit">Enviando…</span>
        </x-btn>
    </div>
    @if($enviados)
        <x-form-enviado wire:key="enviado-{{ $enviados }}" class="sm:col-span-2" mensaje="¡Gracias! Recibimos tu consulta y te responderemos a la brevedad." />
    @endif
</form>
