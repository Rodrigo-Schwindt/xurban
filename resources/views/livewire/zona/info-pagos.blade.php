@component('layouts.zone')
@php
    $input = 'mt-[8px] w-full h-[48px] border border-xu-gray rounded-[4px] px-[10px] text-[16px] bg-white focus:outline-none focus:border-xu-blue';
@endphp
<section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[50px] pb-[129px] grid grid-cols-1 min-[76.25rem]:grid-cols-[392px_1fr] gap-8 min-[76.25rem]:gap-6 items-start">
    <div>
        <h1 class="text-[18px] leading-[22px] font-semibold text-black">{{ $config?->info_pagos_titulo ?: 'Cuentas bancarias para efectuar el depósito:' }}</h1>
        @if($config?->info_pagos)
            <div class="xu-rich mt-[29px] text-[16px] leading-[24px] text-black">{!! $config->info_pagos !!}</div>
        @endif
    </div>

    <form action="{{ route('cliente.info-pagos.enviar') }}" method="POST" enctype="multipart/form-data"
          class="bg-[#f8f8f8] rounded-[4px] pl-[18px] pr-[16px] pt-[28px] pb-[39px] grid grid-cols-1 sm:grid-cols-6 gap-x-[22px] gap-y-[24px]" x-data="{ archivo: '' }">
        @csrf
        @if(session('success'))
            <div class="sm:col-span-6 alert-success rounded-[4px] bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-[14px]">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="sm:col-span-6 rounded-[4px] bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-[14px]">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <div class="sm:col-span-3">
            <label for="ip-fecha" class="block text-[16px] leading-[24px]">Fecha*</label>
            <input id="ip-fecha" type="date" name="fecha" value="{{ old('fecha') }}" required class="{{ $input }}">
        </div>
        <div class="sm:col-span-3">
            <label for="ip-importe" class="block text-[16px] leading-[24px]">Importe*</label>
            <input id="ip-importe" type="number" name="importe" value="{{ old('importe') }}" step="0.01" min="0" required class="{{ $input }}">
        </div>
        <div class="sm:col-span-2">
            <label for="ip-banco" class="block text-[16px] leading-[24px]">Banco*</label>
            <input id="ip-banco" type="text" name="banco" value="{{ old('banco') }}" required class="{{ $input }}">
        </div>
        <div class="sm:col-span-2">
            <label for="ip-sucursal" class="block text-[16px] leading-[24px]">Sucursal*</label>
            <input id="ip-sucursal" type="text" name="sucursal" value="{{ old('sucursal') }}" required class="{{ $input }}">
        </div>
        <div class="sm:col-span-2">
            <label for="ip-facturas" class="block text-[16px] leading-[24px]">Facturas canceladas</label>
            <input id="ip-facturas" type="text" name="facturas" value="{{ old('facturas') }}" class="{{ $input }}">
        </div>
        <div class="sm:col-span-6">
            <label for="ip-obs" class="block text-[16px] leading-[24px]">Observaciones / Aclaraciones</label>
            <textarea id="ip-obs" name="observaciones" rows="5" class="{{ $input }} block !h-[170px] py-2 resize-none">{{ old('observaciones') }}</textarea>
        </div>
        <div class="sm:col-span-3">
            <span class="block text-[16px] leading-[24px]">Adjuntar archivo*</span>
            <label class="mt-[8px] flex items-center justify-between h-[48px] border border-xu-gray rounded-[4px] bg-white pl-[10px] pr-[16px] cursor-pointer">
                <span class="text-[14px] text-xu-text truncate" x-text="archivo || 'Seleccionar archivo'">Seleccionar archivo</span>
                <svg class="w-[20px] h-[20px] text-xu-deep shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V5m0 0L8 9m4-4l4 4M5 19h14"/></svg>
                <input type="file" name="archivo" required accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="archivo = $event.target.files[0]?.name || ''">
            </label>
        </div>
        <div class="sm:col-span-3 flex items-end justify-end gap-[18px]">
            <span class="text-[16px] leading-[normal] text-black">* campos obligatorios</span>
            <x-btn type="submit" class="w-[107px] mb-[0px] -translate-y-[0px]">Enviar</x-btn>
        </div>
    </form>
</section>
@endcomponent
