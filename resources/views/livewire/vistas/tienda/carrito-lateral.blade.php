<div>
    @if($abierto)
        <div class="fixed inset-0 z-[150]" x-data @keydown.escape.window="$wire.cerrar()">
            <div class="absolute inset-0 bg-black/50" wire:click="cerrar"></div>

            <aside class="absolute right-0 top-0 h-full w-full max-w-[484px] bg-white shadow-2xl flex flex-col"
                   role="dialog" aria-modal="true" aria-label="Mi carrito"
                   x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0">
                <div class="flex items-center justify-between px-[20px] pt-[50px] pb-[20px]">
                    <h2 class="text-[32px] font-semibold text-black">Mi Carrito</h2>
                    <button type="button" wire:click="cerrar" class="p-2 text-xu-text hover:text-black cursor-pointer" aria-label="Cerrar carrito">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-[20px]">
                    @forelse($detalle as $item)
                        @php $p = $item['product']; @endphp
                        <div wire:key="lat-{{ $p->id }}" class="flex gap-[18px] py-[20px] {{ $loop->first ? '' : 'border-t border-xu-line' }}">
                            <a wire:navigate href="{{ route('producto.detalle', $p->id) }}" class="size-[146px] shrink-0 border border-xu-gray rounded-[4px] overflow-hidden bg-white">
                                @if($p->cover_url)
                                    <img src="{{ $p->cover_url }}" alt="" class="size-full object-contain">
                                @endif
                            </a>
                            <div class="flex-1 flex flex-col">
                                <div class="flex justify-between gap-3">
                                    <p class="text-[16px] leading-[1.35] text-black">{{ $p->title }}</p>
                                    <button type="button" wire:click="quitar({{ $p->id }})" class="shrink-0 text-black hover:text-red-600 cursor-pointer" aria-label="Quitar {{ $p->title }}">
                                        <svg class="w-[20px] h-[20px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                                <div class="mt-auto flex items-end justify-between gap-3">
                                    <div class="flex items-center h-[34px] border border-xu-gray rounded-[4px]">
                                        <button type="button" wire:click="decrementar({{ $p->id }})" class="w-9 h-full flex items-center justify-center cursor-pointer" aria-label="Restar">−</button>
                                        <span class="w-9 h-full flex items-center justify-center border-x border-xu-gray text-[15px]">{{ $item['cantidad'] }}</span>
                                        <button type="button" wire:click="incrementar({{ $p->id }})" class="w-9 h-full flex items-center justify-center cursor-pointer" aria-label="Sumar">+</button>
                                    </div>
                                    <p class="text-[15px] text-black whitespace-nowrap">${{ number_format($item['subtotal'], 2, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="py-16 text-center text-[16px] text-xu-text">Tu carrito está vacío.</p>
                    @endforelse
                </div>

                @if($detalle->isNotEmpty())
                    <div class="px-[20px] pb-[calc(30px+env(safe-area-inset-bottom,0px))]">
                        <div class="flex items-center justify-between py-[20px] border-y border-xu-line text-[24px] text-black">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2, ',', '.') }}</span>
                        </div>
                        <div class="mt-[30px] flex justify-end">
                            <x-btn :href="route('tienda.checkout')" wire:navigate class="w-[120px]">Finalizar</x-btn>
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    @endif
</div>
