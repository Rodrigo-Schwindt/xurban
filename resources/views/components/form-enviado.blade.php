@props(['mensaje', 'oscuro' => false])

{{--
    Confirmación junto al botón de un formulario Livewire, además del toast.
    Uso: @if($enviados) <x-form-enviado wire:key="enviado-{{ $enviados }}" mensaje="…" /> @endif
    ($enviados es un contador del componente: al cambiar la key, el aviso vuelve a aparecer en cada envío)
--}}
<div x-data="{ ver: true }" x-init="setTimeout(() => ver = false, 9000)" x-show="ver"
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     role="status" aria-live="polite"
     {{ $attributes->class([
         'flex items-start gap-3 rounded-[4px] px-4 py-3 text-[15px] leading-[1.4]',
         'bg-white/10 border border-white/30 text-white' => $oscuro,
         'bg-xu-blue/5 border border-xu-blue/25 text-xu-deep' => ! $oscuro,
     ]) }}>
    <span class="flex size-6 shrink-0 items-center justify-center rounded-full {{ $oscuro ? 'bg-white text-xu-deep' : 'bg-xu-gradient text-white' }}">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </span>
    <p class="pt-[2px]">{{ $mensaje }}</p>
</div>
