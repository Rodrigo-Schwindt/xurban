<div>
    {{-- Mismo diseño que "Mis datos" del comprador de la tienda (livewire/vistas/tienda/mis-datos) --}}
    @php
        $input = 'mt-[6px] block w-full h-[50px] border border-xu-gray rounded-[4px] px-[16px] text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15';
        $caja = 'border border-xu-gray rounded-[4px] p-6 sm:p-[30px]';
        $subtitulo = 'sm:col-span-2 pt-2 text-[13px] font-semibold uppercase tracking-wider text-xu-text';
    @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[74px] pb-[122px]">
        <h1 class="text-[28px] md:text-[32px] leading-[normal] font-semibold text-black">Mis datos</h1>
        <p class="mt-2 text-[16px] text-xu-text">Datos de tu cuenta de distribuidor. Los usamos para tus pedidos, la facturación y para contactarte.</p>

        <div class="mt-[40px] grid grid-cols-1 lg:grid-cols-[1fr_392px] gap-6 items-start">
            {{-- Empresa, contacto y dirección --}}
            <form wire:submit="guardarDatos" novalidate class="{{ $caja }}">
                <h2 class="text-[24px] leading-[normal] text-black">Datos de la empresa</h2>
                <div class="mt-[30px] grid grid-cols-1 sm:grid-cols-2 gap-x-[24px] gap-y-[28px] text-[16px] leading-[19px] text-black">
                    <div class="sm:col-span-2">
                        <label for="zd-nombre" class="block">Razón social / Nombre *</label>
                        <input id="zd-nombre" type="text" wire:model="nombre" autocomplete="organization" class="{{ $input }} {{ $errors->has('nombre') ? '!border-red-400' : '' }}">
                        @error('nombre') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="zd-cuit" class="block">CUIT</label>
                        <input id="zd-cuit" type="text" wire:model="cuit" inputmode="numeric" placeholder="30-12345678-9" class="{{ $input }} {{ $errors->has('cuit') ? '!border-red-400' : '' }}">
                        @error('cuit') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="zd-iva" class="block">Condición frente al IVA</label>
                        <select id="zd-iva" wire:model="condicionIva" class="{{ $input }} pr-10 appearance-none bg-no-repeat bg-[right_14px_center] bg-[length:12px]"
                                style="background-image:url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 8' fill='none' stroke='%23202020' stroke-width='1.6'%3E%3Cpath d='M1 1.5l5 5 5-5'/%3E%3C/svg%3E&quot;)">
                            <option value="">Seleccioná una opción</option>
                            @foreach($condiciones as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                        </select>
                        @error('condicionIva') <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <p class="{{ $subtitulo }}">Contacto</p>
                    @foreach([
                        ['email', 'Email *', 'email', 'email', ''],
                        ['telefono', 'Teléfono *', 'tel', 'tel', ''],
                        ['contactoNombre', 'Persona de contacto', 'text', 'name', 'sm:col-span-2'],
                    ] as [$campo, $label, $tipo, $auto, $span])
                        <div class="{{ $span }}">
                            <label for="zd-{{ $campo }}" class="block">{{ $label }}</label>
                            <input id="zd-{{ $campo }}" type="{{ $tipo }}" wire:model="{{ $campo }}" autocomplete="{{ $auto }}" class="{{ $input }} {{ $errors->has($campo) ? '!border-red-400' : '' }}"
                                   @if($campo === 'contactoNombre') placeholder="Quién recibe los pedidos o consultas" @endif>
                            @error($campo) <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endforeach

                    <p class="{{ $subtitulo }}">Dirección</p>
                    @foreach([
                        ['domicilio', 'Domicilio', 'street-address', 'sm:col-span-2'],
                        ['localidad', 'Localidad', 'address-level2', ''],
                        ['provincia', 'Provincia', 'address-level1', ''],
                        ['codigoPostal', 'Código postal', 'postal-code', ''],
                    ] as [$campo, $label, $auto, $span])
                        <div class="{{ $span }}">
                            <label for="zd-{{ $campo }}" class="block">{{ $label }}</label>
                            <input id="zd-{{ $campo }}" type="text" wire:model="{{ $campo }}" autocomplete="{{ $auto }}" class="{{ $input }} {{ $errors->has($campo) ? '!border-red-400' : '' }}">
                            @error($campo) <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
                <div class="mt-[36px] flex flex-wrap items-center justify-between gap-4">
                    <span class="text-[16px] text-black">*Campos obligatorios</span>
                    <x-btn type="submit" class="w-[184px]" wire:loading.attr="disabled" wire:target="guardarDatos">
                        <span wire:loading.remove wire:target="guardarDatos">Guardar datos</span>
                        <span wire:loading wire:target="guardarDatos">Guardando…</span>
                    </x-btn>
                </div>
                @if($datosGuardados)
                    <x-form-enviado wire:key="datos-{{ $datosGuardados }}" class="mt-5" mensaje="Tus datos quedaron guardados." />
                @endif
            </form>

            <div class="space-y-6">
                {{-- Cuenta (solo lectura) --}}
                <div class="{{ $caja }}">
                    <h2 class="text-[24px] leading-[normal] text-black">Tu cuenta</h2>
                    <dl class="mt-[22px] space-y-[14px] text-[16px]">
                        <div>
                            <dt class="text-[14px] text-xu-text">Usuario para ingresar</dt>
                            <dd class="mt-[2px] text-black font-medium break-all">{{ $usuario }}</dd>
                        </div>
                        <div>
                            <dt class="text-[14px] text-xu-text">También podés ingresar con tu email</dt>
                            <dd class="mt-[2px] text-black break-all">{{ $email }}</dd>
                        </div>
                    </dl>
                    <p class="mt-[18px] text-[13px] text-xu-text">Para cambiar el usuario o tus descuentos, escribinos desde <a wire:navigate href="{{ route('contacto') }}" class="underline hover:text-xu-blue">Contacto</a>.</p>
                </div>

                {{-- Contraseña --}}
                <form wire:submit="cambiarPassword" novalidate class="{{ $caja }}">
                    <h2 class="text-[24px] leading-[normal] text-black">Contraseña</h2>
                    <div class="mt-[30px] space-y-[28px] text-[16px] leading-[19px] text-black">
                        @foreach([
                            ['passwordActual', 'Contraseña actual', 'current-password'],
                            ['password', 'Contraseña nueva', 'new-password'],
                            ['password_confirmation', 'Repetir contraseña nueva', 'new-password'],
                        ] as [$campo, $label, $auto])
                            <div>
                                <label for="zd-{{ $campo }}" class="block">{{ $label }}</label>
                                <input id="zd-{{ $campo }}" type="password" wire:model="{{ $campo }}" autocomplete="{{ $auto }}" class="{{ $input }} {{ $errors->has($campo) ? '!border-red-400' : '' }}">
                                @error($campo) <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                        <p class="text-[13px] text-xu-text -mt-3">Mínimo 8 caracteres.</p>
                    </div>
                    <x-btn type="submit" class="mt-[30px] w-full" wire:loading.attr="disabled" wire:target="cambiarPassword">
                        <span wire:loading.remove wire:target="cambiarPassword">Cambiar contraseña</span>
                        <span wire:loading wire:target="cambiarPassword">Guardando…</span>
                    </x-btn>
                    @if($passwordGuardada)
                        <x-form-enviado wire:key="pass-{{ $passwordGuardada }}" class="mt-5" mensaje="Tu contraseña quedó actualizada." />
                    @endif
                </form>
            </div>
        </div>
    </section>
</div>
