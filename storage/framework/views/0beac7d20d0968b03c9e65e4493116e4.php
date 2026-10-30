<?php $__env->startSection('content'); ?>
<?php
    $tiposEntrega = old('entrega_nombre')
        ? collect(old('entrega_nombre'))->map(fn ($nombre, $i) => [
            'nombre' => $nombre,
            'costo'  => old('entrega_costo.' . $i, 0),
          ])->values()->all()
        : ($config->tipos_entrega ?? []);

    $formasPago = old('pago_nombre')
        ? collect(old('pago_nombre'))->map(fn ($nombre, $i) => [
            'nombre'    => $nombre,
            'descuento' => old('pago_descuento.' . $i, 0),
          ])->values()->all()
        : ($config->formas_pago ?? []);
?>
<div class="bg-white border border-slate-200 rounded-md shadow-sm p-8 space-y-8 animate-fadeIn">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-semibold text-slate-900">Configuración del Carrito</h2>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div class="px-4 py-3 rounded-md bg-green-50 border border-green-200 text-green-700 text-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form action="<?php echo e(route('admin.carrito-config.save')); ?>" method="POST"
          class="space-y-8">
        <?php echo csrf_field(); ?>

        
        <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6 space-y-6">
            <h3 class="text-base font-semibold text-slate-700 border-b border-slate-100 pb-3">Textos</h3>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Información importante
                    <span class="text-slate-400 font-normal">(texto lateral izquierdo)</span>
                </label>
                <textarea id="editor-informacion" name="informacion" rows="6"
                          class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"><?php echo e(old('informacion', $config->informacion)); ?></textarea>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['informacion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Placeholder "Escribinos un mensaje"
                </label>
                <input type="text" name="escribenos" value="<?php echo e(old('escribenos', $config->escribenos)); ?>"
                       placeholder="Ej: Días especiales de entrega, cambios de domicilio..."
                       class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm <?php $__errorArgs = ['escribenos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['escribenos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="border-t border-slate-100 pt-6 space-y-4">
                <p class="text-sm font-semibold text-slate-700">
                    Información de pagos
                    <span class="text-slate-400 font-normal">(texto lateral izquierdo del formulario "Info de pagos")</span>
                </p>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Título</label>
                    <input type="text" name="info_pagos_titulo" value="<?php echo e(old('info_pagos_titulo', $config->info_pagos_titulo)); ?>"
                           placeholder="Ej: Cuentas bancarias para efectuar el depósito:"
                           class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm <?php $__errorArgs = ['info_pagos_titulo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['info_pagos_titulo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Descripción</label>
                    <textarea id="editor-info-pagos" name="info_pagos" rows="8"
                              class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"><?php echo e(old('info_pagos', $config->info_pagos)); ?></textarea>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['info_pagos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6 space-y-4"
             x-data="{
                tipos: <?php echo e(\Illuminate\Support\Js::from($tiposEntrega)); ?>,
                agregar() { this.tipos.push({ nombre: '', costo: 0 }); },
                quitar(i) { this.tipos.splice(i, 1); }
             }">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-semibold text-slate-700">Tipos de entrega</h3>
                <button type="button" @click="agregar()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Agregar
                </button>
            </div>

            <p class="text-xs text-slate-500">Cada tipo de entrega se muestra como opción en el carrito. El costo se suma al total del pedido. Dejá el costo en 0 para opciones gratuitas (ej: retiro en local).</p>

            <template x-if="tipos.length === 0">
                <p class="text-sm text-slate-400 py-4 text-center border border-dashed border-slate-200 rounded-md">
                    No hay tipos de entrega. Agregá al menos uno.
                </p>
            </template>

            <div class="space-y-3">
                <template x-for="(tipo, i) in tipos" :key="i">
                    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                        <div class="flex-1 w-full">
                            <label class="block text-xs font-medium text-slate-500 mb-1" x-show="i === 0">Nombre</label>
                            <input type="text" x-model="tipo.nombre" :name="`entrega_nombre[${i}]`"
                                   placeholder="Ej: Retiro cliente"
                                   class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </div>
                        <div class="w-full sm:w-40">
                            <label class="block text-xs font-medium text-slate-500 mb-1" x-show="i === 0">Costo</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">$</span>
                                <input type="number" x-model="tipo.costo" :name="`entrega_costo[${i}]`"
                                       step="0.01" min="0"
                                       class="w-full pl-7 pr-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                            </div>
                        </div>
                        <button type="button" @click="quitar(i)"
                                class="h-[38px] w-[38px] flex items-center justify-center rounded-md border border-red-200 text-red-500 hover:bg-red-50 transition shrink-0"
                                title="Quitar">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        
        <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6">
            <h3 class="text-base font-semibold text-slate-700 border-b border-slate-100 pb-3 mb-6">IVA</h3>
            <div class="max-w-xs">
                <label class="block text-sm font-medium text-slate-700 mb-2">IVA aplicado al pedido</label>
                <div class="relative">
                    <input type="number" name="iva" step="0.01" min="0" max="100"
                           value="<?php echo e(old('iva', $config->iva ?? 21)); ?>"
                           class="w-full pl-4 pr-10 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm <?php $__errorArgs = ['iva'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">%</span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['iva'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <p class="mt-2 text-xs text-slate-500">Se suma al total del pedido (ej: 21%).</p>
            </div>
        </div>

        
        <div class="bg-white border border-slate-200 rounded-md shadow-sm p-6 space-y-4"
             x-data="{
                formas: <?php echo e(\Illuminate\Support\Js::from($formasPago)); ?>,
                agregar() { this.formas.push({ nombre: '', descuento: 0 }); },
                quitar(i) { this.formas.splice(i, 1); }
             }">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-semibold text-slate-700">Formas de pago</h3>
                <button type="button" @click="agregar()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Agregar
                </button>
            </div>

            <p class="text-xs text-slate-500">Cada forma de pago se muestra como opción en el carrito. El descuento (%) se aplica sobre el subtotal. Si no cargás ninguna, la sección no aparece en el carrito.</p>

            <template x-if="formas.length === 0">
                <p class="text-sm text-slate-400 py-4 text-center border border-dashed border-slate-200 rounded-md">
                    No hay formas de pago. Agregá al menos una.
                </p>
            </template>

            <div class="space-y-3">
                <template x-for="(forma, i) in formas" :key="i">
                    <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
                        <div class="flex-1 w-full">
                            <label class="block text-xs font-medium text-slate-500 mb-1" x-show="i === 0">Nombre</label>
                            <input type="text" x-model="forma.nombre" :name="`pago_nombre[${i}]`"
                                   placeholder="Ej: Contado"
                                   class="w-full px-4 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        </div>
                        <div class="w-full sm:w-40">
                            <label class="block text-xs font-medium text-slate-500 mb-1" x-show="i === 0">Descuento</label>
                            <div class="relative">
                                <input type="number" x-model="forma.descuento" :name="`pago_descuento[${i}]`"
                                       step="0.01" min="0" max="100"
                                       class="w-full pl-4 pr-10 py-2 border border-slate-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">%</span>
                            </div>
                        </div>
                        <button type="button" @click="quitar(i)"
                                class="h-[38px] w-[38px] flex items-center justify-center rounded-md border border-red-200 text-red-500 hover:bg-red-50 transition shrink-0"
                                title="Quitar">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex gap-4 pt-2">
            <button type="submit"
                    class="px-6 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition font-medium">
                Guardar configuración
            </button>
        </div>
    </form>
</div>

<style>
@keyframes fadeIn { from { opacity:0; transform:translateY(8px) } to { opacity:1; transform:translateY(0) } }
.animate-fadeIn { animation: fadeIn .35s ease; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.CKEDITOR && document.getElementById('editor-informacion')) CKEDITOR.replace('editor-informacion');
    if (window.CKEDITOR && document.getElementById('editor-info-pagos')) CKEDITOR.replace('editor-info-pagos');
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/carrito/config.blade.php ENDPATH**/ ?>