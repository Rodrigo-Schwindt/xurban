@foreach($items as $item)
@php
    $hasChildren = $item->childrenRecursive->isNotEmpty();
    $startsOpen = in_array($item->id, $openCategoryIds ?? [], true);
    $isSelected = (int) $category === (int) $item->id;
    $alpineClickParts = [];
    if ($hasChildren) { $alpineClickParts[] = 'open = !open'; }
    if (! $isSelected) { $alpineClickParts[] = 'filtersOpen = false'; }
    $alpineClick = implode('; ', $alpineClickParts);
@endphp
<li x-data="{ open: {{ $startsOpen ? 'true' : 'false' }} }" wire:key="product-category-node-{{ $item->id }}-{{ $category ?? 'all' }}">
    <button type="button"
            @if(! $isSelected)
            wire:click="setCategory({{ $item->id }})"
            @endif
            @if($alpineClick !== '') x-on:click="{{ $alpineClick }}" @endif
            class="w-full flex items-center justify-between gap-2 py-1.5 text-[15px] transition-colors cursor-pointer {{ $isSelected ? 'text-[#F00] font-semibold' : 'text-[#555] hover:text-[#F00]' }}"
            style="padding-left: {{ $level * 14 }}px;">
        <span class="text-left uppercase">{{ $item->title }}</span>
        @if($hasChildren)
        <svg class="w-3.5 h-3.5 flex-shrink-0 transition-transform duration-200"
             :class="open ? 'rotate-90' : ''"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        @endif
    </button>
    @if($hasChildren)
    <div
        x-cloak
        class="overflow-hidden transition-all duration-300 ease-out"
        style="{{ $startsOpen ? 'max-height: 900px; opacity: 1; transform: translateY(0);' : 'max-height: 0; opacity: 0; transform: translateY(-4px);' }}"
        x-bind:style="open
            ? 'max-height: 900px; opacity: 1; transform: translateY(0);'
            : 'max-height: 0; opacity: 0; transform: translateY(-4px);'"
    >
        <ul class="space-y-1 pt-0.5">
            @include('livewire.vistas.productos.partials.category-tree', [
                'items' => $item->childrenRecursive,
                'level' => $level + 1,
                'openCategoryIds' => $openCategoryIds ?? [],
            ])
        </ul>
    </div>
    @endif
</li>
@endforeach
