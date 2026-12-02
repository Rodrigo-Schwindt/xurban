<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Restablecer contraseña']]" />

    @php $campo = 'w-full h-[46px] px-[15px] border border-xu-gray rounded-[4px] text-[16px] bg-white focus:outline-none focus:border-xu-blue focus:ring-2 focus:ring-xu-blue/15'; @endphp
    <section class="max-w-[420px] mx-auto px-4 pt-[59px] pb-[120px]">
        <h1 class="text-[28px] md:text-[32px] font-semibold text-black">Elegí una contraseña nueva</h1>
        <p class="mt-2 text-[15px] text-xu-text">Después de guardarla vas a quedar con la sesión iniciada.</p>

        <form wire:submit="guardar" class="mt-8 space-y-[22px]" novalidate>
            <div>
                <label for="rc-email" class="block text-[16px] text-black mb-[10px]">Email</label>
                <input id="rc-email" type="email" wire:model="email" autocomplete="email" class="{{ $campo }} {{ $errors->has('email') ? '!border-red-400' : '' }}">
                @error('email') <p class="text-red-600 text-[13px] mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="rc-password" class="block text-[16px] text-black mb-[10px]">Contraseña nueva</label>
                <input id="rc-password" type="password" wire:model="password" autocomplete="new-password" class="{{ $campo }} {{ $errors->has('password') ? '!border-red-400' : '' }}">
                @error('password') <p class="text-red-600 text-[13px] mt-1">{{ $message }}</p> @enderror
                <p class="text-[12px] text-xu-text mt-1">Mínimo 8 caracteres.</p>
            </div>
            <div>
                <label for="rc-password2" class="block text-[16px] text-black mb-[10px]">Repetir contraseña</label>
                <input id="rc-password2" type="password" wire:model="password_confirmation" autocomplete="new-password" class="{{ $campo }}">
            </div>
            <x-btn type="submit" class="w-full" wire:loading.attr="disabled" wire:target="guardar">
                <span wire:loading.remove wire:target="guardar">Guardar contraseña</span>
                <span wire:loading wire:target="guardar">Guardando…</span>
            </x-btn>
        </form>
    </section>
</div>
