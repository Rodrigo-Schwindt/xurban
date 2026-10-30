@props(['novedad'])

{{-- Tarjeta "Novedades" del Figma (blog) --}}
@php
    $categoria = $novedad->novcategories->first()?->title;
    $extracto = \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($novedad->description ?? ''))), 95);
@endphp

<a wire:navigate href="{{ route('novedad.detalle', $novedad->id) }}"
   class="group relative flex flex-col rounded-[9px] overflow-hidden bg-white hover:shadow-[0_8px_24px_rgba(0,0,0,0.08)] transition-shadow">
    <div class="aspect-[392/300] overflow-hidden bg-slate-100">
        @if($novedad->image)
            <img src="{{ Storage::url($novedad->image) }}" alt="{{ $novedad->title }}" loading="lazy" class="size-full object-cover group-hover:scale-[1.03] transition-transform duration-300">
        @endif
    </div>
    <div class="flex flex-col flex-1 lg:flex-none lg:h-[240px] px-6 pt-6 pb-[21px]">
        @if($categoria)
            <p class="text-[14px] leading-[1.5] font-semibold text-xu-blue uppercase">{{ $categoria }}</p>
        @endif
        <p class="mt-[5px] text-[24px] leading-[1.2] text-[#202020] line-clamp-2 min-h-[58px]">{{ $novedad->title }}</p>
        <p class="mt-[5px] text-[16px] leading-[1.5] text-xu-text line-clamp-2">{{ $extracto }}</p>
        <div class="mt-auto pt-[21px] flex items-center justify-between">
            <span class="text-[16px] leading-[1.5] text-[#202020] opacity-50">Leer más</span>
            <img src="{{ asset('img/icons/arrow-forward.svg') }}" alt="" width="24" height="24" class="group-hover:translate-x-1 transition-transform">
        </div>
    </div>
    <span class="pointer-events-none absolute inset-0 border border-xu-line rounded-[9px]"></span>
</a>
