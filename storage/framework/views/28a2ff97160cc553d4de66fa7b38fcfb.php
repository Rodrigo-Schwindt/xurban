<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
<?php
    $hasChildren = $item->childrenRecursive->isNotEmpty();
    $startsOpen = in_array($item->id, $openCategoryIds ?? [], true);
    $isSelected = (int) $category === (int) $item->id;
    $alpineClickParts = [];
    if ($hasChildren) { $alpineClickParts[] = 'open = !open'; }
    if (! $isSelected) { $alpineClickParts[] = 'filtersOpen = false'; }
    $alpineClick = implode('; ', $alpineClickParts);
?>
<li x-data="{ open: <?php echo e($startsOpen ? 'true' : 'false'); ?> }" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'product-category-node-'.e($item->id).'-'.e($category ?? 'all').''; ?>wire:key="product-category-node-<?php echo e($item->id); ?>-<?php echo e($category ?? 'all'); ?>">
    <button type="button"
            <?php if(! $isSelected): ?>
            wire:click="setCategory(<?php echo e($item->id); ?>)"
            <?php endif; ?>
            <?php if($alpineClick !== ''): ?> x-on:click="<?php echo e($alpineClick); ?>" <?php endif; ?>
            class="w-full flex items-center justify-between gap-2 py-1.5 text-[15px] transition-colors cursor-pointer <?php echo e($isSelected ? 'text-[#F00] font-semibold' : 'text-[#555] hover:text-[#F00]'); ?>"
            style="padding-left: <?php echo e($level * 14); ?>px;">
        <span class="text-left uppercase"><?php echo e($item->title); ?></span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasChildren): ?>
        <svg class="w-3.5 h-3.5 flex-shrink-0 transition-transform duration-200"
             :class="open ? 'rotate-90' : ''"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasChildren): ?>
    <div
        x-cloak
        class="overflow-hidden transition-all duration-300 ease-out"
        style="<?php echo e($startsOpen ? 'max-height: 900px; opacity: 1; transform: translateY(0);' : 'max-height: 0; opacity: 0; transform: translateY(-4px);'); ?>"
        x-bind:style="open
            ? 'max-height: 900px; opacity: 1; transform: translateY(0);'
            : 'max-height: 0; opacity: 0; transform: translateY(-4px);'"
    >
        <ul class="space-y-1 pt-0.5">
            <?php echo $__env->make('livewire.vistas.productos.partials.category-tree', [
                'items' => $item->childrenRecursive,
                'level' => $level + 1,
                'openCategoryIds' => $openCategoryIds ?? [],
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </ul>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</li>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/vistas/productos/partials/category-tree.blade.php ENDPATH**/ ?>