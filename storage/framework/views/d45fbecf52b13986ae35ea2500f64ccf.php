<?php $__env->startSection('content'); ?>
<div class="space-y-8 animate-fadeIn">
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-8 space-y-2">
        <h2 class="text-2xl font-semibold text-slate-900">Cuenta corriente</h2>
        <p class="text-slate-600 text-sm">Cargá las facturas / movimientos de cada cliente. El cliente las ve y descarga desde su zona privada.</p>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="px-4 py-3 rounded-md bg-green-50 border border-green-200 text-green-700 text-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6">
        <form method="GET" action="<?php echo e(route('admin.cuenta-corriente')); ?>" class="max-w-md">
            <label class="block text-sm font-medium text-slate-700 mb-2">Cliente</label>
            <select name="cliente" onchange="this.form.submit()"
                    class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                <option value="">— Seleccioná un cliente —</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cli): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <option value="<?php echo e($cli->id); ?>" <?php echo e($clienteSeleccionado && $clienteSeleccionado->id == $cli->id ? 'selected' : ''); ?>>
                    <?php echo e($cli->nombre); ?> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cli->email): ?> — <?php echo e($cli->email); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </form>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($clienteSeleccionado): ?>

    
    <form action="<?php echo e(route('admin.cuenta-corriente.store')); ?>" method="POST" enctype="multipart/form-data"
          class="bg-white border border-slate-200 rounded-md shadow-sm p-6 space-y-5">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="cliente_id" value="<?php echo e($clienteSeleccionado->id); ?>">
        <h3 class="text-base font-semibold text-slate-700 border-b border-slate-100 pb-3">
            Agregar movimiento — <span class="text-slate-900"><?php echo e($clienteSeleccionado->nombre); ?></span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Fecha</label>
                <input type="date" name="fecha" value="<?php echo e(old('fecha')); ?>" required
                       class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm <?php $__errorArgs = ['fecha'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nº de pedido</label>
                <input type="text" name="numero_pedido" value="<?php echo e(old('numero_pedido')); ?>"
                       class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nº de factura</label>
                <input type="text" name="numero_factura" value="<?php echo e(old('numero_factura')); ?>"
                       class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Importe</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">$</span>
                    <input type="number" name="importe" value="<?php echo e(old('importe')); ?>" step="0.01" min="0" required
                           class="w-full pl-7 pr-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm <?php $__errorArgs = ['importe'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Archivo</label>
                <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" required
                       class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 <?php $__errorArgs = ['archivo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> text-red-600 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            </div>
            <div class="md:col-span-2">
                <button type="submit"
                        class="w-full px-5 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition font-medium text-sm">
                    Agregar
                </button>
            </div>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <p class="text-sm text-red-600">Revisá los campos obligatorios (fecha, importe y archivo).</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </form>

    
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($movimientos->isEmpty()): ?>
            <p class="text-slate-500 text-sm text-center py-10">Este cliente no tiene movimientos cargados.</p>
        <?php else: ?>
        <div class="overflow-x-auto rounded-md border border-slate-200">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="p-3 text-left w-[150px]">Fecha</th>
                        <th class="p-3 text-left">Nº de pedido</th>
                        <th class="p-3 text-left">Nº de factura</th>
                        <th class="p-3 text-left w-[150px]">Importe</th>
                        <th class="p-3 text-left">Archivo</th>
                        <th class="p-3 text-center w-[160px]">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="p-3">
                            <input type="date" name="fecha" value="<?php echo e($mov->fecha?->format('Y-m-d')); ?>" form="form-mov-<?php echo e($mov->id); ?>"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </td>
                        <td class="p-3">
                            <input type="text" name="numero_pedido" value="<?php echo e($mov->numero_pedido); ?>" form="form-mov-<?php echo e($mov->id); ?>"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </td>
                        <td class="p-3">
                            <input type="text" name="numero_factura" value="<?php echo e($mov->numero_factura); ?>" form="form-mov-<?php echo e($mov->id); ?>"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </td>
                        <td class="p-3">
                            <div class="relative">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">$</span>
                                <input type="number" name="importe" value="<?php echo e($mov->importe); ?>" step="0.01" min="0" form="form-mov-<?php echo e($mov->id); ?>"
                                       class="w-full pl-6 pr-2 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                            </div>
                        </td>
                        <td class="p-3">
                            <a href="<?php echo e(\Storage::url($mov->archivo_path)); ?>" target="_blank"
                               class="inline-flex items-center gap-1.5 text-blue-600 hover:underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="truncate max-w-[140px]"><?php echo e($mov->archivo_nombre); ?></span>
                            </a>
                            <label class="block mt-1.5 text-xs text-slate-500">
                                Reemplazar:
                                <input type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png" form="form-mov-<?php echo e($mov->id); ?>"
                                       class="text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-slate-100 file:text-slate-600">
                            </label>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-2">
                                <form action="<?php echo e(route('admin.cuenta-corriente.update', $mov->id)); ?>" method="POST" enctype="multipart/form-data" id="form-mov-<?php echo e($mov->id); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition text-xs">
                                        Guardar
                                    </button>
                                </form>
                                <form action="<?php echo e(route('admin.cuenta-corriente.destroy', $mov->id)); ?>" method="POST"
                                      onsubmit="return confirm('¿Eliminar este movimiento?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-md transition" title="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-5"><?php echo e($movimientos->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php else: ?>
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-10 text-center text-slate-500 text-sm">
        Seleccioná un cliente para ver y cargar sus movimientos.
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<style>
@keyframes fadeIn { from { opacity:0; transform:translateY(8px) } to { opacity:1; transform:translateY(0) } }
.animate-fadeIn { animation: fadeIn .35s ease; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/cuenta-corriente/index.blade.php ENDPATH**/ ?>