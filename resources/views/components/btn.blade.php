@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

{{-- Botones del Figma: primary (degradé navy), outline ("Ver todas"), white (sobre fondo oscuro) --}}
@php
    $base = 'inline-flex items-center justify-center h-[38px] px-[18px] rounded-[4px] text-[16px] whitespace-nowrap transition cursor-pointer disabled:opacity-60';
    $styles = [
        'primary' => 'bg-xu-gradient text-white hover:brightness-125',
        'outline' => 'bg-white border border-xu-deep text-xu-deep hover:bg-xu-deep hover:text-white',
        'white'   => 'bg-white text-xu-deep hover:bg-white/90',
    ][$variant] ?? '';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$base $styles"]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$base $styles"]) }}>{{ $slot }}</button>
@endif
