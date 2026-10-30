{{-- Ícono del carrito de la tienda con contador (se actualiza con el evento "carrito-cantidad") --}}
<button type="button" x-data="{ n: {{ \App\Support\CarritoTienda::cantidadTotal() }} }" @carrito-cantidad.window="n = $event.detail.cantidad"
        @click="Livewire.dispatch('abrir-carrito')" class="relative cursor-pointer {{ $clase ?? '' }}" title="Mi carrito">
    <img src="{{ asset('img/icons/cart.svg') }}" alt="Carrito" width="18" height="18" class="{{ $icono ?? '' }}">
    <span x-show="n > 0" x-cloak x-text="n" class="absolute -top-2 -right-2.5 min-w-[17px] h-[17px] px-1 rounded-full bg-[#2f7bf6] text-white ring-2 ring-white text-[11px] font-semibold flex items-center justify-center"></span>
</button>
