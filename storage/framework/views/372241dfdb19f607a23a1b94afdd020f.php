<table class="w-full text-sm border-collapse">
    <thead>
        <tr class="bg-slate-50 text-slate-600 font-semibold text-left">
            <th class="px-4 py-3 border-b border-slate-100">Nombre</th>
            <th class="px-4 py-3 border-b border-slate-100">Usuario</th>
            <th class="px-4 py-3 border-b border-slate-100">Email</th>
            <th class="px-4 py-3 border-b border-slate-100 text-center">Descuento</th>
            <th class="px-4 py-3 border-b border-slate-100 text-center">Estado</th>
            <th class="px-4 py-3 border-b border-slate-100 text-center">Acciones</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-50">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <tr class="hover:bg-slate-50 transition-colors">
            <td class="px-4 py-3 font-medium text-slate-800">
                <?php echo e($cliente->nombre); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cliente->cuit): ?>
                <span class="block text-[11px] text-slate-400">CUIT: <?php echo e($cliente->cuit); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td class="px-4 py-3 text-slate-600"><?php echo e($cliente->usuario); ?></td>
            <td class="px-4 py-3 text-slate-600"><?php echo e($cliente->email); ?></td>
            <td class="px-4 py-3 text-center text-slate-700 font-medium">
                <?php echo e(number_format($cliente->descuento, 0)); ?>%
            </td>
            <td class="px-4 py-3 text-center">
                <button
                    class="btn-toggle-activo px-2.5 py-1 rounded-full text-[12px] font-medium cursor-pointer transition-colors
                           <?php echo e($cliente->activo ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'); ?>"
                    data-id="<?php echo e($cliente->id); ?>">
                    <?php echo e($cliente->activo ? 'Activo' : 'Inactivo'); ?>

                </button>
            </td>
            <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center gap-2">
                    <a href="<?php echo e(route('clientes.edit', $cliente->id)); ?>"
                       class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded text-[12px] font-medium hover:bg-blue-100 transition-colors">
                        Editar
                    </a>
                    <button
                        class="btn-delete px-3 py-1.5 bg-red-50 text-red-700 rounded text-[12px] font-medium hover:bg-red-100 transition-colors cursor-pointer"
                        data-id="<?php echo e($cliente->id); ?>">
                        Eliminar
                    </button>
                </div>
            </td>
        </tr>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <tr>
            <td colspan="6" class="px-4 py-10 text-center text-slate-400">No se encontraron clientes</td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </tbody>
</table>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/clientes/partials/table.blade.php ENDPATH**/ ?>