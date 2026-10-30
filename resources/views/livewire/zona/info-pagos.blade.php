@component('layouts.zone')

<div x-data="{ show: false }"
    x-init="setTimeout(() => show = true, 50)"
    x-show="show"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 transform -translate-y-4"
    x-transition:enter-end="opacity-100 transform translate-y-0">
<div class="max-w-[1224px] mx-auto px-4 lg:px-0 pt-[24px]">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-[13px] font-inter">
        <a wire:navigate href="{{ route('cliente.productos') }}" class="text-black font-bold">Inicio</a>
        <span class="text-black/50">/</span>
        <span class="text-black/60">Info de pagos</span>
    </nav>
</div>

<div class="max-w-[1224px] mx-auto px-4 lg:px-0 py-[40px]">
    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,360px)_1fr] gap-[40px] lg:gap-[64px] items-start">

        {{-- Columna izquierda: info bancaria (auto-administrable) --}}
        <div class="font-inter text-[15px] leading-[1.7] text-[#333]">
            @if($config && $config->info_pagos_titulo)
                <h2 class="text-[16px] font-semibold text-[#111] mb-4">{{ $config->info_pagos_titulo }}</h2>
            @endif
            @if($config && $config->info_pagos)
                <div class="prose prose-sm max-w-none">{!! $config->info_pagos !!}</div>
            @endif
        </div>

        {{-- Columna derecha: formulario --}}
        <div class="bg-[#F9F9F9] rounded-[8px] p-6 sm:p-8">

            @if($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('cliente.info-pagos.enviar') }}" method="POST" enctype="multipart/form-data"
                  x-data="{ archivo: 'Seleccionar archivo' }">
                @csrf

                {{-- Fecha / Importe --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-[#222] text-[16px] font-normal mb-2">Fecha*</label>
                        <input type="date" name="fecha" value="{{ old('fecha') }}" required
                               class="w-full h-[44px] px-4 rounded-[4px] border border-[#E0E0E0] bg-[#F9F9F9] text-[14px] text-[#333] focus:outline-none focus:border-[#F00]">
                    </div>
                    <div>
                        <label class="block text-[#222] text-[16px] font-normal mb-2">Importe*</label>
                        <input type="number" name="importe" value="{{ old('importe') }}" step="0.01" min="0" required
                               placeholder="0,00"
                               class="w-full h-[44px] px-4 rounded-[4px] border border-[#E0E0E0] bg-[#F9F9F9] text-[14px] text-[#333] focus:outline-none focus:border-[#F00]">
                    </div>
                </div>

                {{-- Banco / Sucursal / Facturas --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-5">
                    <div>
                        <label class="block text-[#222] text-[16px] font-normal mb-2">Banco*</label>
                        <input type="text" name="banco" value="{{ old('banco') }}" required
                               class="w-full h-[44px] px-4 rounded-[4px] border border-[#E0E0E0] bg-[#F9F9F9] text-[14px] text-[#333] focus:outline-none focus:border-[#F00]">
                    </div>
                    <div>
                        <label class="block text-[#222] text-[16px] font-normal mb-2">Sucursal*</label>
                        <input type="text" name="sucursal" value="{{ old('sucursal') }}" required
                               class="w-full h-[44px] px-4 rounded-[4px] border border-[#E0E0E0] bg-[#F9F9F9] text-[14px] text-[#333] focus:outline-none focus:border-[#F00]">
                    </div>
                    <div>
                        <label class="block text-[#222] text-[16px] font-normal mb-2">Facturas canceladas</label>
                        <input type="text" name="facturas" value="{{ old('facturas') }}"
                               class="w-full h-[44px] px-4 rounded-[4px] border border-[#E0E0E0] bg-[#F9F9F9] text-[14px] text-[#333] focus:outline-none focus:border-[#F00]">
                    </div>
                </div>

                {{-- Observaciones --}}
                <div class="mb-5">
                    <label class="block text-[#222] text-[16px] font-normal mb-2">Observaciones / Aclaraciones</label>
                    <textarea name="observaciones" rows="6"
                              class="w-full px-4 py-3 rounded-[4px] border border-[#E0E0E0] bg-[#F9F9F9] text-[14px] text-[#333] resize-none focus:outline-none focus:border-[#F00]">{{ old('observaciones') }}</textarea>
                </div>

                {{-- Adjuntar archivo --}}
                <label class="block text-[#222] text-[16px] font-normal mb-2">Adjuntar archivo*</label>
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="w-full sm:max-w-[360px]">
                        <input type="file" name="archivo" id="archivo-pago" class="hidden" required
                               accept=".pdf,.jpg,.jpeg,.png"
                               x-on:change="archivo = $event.target.files[0]?.name || 'Seleccionar archivo'">
                        <label for="archivo-pago"
                               class="flex items-center justify-between h-[44px] px-4 rounded-[4px] border border-[#E0E0E0] bg-[#F9F9F9] cursor-pointer">
                            <span class="text-[14px] text-[#777] truncate" x-text="archivo"></span>
                            <svg class="w-5 h-5 text-[#555] flex-shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0-12l-4 4m4-4l4 4"/>
                            </svg>
                        </label>
                    </div>

                    <span class="text-[16px] text-[#111] sm:ml-2">* Campos obligatorios</span>

                    <button type="submit"
                            class="sm:ml-auto inline-flex items-center justify-center w-[167px] h-[46px] px-10 rounded-[4px] bg-[#F00] text-white text-[16px] font-normal hover:bg-[#cc0000] transition-colors cursor-pointer">
                        Enviar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: @json(session('success')), type: 'success' } }));
    });
</script>
@endif

@endcomponent
