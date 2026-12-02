@props(['titulo', 'url' => null, 'icono' => null, 'compacto' => false])

{{--
    Fila de documento descargable del Figma.
    - Normal (Calidad, ficha de producto, zona privada): caja de ícono a la izquierda, título y flecha de descarga.
    - Compacto (RES 18/25): fila de 46px con ícono chico.
    Sin ícono propio se usa el isotipo X de la marca.
--}}
@php
    $iconoUrl = $icono ? Storage::url($icono) : asset('img/brand/icono-x.png');
    $tag = $url ? 'a' : 'div';
@endphp

@if($compacto)
    <{{ $tag }} @if($url) href="{{ $url }}" target="_blank" rel="noopener" download @endif
        {{ $attributes->merge(['class' => 'group flex items-center gap-[8px] h-[46px] px-[9px] border border-xu-gray rounded-[4px] bg-white text-[16px] leading-[24px] text-black transition ' . ($url ? 'hover:border-xu-blue' : 'cursor-default'), 'title' => $url ? null : 'Elegí un producto para descargar su documentación']) }}>
        <svg class="w-[13px] h-[14px] shrink-0 text-xu-deep" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9 2 2 4-4"/>
        </svg>
        <span class="flex-1 truncate">{{ $titulo }}</span>
        <img src="{{ asset('img/icons/download.svg') }}" alt="" width="16" height="16" class="shrink-0 group-hover:translate-y-0.5 transition-transform">
    </{{ $tag }}>
@else
    <{{ $tag }} @if($url) href="{{ $url }}" target="_blank" rel="noopener" download @endif
        {{ $attributes->merge(['class' => 'xu-document group flex items-center h-[63px] border border-xu-gray rounded-[4px] bg-white overflow-hidden transition ' . ($url ? 'hover:border-xu-blue hover:shadow-sm' : '')]) }}>
        <span class="xu-document-icon w-[104px] h-full shrink-0 bg-[#f8f8f8] flex items-center justify-center">
            <img src="{{ $iconoUrl }}" alt="" class="max-h-[49px] max-w-[88px] object-contain">
        </span>
        <span class="xu-document-title flex-1 px-[18px] text-[16px] leading-[normal] text-black truncate">{{ $titulo }}</span>
        @if($url)
            <img src="{{ asset('img/icons/download.svg') }}" alt="Descargar" width="16" height="16" class="mr-[28px] shrink-0 group-hover:translate-y-0.5 transition-transform">
        @endif
    </{{ $tag }}>
@endif
