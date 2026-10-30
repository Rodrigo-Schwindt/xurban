@props(['items' => []])

{{-- Migas "Inicio / Sección" del Figma. $items = [['label' => ..., 'href' => ...|null], ...] --}}
<nav aria-label="Ruta de navegación" class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[27px] text-[12px] leading-[normal] text-black">
    <a wire:navigate href="{{ route('home') }}" class="font-semibold hover:text-xu-blue">Inicio</a>
    @foreach($items as $item)
        <span class="mx-[2px]">/</span>
        @if(! empty($item['href']) && ! $loop->last)
            <a wire:navigate href="{{ $item['href'] }}" class="font-semibold hover:text-xu-blue">{{ $item['label'] }}</a>
        @else
            <span>{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
