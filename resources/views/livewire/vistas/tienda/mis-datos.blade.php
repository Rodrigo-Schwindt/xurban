<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Mis datos']]" />

    @php
        $input = 'mt-[6px] block w-full h-[50px] border border-xu-gray rounded-[4px] px-[16px] text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15';
        $caja = 'border border-xu-gray rounded-[4px] p-6 sm:p-[30px]';
    @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] pb-[122px]">
        <h1 class="text-[28px] md:text-[32px] leading-[normal] font-semibold text-black">Mis datos</h1>
        <p class="mt-2 text-[16px] text-xu-text">Lo que cargues acá se completa solo en el carrito cuando hagas una compra.</p>

        <div class="mt-[40px] grid grid-cols-1 min-[76.25rem]:grid-cols-[1fr_392px] gap-6 items-start">
            {{-- Datos personales, facturación y envío (los mismos campos que el checkout) --}}
            <form wire:submit="guardarDatos" novalidate class="{{ $caja }}">
                <h2 class="text-[24px] leading-[normal] text-black">Datos de contacto y facturación</h2>
                <div class="mt-[30px] grid grid-cols-1 sm:grid-cols-2 gap-x-[24px] gap-y-[28px] text-[16px] leading-[19px] text-black">
                    @foreach([
                        ['nombre', 'Nombre y apellido / Razón social *', 'text', 'name', 'sm:col-span-2'],
                        ['email', 'Email *', 'email', 'email', ''],
                        ['celular', 'Celular *', 'tel', 'tel', ''],
                        ['cuit', 'CUIT / CUIL', 'text', 'off', ''],
                        ['direccion', 'Dirección', 'text', 'street-address', ''],
                        ['localidad', 'Localidad', 'text', 'address-level2', ''],
                        ['provincia', 'Provincia', 'text', 'address-level1', ''],
                        ['codigoPostal', 'Código postal', 'text', 'postal-code', ''],
                    ] as [$campo, $label, $tipo, $auto, $span])
                        <div class="{{ $span }}">
                            <label for="md-{{ $campo }}" class="block">{{ $label }}</label>
                            <input id="md-{{ $campo }}" type="{{ $tipo }}" wire:model="{{ $campo }}" autocomplete="{{ $auto }}" class="{{ $input }} {{ $errors->has($campo) ? '!border-red-400' : '' }}">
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
                    <x-form-enviado wire:key="datos-{{ $datosGuardados }}" class="mt-5" mensaje="Tus datos quedaron guardados. Se van a completar solos en tu próxima compra." />
                @endif
            </form>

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
                            <label for="md-{{ $campo }}" class="block">{{ $label }}</label>
                            <input id="md-{{ $campo }}" type="password" wire:model="{{ $campo }}" autocomplete="{{ $auto }}" class="{{ $input }} {{ $errors->has($campo) ? '!border-red-400' : '' }}">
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
    </section>
</div>
