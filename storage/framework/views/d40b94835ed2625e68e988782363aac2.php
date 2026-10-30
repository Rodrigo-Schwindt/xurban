<?php $__env->startSection('content'); ?>
<div class="space-y-6 animate-fadeIn">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-semibold text-slate-800">
                Cotizaciones <span class="text-slate-400 font-normal text-base">(<?php echo e($cotizaciones->total()); ?>)</span>
            </h2>
            <p class="text-sm text-slate-500 mt-1">Solicitudes enviadas desde el formulario publico.</p>
        </div>
        <a href="<?php echo e(route('cotizaciones.create')); ?>" target="_blank" class="btn btn-ghost btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            Ver formulario
        </a>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <form method="GET" action="<?php echo e(route('admin.cotizaciones.index')); ?>" class="grid grid-cols-1 md:grid-cols-[1fr_220px_auto] gap-3">
            <div class="relative">
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Buscar por nombre, email, producto..."
                       class="f-input pl-9">
                <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="estado" class="f-select">
                <option value="todos" <?php if($estado === 'todos'): echo 'selected'; endif; ?>>Todos los estados</option>
                <option value="pendiente" <?php if($estado === 'pendiente'): echo 'selected'; endif; ?>>Pendientes</option>
                <option value="respondida" <?php if($estado === 'respondida'): echo 'selected'; endif; ?>>Respondidas</option>
                <option value="descartada" <?php if($estado === 'descartada'): echo 'selected'; endif; ?>>Descartadas</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm justify-center">Filtrar</button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== '' || $estado !== 'todos'): ?>
                <a href="<?php echo e(route('admin.cotizaciones.index')); ?>" class="btn btn-ghost btn-sm justify-center">Limpiar</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-left">Fecha</th>
                    <th class="px-4 py-3 text-left">Cliente</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Trabajo</th>
                    <th class="px-4 py-3 text-left hidden lg:table-cell">Producto</th>
                    <th class="px-4 py-3 text-center">Estado</th>
                    <th class="px-4 py-3 text-center hidden sm:table-cell">Mail</th>
                    <th class="px-4 py-3 text-center w-28">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $cotizaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cotizacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr class="hover:bg-slate-50/60 transition <?php echo e($cotizacion->leida_at ? '' : 'bg-red-50/30'); ?>">
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="font-medium text-slate-800"><?php echo e($cotizacion->created_at->format('d/m/Y')); ?></div>
                        <div class="text-xs text-slate-400"><?php echo e($cotizacion->created_at->format('H:i')); ?></div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800"><?php echo e($cotizacion->nombre); ?></div>
                        <div class="text-xs text-slate-400"><?php echo e($cotizacion->email); ?></div>
                        <div class="text-xs text-slate-400"><?php echo e($cotizacion->celular); ?></div>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <div><?php echo e(number_format($cotizacion->cantidad, 0, ',', '.')); ?> u.</div>
                        <div class="text-xs text-slate-400"><?php echo e(number_format((float) $cotizacion->diametro_mm, 2, ',', '.')); ?> mm x <?php echo e(number_format((float) $cotizacion->largo_mm, 2, ',', '.')); ?> mm</div>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <div class="font-medium text-slate-800 line-clamp-2"><?php echo e($cotizacion->producto_label); ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cotizacion->categoria_label): ?>
                        <div class="text-xs text-slate-400 line-clamp-1"><?php echo e($cotizacion->categoria_label); ?></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <?php
                            $estadoClasses = [
                                'respondida' => 'bg-green-100 text-green-700',
                                'descartada' => 'bg-slate-100 text-slate-600',
                                'pendiente' => 'bg-amber-100 text-amber-700',
                            ][$cotizacion->estado] ?? 'bg-amber-100 text-amber-700';
                        ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium <?php echo e($estadoClasses); ?>">
                            <?php echo e($cotizacion->estado_label); ?>

                        </span>
                    </td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cotizacion->mail_sent_at): ?>
                            <span class="text-green-600 text-xs">Enviado</span>
                        <?php elseif($cotizacion->mail_error): ?>
                            <span class="text-red-600 text-xs">Error</span>
                        <?php else: ?>
                            <span class="text-slate-400 text-xs">Pendiente</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="<?php echo e(route('admin.cotizaciones.show', $cotizacion)); ?>" class="text-blue-600 hover:text-blue-800" title="Ver">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-slate-400">No hay solicitudes de cotizacion.</td>
                </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div><?php echo e($cotizaciones->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/cotizaciones/index.blade.php ENDPATH**/ ?>