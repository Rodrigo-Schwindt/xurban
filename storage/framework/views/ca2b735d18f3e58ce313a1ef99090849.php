<?php $__env->startSection('content'); ?>

<?php
$previews = [
    'image_banner' => $nosotros && $nosotros->image_banner ? asset('storage/' . $nosotros->image_banner) : null,
    'image'        => $nosotros && $nosotros->image        ? asset('storage/' . $nosotros->image)        : null,
    'image_1'      => $nosotros && $nosotros->image_1      ? asset('storage/' . $nosotros->image_1)      : null,
    'image_2'      => $nosotros && $nosotros->image_2      ? asset('storage/' . $nosotros->image_2)      : null,
    'image_3'      => $nosotros && $nosotros->image_3      ? asset('storage/' . $nosotros->image_3)      : null,
];
?>

<div class="animate-fadeIn space-y-6">

    <h2 class="text-xl font-semibold text-slate-800">Nosotros</h2>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
    <div class="alert-error">Revisá los campos marcados e intentá nuevamente.</div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form method="POST" action="<?php echo e(route('nosotros.save')); ?>" enctype="multipart/form-data" class="space-y-6">
        <?php echo csrf_field(); ?>

        
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
            <span class="sec-label">Banner (fondo de página)</span>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previews['image_banner']): ?>
                <img id="preview-image_banner" src="<?php echo e($previews['image_banner']); ?>" alt="Banner Nosotros"
                     class="w-full max-h-44 object-cover rounded-lg border border-slate-200">
            <?php else: ?>
                <div id="placeholder-image_banner" class="upload-zone">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p>Sin imagen</p>
                </div>
                <img id="preview-image_banner" class="hidden w-full max-h-44 object-cover rounded-lg border border-slate-200" alt="Banner Nosotros">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="flex gap-2 flex-wrap items-center">
                <input id="file-image_banner" type="file" name="image_banner" accept="image/*" class="hidden" onchange="previewImage(this,'image_banner')">
                <button type="button" onclick="document.getElementById('file-image_banner').click()" class="btn btn-primary btn-sm">
                    <?php echo e($previews['image_banner'] ? 'Cambiar Banner' : 'Subir Banner'); ?>

                </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previews['image_banner'] && $nosotros): ?>
                <button type="button" onclick="deleteImage('image_banner')" class="btn btn-danger btn-sm">Eliminar</button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <p class="upload-hint"><b>Tamaño ideal:</b> 1360×400 px &nbsp;·&nbsp; <b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Peso máx:</b> 3 MB</p>
        </div>

        
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-5">
            <span class="sec-label">Contenido principal</span>

            <div>
                <label class="f-label" for="title">Título</label>
                <input type="text" id="title" name="title" value="<?php echo e(old('title', $nosotros->title ?? '')); ?>" class="f-input">
            </div>
            <div>
                <label class="f-label" for="description">Descripción</label>
                <textarea name="description" id="description" rows="5" class="f-textarea"><?php echo e(old('description', $nosotros->description ?? '')); ?></textarea>
            </div>

            
            <div>
                <span class="sec-label block mb-2">Imagen principal</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                    <div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previews['image']): ?>
                            <img id="preview-image" src="<?php echo e($previews['image']); ?>" alt="Nosotros principal"
                                 class="w-full max-h-48 object-cover rounded-xl border border-slate-200 mb-3">
                        <?php else: ?>
                            <div id="placeholder-image" class="upload-zone mb-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p>Sin imagen</p>
                            </div>
                            <img id="preview-image" class="hidden w-full max-h-48 object-cover rounded-xl border border-slate-200 mb-3" alt="Principal">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <input id="file-image" type="file" name="image" accept="image/*" class="hidden" onchange="previewImage(this,'image')">
                        <div class="flex gap-2">
                            <button type="button" onclick="document.getElementById('file-image').click()" class="btn btn-primary btn-sm">
                                <?php echo e($previews['image'] ? 'Cambiar' : 'Subir imagen'); ?>

                            </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previews['image'] && $nosotros): ?>
                            <button type="button" onclick="deleteImage('image')" class="btn btn-danger btn-sm">Eliminar</button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <p class="upload-hint"><b>Tamaño:</b> 800×600 px &nbsp;·&nbsp; <b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Peso máx:</b> 3 MB</p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-4">
            <span class="sec-label">Características</span>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [1,2,3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="border border-slate-200 rounded-xl p-4 space-y-4 flex flex-col">
                    <div>
                        <label class="f-label" for="title_<?php echo e($n); ?>">Título</label>
                        <input type="text" id="title_<?php echo e($n); ?>" name="title_<?php echo e($n); ?>"
                               value="<?php echo e(old('title_'.$n, $nosotros->{'title_'.$n} ?? '')); ?>" class="f-input">
                    </div>
                    <div>
                        <label class="f-label" for="desc_<?php echo e($n); ?>">Descripción</label>
                        <textarea id="description_<?php echo e($n); ?>" name="description_<?php echo e($n); ?>" rows="3" class="f-textarea"><?php echo e(old('description_'.$n, $nosotros->{'description_'.$n} ?? '')); ?></textarea>
                    </div>

                    
                    <div class="mt-auto pt-2">
                        <span class="sec-label block mb-2">Icono / Imagen</span>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previews["image_$n"]): ?>
                            <img id="preview-image_<?php echo e($n); ?>" src="<?php echo e($previews["image_$n"]); ?>" alt="Icono característica <?php echo e($n); ?>"
                                 class="w-full h-20 object-contain rounded-lg border border-slate-200 mb-2 bg-white">
                        <?php else: ?>
                            <div id="placeholder-image_<?php echo e($n); ?>" class="h-20 border-2 border-dashed border-slate-200 rounded-lg flex items-center justify-center mb-2 bg-slate-50">
                                <svg class="w-7 h-7 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <img id="preview-image_<?php echo e($n); ?>" class="hidden w-full h-20 object-contain rounded-lg border border-slate-200 mb-2 bg-white" alt="Icono <?php echo e($n); ?>">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <input id="file-image_<?php echo e($n); ?>" type="file" name="image_<?php echo e($n); ?>" accept="image/*" class="hidden">
                        <div class="flex gap-2">
                            <button type="button" onclick="document.getElementById('file-image_<?php echo e($n); ?>').click()" class="btn btn-primary btn-xs">
                                <?php echo e($previews["image_$n"] ? 'Cambiar' : '+ Subir'); ?>

                            </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previews["image_$n"] && $nosotros): ?>
                            <button type="button" onclick="deleteImage('image_<?php echo e($n); ?>')" class="btn btn-danger btn-xs">Eliminar</button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <p class="upload-hint">
                            <b>Fondo transparente*</b><br>
                            <b>Formatos:</b> PNG, SVG, WebP &nbsp;·&nbsp; <b>Tamaño:</b> 300×300 px &nbsp;·&nbsp; <b>Máx:</b> 2 MB
                        </p>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="btn btn-primary px-8">Guardar Cambios</button>
        </div>
    </form>
</div>

<script>
function deleteImage(field) {
    if (!confirm('¿Eliminar esta imagen?')) return;
    fetch("<?php echo e(url('admin/nosotros/image')); ?>/" + field, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' }
    }).then(() => location.reload());
}

function previewImage(input, key) {
    const previewImg = document.getElementById('preview-' + key);
    const placeholder = document.getElementById('placeholder-' + key);
    const file = input.files[0];
    if (file) {
        previewImg.src = URL.createObjectURL(file);
        previewImg.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');
    }
}

document.addEventListener("DOMContentLoaded", () => {
    ['image_1','image_2','image_3'].forEach(key => {
        const input = document.getElementById('file-' + key);
        if (input) input.addEventListener('change', () => previewImage(input, key));
    });

    ['description','description_1','description_2','description_3'].forEach(id => {
        if (document.getElementById(id)) CKEDITOR.replace(id);
    });
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/nosotros/admin.blade.php ENDPATH**/ ?>