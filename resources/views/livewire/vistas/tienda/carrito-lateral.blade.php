{{--
    El panel queda siempre en la página y Alpine lo muestra/oculta (sincronizado con $abierto),
    así la entrada y la salida se animan. Cerrar es instantáneo del lado del navegador.
--}}
<div x-data="{ abierto: $wire.entangle('abierto') }"
     x-on:abrir-carrito.window="abierto = true"
     x-effect="document.documentElement.classList.toggle('overflow-hidden', abierto)">
        {{-- El contenedor no se oculta (cortaría la animación de salida): cerrado no recibe clics --}}
        <div class="fixed inset-0 z-[150] pointer-events-none" :class="abierto && '!pointer-events-auto'" x-on:keydown.escape.window="abierto = false">
            <div class="absolute inset-0 bg-black/50" x-on:click="abierto = false"
                 x-show="abierto" x-cloak
                 x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-250" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

            {{-- Frame "Carrito 1": panel de 484px, márgenes de 21px, imagen de 145px --}}
            <aside class="absolute right-0 top-0 h-full w-full max-w-[484px] bg-white shadow-2xl overflow-y-auto px-[21px] pt-[48px] pb-[calc(30px+env(safe-area-inset-bottom,0px))]"
                   role="dialog" aria-modal="true" aria-label="Mi carrito"
                   x-show="abierto" x-cloak
                   x-transition:enter="transition-transform ease-[cubic-bezier(.22,1,.36,1)] duration-[450ms]" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition-transform ease-in duration-300" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
                <h2 class="text-[32px] leading-[normal] font-semibold text-black">Mi Carrito</h2>
                <button type="button" x-on:click="abierto = false" class="absolute top-[14px] right-[14px] p-[6px] text-xu-text hover:text-black cursor-pointer" aria-label="Cerrar carrito">
                    <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="mt-[44px]">
                    @forelse($detalle as $item)
                        @php $p = $item['product']; @endphp
                        <div wire:key="lat-{{ $p->id }}" class="xu-cart-item flex gap-[18px] {{ $loop->first ? '' : 'mt-[24px] pt-[24px] border-t border-xu-gray' }}">
                            <a wire:navigate href="{{ route('producto.detalle', $p->id) }}" class="size-[145px] max-sm:size-[100px] shrink-0 border border-xu-gray rounded-[4px] overflow-hidden bg-white">
                                @if($p->cover_url)
                                    <img src="{{ $p->cover_url }}" alt="" class="size-full object-contain">
                                @endif
                            </a>
                            <div class="flex-1 min-w-0 flex flex-col text-[16px] leading-[22px] text-black">
                                <div class="flex justify-between gap-3">
                                    <p class="max-w-[187px]">{{ $p->title }}</p>
                                    <button type="button" wire:click="quitar({{ $p->id }})" class="shrink-0 mt-px h-[24px] text-black hover:text-red-600 cursor-pointer" aria-label="Quitar {{ $p->title }}">
                                        <svg class="w-[19.5px] h-[24px]" viewBox="0 0 19.532 24.038" fill="currentColor" aria-hidden="true"><path d="M17.653 3H13.521V2.249A2.256 2.256 0 0 0 11.268 0h-3A2.257 2.257 0 0 0 6.014 2.254V3H1.882A1.882 1.882 0 0 0 0 4.883v2.629c0 .415.336.751.751.751h.411l.649 13.629a2.254 2.254 0 0 0 2.251 2.146H15.47a2.254 2.254 0 0 0 2.251-2.146l.649-13.629h.411a.751.751 0 0 0 .751-.751V4.883A1.882 1.882 0 0 0 17.653 3ZM7.512 2.249a.752.752 0 0 1 .751-.751h3a.752.752 0 0 1 .751.751V3H7.507l.005-.751ZM1.502 4.878c0-.207.169-.376.376-.376h15.775c.208 0 .376.168.376.376v1.878H1.5l.002-1.878Zm14.717 16.938a.752.752 0 0 1-.75.716H4.062a.752.752 0 0 1-.75-.716L2.666 8.259h14.2l-.647 13.557Z"/><path d="M9.766 21.034a.751.751 0 0 0 .751-.751v-9.766a.751.751 0 1 0-1.5 0v9.766c0 .415.336.751.751.751Zm3.756 0a.751.751 0 0 0 .751-.751v-9.766a.751.751 0 1 0-1.5 0v9.766c0 .415.336.751.751.751Zm-7.512 0a.751.751 0 0 0 .751-.751v-9.766a.751.751 0 1 0-1.5 0v9.766c0 .415.336.751.751.751Z"/></svg>
                                    </button>
                                </div>
                                <div class="xu-cart-quantity mt-auto pt-3 flex items-center justify-between gap-3">
                                    <div class="flex h-[34px] border border-xu-gray rounded-[4px]">
                                        <button type="button" wire:click="decrementar({{ $p->id }})" class="w-[40px] flex items-center justify-center cursor-pointer hover:bg-[#f8f8f8]" aria-label="Restar">
                                            <svg class="w-[11px] h-px" viewBox="0 0 11 1" fill="none" stroke="currentColor" stroke-linecap="round" aria-hidden="true"><path d="M10.5 0.5H0.5"/></svg>
                                        </button>
                                        <span class="w-[41px] flex items-center justify-center border-x border-xu-gray">{{ $item['cantidad'] }}</span>
                                        <button type="button" wire:click="incrementar({{ $p->id }})" class="w-[38px] flex items-center justify-center cursor-pointer hover:bg-[#f8f8f8]" aria-label="Sumar">
                                            <svg class="size-[11px]" viewBox="0 0 11 11" fill="none" stroke="currentColor" stroke-linecap="round" aria-hidden="true"><path d="M5.5 10.5V0.5M10.5 5.5H0.5"/></svg>
                                        </button>
                                    </div>
                                    <p class="whitespace-nowrap">${{ number_format($item['subtotal'], 2, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="py-16 text-center text-[16px] text-xu-text">Tu carrito está vacío.</p>
                    @endforelse
                </div>

                @if($detalle->isNotEmpty())
                    <div class="xu-cart-subtotal mt-[45px] flex items-center justify-between pt-[31px] pb-[30px] border-y border-xu-gray text-[24px] leading-[22px] text-black">
                        <span>Subtotal</span>
                        <span>${{ number_format($subtotal, 2, ',', '.') }}</span>
                    </div>
                    <div class="mt-[33px] flex justify-end">
                        <x-btn :href="route('tienda.checkout')" wire:navigate class="w-[122px]">Finalizar</x-btn>
                    </div>
                @endif
            </aside>
        </div>
</div>
