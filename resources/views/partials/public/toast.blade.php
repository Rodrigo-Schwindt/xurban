{{--
    Toast global. Escucha el evento de ventana "show-toast" (desde Livewire: $this->dispatch('show-toast', [...]))
    y muestra también el flash session('toast') que dejan los controllers al redirigir.
    El evento "toast" (con title) lo maneja el componente Footer.
    Ojo: el listener va con x-on:, no con @ — Blade compila "@show" como directiva y se come el atributo.
--}}
@php
    $flashToast = session('toast')
        ?? (session('success') ? ['message' => session('success'), 'type' => 'success'] : null)
        ?? (session('error') ? ['message' => session('error'), 'type' => 'error'] : null);
@endphp
<div x-data="{
        show: false, message: '', type: 'success', timer: null,
        lanzar(d) {
            const p = Array.isArray(d) ? (d[0] || {}) : (d || {});
            this.message = p.message || 'Operación exitosa';
            this.type = p.type || 'success';
            this.show = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.show = false, p.duration || 4200);
        }
     }"
     x-init="@if($flashToast) $nextTick(() => lanzar(@js($flashToast))) @endif"
     x-on:show-toast.window="lanzar($event.detail)"
     x-show="show" x-cloak x-transition.opacity
     class="fixed top-5 left-1/2 -translate-x-1/2 z-[9999] w-[calc(100vw-2rem)] max-w-[420px] bg-white rounded-lg border border-xu-line shadow-[0_18px_50px_rgba(0,0,0,0.18)] overflow-hidden">
    <div class="flex items-center gap-3 px-4 py-3">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full"
              :class="type === 'success' ? 'bg-xu-blue/10 text-xu-blue' : (type === 'error' ? 'bg-red-100 text-red-600' : 'bg-slate-100 text-slate-600')">
            <svg x-show="type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <svg x-show="type !== 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <p class="flex-1 text-[15px] text-black" x-text="message"></p>
        <button type="button" @click="show = false" class="text-xu-text hover:text-black" aria-label="Cerrar">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
</div>
