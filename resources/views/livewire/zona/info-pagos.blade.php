@component('layouts.zone')
@php
    $input = 'mt-[5px] w-full h-[38px] border border-xu-gray rounded-[4px] px-3 text-[15px] bg-white focus:outline-none focus:border-xu-blue';
@endphp
<section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[95px] pb-[100px] grid grid-cols-1 lg:grid-cols-[392px_1fr] gap-8 lg:gap-6 items-start">
    <div>
        <h1 class="text-[18px] font-semibold text-black">{{ $config?->info_pagos_titulo ?: 'Cuentas bancarias para efectuar el depósito:' }}</h1>
        @if($config?->info_pagos)
            <div class="xu-rich mt-[24px] text-[15px] leading-[1.6] text-black">{!! $config->info_pagos !!}</div>
        @endif
    </div>

    <form action="{{ route('cliente.info-pagos.enviar') }}" method="POST" enctype="multipart/form-data"
          class="bg-[#f8f8f8] rounded-[4px] px-[16px] py-[20px] grid grid-cols-1 sm:grid-cols-6 gap-x-[24px] gap-y-[24px]" x-data="{ archivo: '' }">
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
            <label for="ip-fecha" class="block text-[15px]">Fecha*</label>
            <input id="ip-fecha" type="date" name="fecha" value="{{ old('fecha') }}" required class="{{ $input }}">
        </div>
        <div class="sm:col-span-3">
            <label for="ip-importe" class="block text-[15px]">Importe*</label>
            <input id="ip-importe" type="number" name="importe" value="{{ old('importe') }}" step="0.01" min="0" required class="{{ $input }}">
        </div>
        <div class="sm:col-span-2">
            <label for="ip-banco" class="block text-[15px]">Banco*</label>
            <input id="ip-banco" type="text" name="banco" value="{{ old('banco') }}" required class="{{ $input }}">
        </div>
        <div class="sm:col-span-2">
            <label for="ip-sucursal" class="block text-[15px]">Sucursal*</label>
            <input id="ip-sucursal" type="text" name="sucursal" value="{{ old('sucursal') }}" required class="{{ $input }}">
        </div>
        <div class="sm:col-span-2">
            <label for="ip-facturas" class="block text-[15px]">Facturas canceladas</label>
            <input id="ip-facturas" type="text" name="facturas" value="{{ old('facturas') }}" class="{{ $input }}">
        </div>
        <div class="sm:col-span-6">
            <label for="ip-obs" class="block text-[15px]">Observaciones / Aclaraciones</label>
            <textarea id="ip-obs" name="observaciones" rows="5" class="{{ $input }} !h-[132px] py-2 resize-none">{{ old('observaciones') }}</textarea>
        </div>
        <div class="sm:col-span-3">
            <span class="block text-[15px]">Adjuntar archivo*</span>
            <label class="mt-[5px] flex items-center justify-between h-[38px] border border-xu-gray rounded-[4px] bg-white px-3 cursor-pointer">
                <span class="text-[13px] text-xu-text truncate" x-text="archivo || 'Seleccionar archivo'">Seleccionar archivo</span>
                <svg class="w-[18px] h-[18px] text-xu-deep shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V5m0 0L8 9m4-4l4 4M5 19h14"/></svg>
                <input type="file" name="archivo" required accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="archivo = $event.target.files[0]?.name || ''">
            </label>
        </div>
        <div class="sm:col-span-3 flex items-end justify-end gap-6">
            <span class="text-[13px] text-black">* campos obligatorios</span>
            <x-btn type="submit" class="w-[100px]">Enviar</x-btn>
        </div>
    </form>
</section>
@endcomponent
