<div>
    {{-- variant="hidden": solo el modal, el disparador vive en el header (evento open-login) --}}
    @if($variant === 'hidden')
    @elseif(Auth::guard('cliente')->check())
        @if($variant === 'outline')
        <a
            wire:navigate href="{{ route('cliente.productos') }}"
            class="cursor-pointer font-inter text-[16px] font-normal
                   min-w-[150px] px-6 h-[44px] rounded-[8px] border border-white
                   bg-transparent text-white
                   flex justify-center items-center text-center gap-2
                   hover:bg-white hover:text-[#111] transition-colors">
            <span>Zona Cliente</span>
        </a>
        @else
        <a
            wire:navigate href="{{ route('cliente.productos') }}"
            class="text-white cursor-pointer font-inter text-[16px] font-normal
                   min-w-[164px] px-6 h-[44px] rounded-[8px]
                   bg-[#F00]
                   flex justify-center items-center text-center gap-2
                   hover:bg-[#cc0000] transition-colors">
            <span>Zona Cliente</span>
        </a>
        @endif
    @else
        @if($variant === 'outline')
        <button
            wire:click="openModal"
            class="cursor-pointer font-inter text-[16px] font-normal
                   min-w-[150px] px-6 h-[44px] rounded-[8px] border border-white
                   bg-transparent text-white
                   flex justify-center items-center text-center gap-2
                   hover:bg-white hover:text-[#111] transition-colors">
            <span>Zona cliente</span>
        </button>
        @else
        <button
            wire:click="openModal"
            class="text-white cursor-pointer font-inter text-[16px] font-normal
                   min-w-[164px] px-6 h-[44px] rounded-[8px]
                   bg-[#F00]
                   flex justify-center items-center text-center gap-2
                   hover:bg-[#cc0000] transition-colors">
            <span>Zona Cliente</span>
        </button>
        @endif
    @endif

    @if($open)
    @php
        $campo = 'w-full h-[46px] px-[15px] border border-xu-gray rounded-[4px] text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15';
    @endphp
    <div x-data class="fixed inset-0 z-[200] flex items-center justify-center px-4" @keydown.escape.window="$wire.closeModal()">
        <div class="absolute inset-0 bg-black/60 animate-xu-fade" wire:click="closeModal"></div>

        {{-- Diseño "Ingreso" del Figma --}}
        <div class="relative z-10 animate-xu-pop bg-white rounded-[6px] shadow-2xl w-full {{ $mode === 'register' ? 'max-w-[560px]' : 'max-w-[367px]' }} max-h-[calc(100vh-2rem)] overflow-y-auto"
             role="dialog" aria-modal="true" aria-labelledby="login-titulo">
            <button type="button" wire:click="closeModal" class="absolute top-3 right-3 p-1 text-xu-text hover:text-black cursor-pointer" aria-label="Cerrar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="px-[20px] pt-[30px] pb-[25px]">
                @if($mode === 'login')
                    <h2 id="login-titulo" class="text-center text-[32px] font-semibold text-black">Iniciar sesión</h2>
                    <p class="text-center text-[13px] text-xu-text mt-1">Acceso para distribuidores</p>

                    @if($error)
                        <p class="mt-4 p-3 bg-red-50 border border-red-200 rounded-[4px] text-red-700 text-[13px]">{{ $error }}</p>
                    @endif

                    <form wire:submit="login" class="mt-[22px] space-y-[22px]">
                        <div>
                            <label for="lm-usuario" class="block text-[16px] text-black mb-[10px]">Usuario</label>
                            <input id="lm-usuario" type="text" wire:model="username" autocomplete="username" autofocus placeholder="Usuario o email" class="{{ $campo }}">
                        </div>
                        <div>
                            <label for="lm-password" class="block text-[16px] text-black mb-[10px]">Contraseña</label>
                            <input id="lm-password" type="password" wire:model="password" autocomplete="current-password" class="{{ $campo }}">
                        </div>
                        <label class="flex items-center gap-2 text-[13px] text-xu-text cursor-pointer">
                            <input type="checkbox" wire:model="remember" class="accent-xu-deep"> Recordarme
                        </label>
                        <div class="flex justify-center">
                            <x-btn type="submit" class="w-[184px]" wire:loading.attr="disabled" wire:target="login">
                                <span wire:loading.remove wire:target="login">Iniciar sesión</span>
                                <span wire:loading wire:target="login">Ingresando…</span>
                            </x-btn>
                        </div>
                    </form>

                    <div class="mt-[26px] pt-[12px] border-t border-xu-line text-center">
                        <a wire:navigate href="{{ route('contacto') }}" @click="$wire.closeModal()" class="text-[20px] text-black underline hover:text-xu-blue">Problemas para ingresar</a>
                        <p class="mt-[6px] text-[14px] text-black">
                            ¿No tenes cuenta?
                            <button type="button" wire:click="showRegister" class="underline hover:text-xu-blue cursor-pointer">Registrate</button>
                        </p>
                    </div>

                @elseif($mode === 'register')
                    @php
                        $fields = [
                            ['reg_nombre', 'Nombre y apellido / Razón social *', 'text', 'sm:col-span-2'],
                            ['reg_usuario', 'Usuario *', 'text', ''],
                            ['reg_email', 'Email *', 'email', ''],
                            ['reg_cuit', 'CUIT', 'text', ''],
                            ['reg_telefono', 'Teléfono', 'tel', ''],
                            ['reg_domicilio', 'Domicilio', 'text', 'sm:col-span-2'],
                            ['reg_localidad', 'Localidad', 'text', ''],
                            ['reg_provincia', 'Provincia', 'text', ''],
                            ['reg_password', 'Contraseña *', 'password', ''],
                            ['reg_password_confirmation', 'Repetir contraseña *', 'password', ''],
                        ];
                    @endphp
                    <h2 id="login-titulo" class="text-[28px] font-semibold text-black">Registrarse</h2>
                    <p class="text-[14px] text-xu-text mt-1">Completá tus datos para solicitar una cuenta de distribuidor.</p>
                    <form wire:submit="register" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($fields as [$name, $label, $type, $span])
                            <div class="{{ $span }}">
                                <label for="{{ $name }}" class="block text-[14px] text-black mb-1">{{ $label }}</label>
                                <input id="{{ $name }}" type="{{ $type }}" wire:model="{{ $name }}" class="{{ $campo }} {{ $errors->has($name) ? '!border-red-400' : '' }}">
                                @error($name) <p class="text-red-600 text-[12px] mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                        <div class="sm:col-span-2 flex flex-col items-center gap-3 pt-2">
                            <x-btn type="submit" class="w-[184px]" wire:loading.attr="disabled" wire:target="register">
                                <span wire:loading.remove wire:target="register">Registrarse</span>
                                <span wire:loading wire:target="register">Enviando…</span>
                            </x-btn>
                            <p class="text-[14px] text-black">¿Ya tenés cuenta? <button type="button" wire:click="showLogin" class="underline hover:text-xu-blue cursor-pointer">Iniciar sesión</button></p>
                        </div>
                    </form>

                @else
                    <div class="text-center space-y-4 py-4">
                        <div class="mx-auto w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <p id="login-titulo" class="text-[18px] font-semibold text-black">¡Gracias por registrarte!</p>
                        <p class="text-[14px] text-xu-text">Tu cuenta quedó pendiente de aprobación. Te vamos a avisar cuando esté activa para que puedas ingresar.</p>
                        <x-btn wire:click="showLogin" class="w-[184px]">Volver al ingreso</x-btn>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
