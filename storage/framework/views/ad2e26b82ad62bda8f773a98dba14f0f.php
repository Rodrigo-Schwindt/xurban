<?php $__env->startSection('content'); ?>
<div class="space-y-8 animate-fadeIn">
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-8 space-y-2">
        <h2 class="text-2xl font-semibold text-slate-900">Listas de precios</h2>
        <p class="text-slate-600 text-sm">Subí los archivos de precios (PDF, Excel o CSV). Los clientes pueden descargarlos desde su zona privada.</p>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="px-4 py-3 rounded-md bg-green-50 border border-green-200 text-green-700 text-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <form action="<?php echo e(route('admin.lista-precios.store')); ?>" method="POST" enctype="multipart/form-data"
          class="bg-white border border-slate-200 rounded-md shadow-sm p-6 space-y-5">
        <?php echo csrf_field(); ?>
        <h3 class="text-base font-semibold text-slate-700 border-b border-slate-100 pb-3">Agregar lista</h3>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nombre</label>
                <input type="text" name="nombre" value="<?php echo e(old('nombre')); ?>"
                       placeholder="Ej: Lista mayorista - Junio 2026"
                       class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm <?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nombre'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Orden</label>
                <input type="number" name="orden" value="<?php echo e(old('orden', 0)); ?>" min="0"
                       class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-slate-700 mb-2">Archivo</label>
                <input type="file" name="archivo" accept=".pdf,.xls,.xlsx,.csv"
                       class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 <?php $__errorArgs = ['archivo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> text-red-600 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['archivo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                        class="w-full px-5 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition font-medium text-sm">
                    Agregar
                </button>
            </div>
        </div>
    </form>

    
    <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listas->isEmpty()): ?>
            <p class="text-slate-500 text-sm text-center py-10">No hay listas de precios cargadas.</p>
        <?php else: ?>
        <div class="overflow-x-auto rounded-md border border-slate-200">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 text-xs uppercase">
                    <tr>
                        <th class="p-3 text-left">Nombre</th>
                        <th class="p-3 text-left">Archivo</th>
                        <th class="p-3 text-center w-[90px]">Orden</th>
                        <th class="p-3 text-center w-[110px]">Publicado</th>
                        <th class="p-3 text-center w-[160px]">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $listas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lista): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="p-3">
                            <input type="text" name="nombre" value="<?php echo e($lista->nombre); ?>" form="form-lista-<?php echo e($lista->id); ?>"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </td>
                        <td class="p-3">
                            <a href="<?php echo e(Storage::url($lista->archivo_path)); ?>" target="_blank"
                               class="inline-flex items-center gap-1.5 text-blue-600 hover:underline">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="truncate max-w-[180px]"><?php echo e($lista->archivo_nombre); ?></span>
                            </a>
                            <label class="block mt-1.5 text-xs text-slate-500">
                                Reemplazar:
                                <input type="file" name="archivo" accept=".pdf,.xls,.xlsx,.csv" form="form-lista-<?php echo e($lista->id); ?>"
                                       class="text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-slate-100 file:text-slate-600">
                            </label>
                        </td>
                        <td class="p-3 text-center">
                            <input type="number" name="orden" value="<?php echo e($lista->orden ?? 0); ?>" min="0" form="form-lista-<?php echo e($lista->id); ?>"
                                   class="w-16 px-2 py-1.5 border border-slate-300 rounded-md text-center focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </td>
                        <td class="p-3 text-center">
                            <form action="<?php echo e(route('admin.lista-precios.toggle', $lista->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <label class="switch">
                                    <input type="checkbox" onchange="this.form.submit()" class="sr-only" <?php echo e($lista->publicado ? 'checked' : ''); ?>>
                                    <span class="slider"></span>
                                </label>
                            </form>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center justify-center gap-2">
                                <form action="<?php echo e(route('admin.lista-precios.update', $lista->id)); ?>" method="POST" enctype="multipart/form-data" id="form-lista-<?php echo e($lista->id); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PUT'); ?>
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition text-xs">
                                        Guardar
                                    </button>
                                </form>
                                <form action="<?php echo e(route('admin.lista-precios.destroy', $lista->id)); ?>" method="POST"
                                      onsubmit="return confirm('¿Eliminar esta lista de precios?')">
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

        <div class="mt-5"><?php echo e($listas->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>

<style>
@keyframes fadeIn { from { opacity:0; transform:translateY(8px) } to { opacity:1; transform:translateY(0) } }
.animate-fadeIn { animation: fadeIn .35s ease; }
.switch { position: relative; display: inline-block; width: 44px; height: 22px; }
.switch input { opacity: 0; width: 0; height: 0; }
.switch .slider { position: absolute; cursor: pointer; inset: 0; background-color: #cbd5e1; transition: .3s; border-radius: 9999px; }
.switch .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 2px; bottom: 2px; background-color: white; transition: .3s; border-radius: 9999px; }
.switch input:checked + .slider { background-color: royalblue; }
.switch input:checked + .slider:before { transform: translateX(22px); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/lista/index.blade.php ENDPATH**/ ?>