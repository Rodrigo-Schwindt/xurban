<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($clientes->hasPages()): ?>
<div class="flex items-center justify-between pt-2">
    <span class="text-[13px] text-slate-500">
        Mostrando <?php echo e($clientes->firstItem()); ?>–<?php echo e($clientes->lastItem()); ?> de <?php echo e($clientes->total()); ?>

    </span>
    <div class="flex gap-1">
        <?php echo e($clientes->links()); ?>

    </div>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/clientes/partials/pagination.blade.php ENDPATH**/ ?>