{{-- Cantidad (- 1 +) y botón carrito, medidas de la "card producto eccomerce" del Figma --}}
<div class="flex items-center justify-end gap-[24px]">
    <div class="flex items-center h-[34px] w-[121px] border border-xu-gray rounded-[4px]">
        <button type="button" wire:click="decrementar" class="w-10 h-full flex items-center justify-center cursor-pointer" aria-label="Restar">
            <img src="{{ asset('img/icons/minus.svg') }}" alt="" width="11" height="1">
        </button>
        <img src="{{ asset('img/icons/qty-divider.svg') }}" alt="" width="1" height="34" class="h-full">
        <input type="number" min="1" wire:model.blur="cantidad"
               class="w-10 h-full text-center text-[16px] text-black bg-transparent focus:outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
               aria-label="Cantidad">
        <img src="{{ asset('img/icons/qty-divider.svg') }}" alt="" width="1" height="34" class="h-full">
        <button type="button" wire:click="incrementar" class="w-10 h-full flex items-center justify-center cursor-pointer" aria-label="Sumar">
            <img src="{{ asset('img/icons/plus.svg') }}" alt="" width="11" height="11">
        </button>
    </div>
    <button type="button" wire:click="agregar" wire:loading.attr="disabled" class="shrink-0 cursor-pointer hover:opacity-85 disabled:opacity-50" title="Agregar al carrito">
        <img src="{{ asset('img/icons/cart-button.svg') }}" alt="Agregar al carrito" width="46" height="34">
    </button>
</div>
