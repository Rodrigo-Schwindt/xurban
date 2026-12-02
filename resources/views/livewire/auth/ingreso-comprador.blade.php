<div>
    @if($open)
    @php
        $campo = 'w-full h-[46px] px-[15px] border border-xu-gray rounded-[4px] text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15';
        $link = 'underline hover:text-xu-blue cursor-pointer';
    @endphp
    <div x-data class="fixed inset-0 z-[200] flex items-center justify-center px-4" x-on:keydown.escape.window="$wire.cerrar()">
        <div class="absolute inset-0 bg-black/60 animate-xu-fade" wire:click="cerrar"></div>

        {{-- Mismo diseño que el "Ingreso" del Figma (el de distribuidores) --}}
        <div class="relative z-10 animate-xu-pop bg-white rounded-[6px] shadow-2xl w-full {{ $modo === 'registro' ? 'max-w-[480px]' : 'max-w-[367px]' }} max-h-[calc(100vh-2rem)] overflow-y-auto"
             role="dialog" aria-modal="true" aria-labelledby="ingreso-titulo">
            <button type="button" wire:click="cerrar" class="absolute top-3 right-3 p-1 text-xu-text hover:text-black cursor-pointer" aria-label="Cerrar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="px-[20px] pt-[30px] pb-[25px]">
                @if($aviso && in_array($modo, ['login', 'registro']))
                    <p class="mb-4 p-3 rounded-[4px] bg-xu-blue/5 border border-xu-blue/20 text-[14px] text-xu-deep text-center">{{ $aviso }}</p>
                @endif

                @if($modo === 'login')
                    <h2 id="ingreso-titulo" class="text-center text-[32px] font-semibold text-black">Ingresar</h2>
                    <p class="text-center text-[13px] text-xu-text mt-1">Con tu cuenta podés comprar en la tienda online</p>

                    @if($error)
                        <p class="mt-4 p-3 bg-red-50 border border-red-200 rounded-[4px] text-red-700 text-[13px]" role="alert">{{ $error }}</p>
                    @endif

                    <form wire:submit="ingresar" class="mt-[22px] space-y-[22px]" novalidate>
                        <div>
                            <label for="ic-email" class="block text-[16px] text-black mb-[10px]">Email</label>
                            <input id="ic-email" type="email" wire:model="email" autocomplete="email" autofocus class="{{ $campo }} {{ $errors->has('email') ? '!border-red-400' : '' }}">
                            @error('email') <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="ic-password" class="block text-[16px] text-black mb-[10px]">Contraseña</label>
                            <input id="ic-password" type="password" wire:model="password" autocomplete="current-password" class="{{ $campo }} {{ $errors->has('password') ? '!border-red-400' : '' }}">
                            @error('password') <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex items-center justify-between gap-3 text-[13px] text-xu-text">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" wire:model="recordar" class="accent-xu-deep"> Recordarme
                            </label>
                            <button type="button" wire:click="ir('olvide')" class="{{ $link }}">¿Olvidaste tu contraseña?</button>
                        </div>
                        <div class="flex justify-center">
                            <x-btn type="submit" class="w-[184px]" wire:loading.attr="disabled" wire:target="ingresar">
                                <span wire:loading.remove wire:target="ingresar">Ingresar</span>
                                <span wire:loading wire:target="ingresar">Ingresando…</span>
                            </x-btn>
                        </div>
                    </form>

                    <div class="mt-[26px] pt-[12px] border-t border-xu-line text-center text-[14px] text-black">
                        ¿No tenés cuenta? <button type="button" wire:click="ir('registro')" class="{{ $link }}">Creá una</button>
                        <p class="mt-[6px] text-[12px] text-xu-text">¿Sos distribuidor? Ingresá desde
                            <button type="button" wire:click="cerrar" x-on:click="Livewire.dispatch('open-login')" class="{{ $link }}">Distribuidores</button>.
                        </p>
                    </div>

                @elseif($modo === 'registro')
                    <h2 id="ingreso-titulo" class="text-[28px] font-semibold text-black">Crear cuenta</h2>
                    <p class="text-[14px] text-xu-text mt-1">Completá tus datos para comprar en la tienda online.</p>
                    <form wire:submit="registrar" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4" novalidate>
                        @foreach([
                            ['nombre', 'Nombre y apellido *', 'text', 'name', 'sm:col-span-2'],
                            ['email', 'Email *', 'email', 'email', ''],
                            ['celular', 'Celular *', 'tel', 'tel', ''],
                            ['password', 'Contraseña *', 'password', 'new-password', ''],
                            ['password_confirmation', 'Repetir contraseña *', 'password', 'new-password', ''],
                        ] as [$name, $label, $type, $auto, $span])
                            <div class="{{ $span }}">
                                <label for="ic-{{ $name }}" class="block text-[14px] text-black mb-1">{{ $label }}</label>
                                <input id="ic-{{ $name }}" type="{{ $type }}" wire:model="{{ $name }}" autocomplete="{{ $auto }}" class="{{ $campo }} {{ $errors->has($name) ? '!border-red-400' : '' }}">
                                @error($name) <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                        <p class="sm:col-span-2 text-[12px] text-xu-text -mt-1">Mínimo 8 caracteres.</p>
                        <div class="sm:col-span-2 flex flex-col items-center gap-3 pt-1">
                            <x-btn type="submit" class="w-[184px]" wire:loading.attr="disabled" wire:target="registrar">
                                <span wire:loading.remove wire:target="registrar">Crear cuenta</span>
                                <span wire:loading wire:target="registrar">Creando…</span>
                            </x-btn>
                            <p class="text-[14px] text-black">¿Ya tenés cuenta? <button type="button" wire:click="ir('login')" class="{{ $link }}">Ingresá</button></p>
                        </div>
                    </form>

                @elseif($modo === 'olvide')
                    <h2 id="ingreso-titulo" class="text-center text-[26px] font-semibold text-black">Recuperar contraseña</h2>
                    <p class="text-center text-[14px] text-xu-text mt-1">Te enviamos un link a tu email para que elijas una contraseña nueva.</p>
                    <form wire:submit="enviarRecupero" class="mt-[22px] space-y-[22px]" novalidate>
                        <div>
                            <label for="ic-email-rec" class="block text-[16px] text-black mb-[10px]">Email</label>
                            <input id="ic-email-rec" type="email" wire:model="email" autocomplete="email" autofocus class="{{ $campo }} {{ $errors->has('email') ? '!border-red-400' : '' }}">
                            @error('email') <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-center">
                            <x-btn type="submit" class="w-[184px]" wire:loading.attr="disabled" wire:target="enviarRecupero">
                                <span wire:loading.remove wire:target="enviarRecupero">Enviar link</span>
                                <span wire:loading wire:target="enviarRecupero">Enviando…</span>
                            </x-btn>
                        </div>
                    </form>
                    <p class="mt-[22px] text-center text-[14px]"><button type="button" wire:click="ir('login')" class="{{ $link }}">Volver al ingreso</button></p>

                @else
                    <div class="text-center space-y-4 py-4" role="status">
                        <div class="mx-auto w-12 h-12 rounded-full bg-xu-gradient flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <p id="ingreso-titulo" class="text-[18px] font-semibold text-black">Revisá tu email</p>
                        <p class="text-[14px] text-xu-text">Si <b>{{ $email }}</b> tiene una cuenta, te llega un link para elegir una contraseña nueva. Vence en 60 minutos.</p>
                        <x-btn wire:click="ir('login')" class="w-[184px]">Volver al ingreso</x-btn>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
