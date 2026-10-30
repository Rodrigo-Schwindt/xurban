<?php $__env->startSection('content'); ?>
<div class="space-y-6 animate-fadeIn">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div id="alert-success" class="hidden alert-success"></div>

    
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
        <span class="sec-label">Banner — Página Productos</span>

        <div id="banner-error" class="hidden alert-error"></div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->image_banner_productos): ?>
            <img id="banner-preview"
                 src="<?php echo e(Storage::url($contact->image_banner_productos)); ?>"
                 alt="Banner Productos"
                 class="w-full max-h-44 object-cover rounded-lg border border-slate-200">
        <?php else: ?>
            <div id="banner-placeholder"
                 class="upload-zone">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p>Sin imagen de banner</p>
            </div>
            <img id="banner-preview" class="hidden w-full max-h-44 object-cover rounded-lg border border-slate-200" alt="Banner Productos">
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex gap-2 flex-wrap items-center">
            <input id="file-image_banner" type="file" accept="image/*" class="hidden">
            <button type="button" onclick="document.getElementById('file-image_banner').click()" class="btn btn-primary btn-sm">
                <?php echo e($contact && $contact->image_banner_productos ? 'Cambiar Banner' : 'Subir Banner'); ?>

            </button>
            <button id="btn-save-banner" type="button" class="hidden btn btn-success btn-sm">Guardar</button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->image_banner_productos): ?>
            <button id="btn-remove-banner" type="button" class="btn btn-danger btn-sm">Eliminar</button>
            <?php else: ?>
            <button id="btn-remove-banner" type="button" class="hidden btn btn-danger btn-sm">Eliminar</button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <p class="upload-hint"><b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Tamaño ideal:</b> 1360×400 px &nbsp;·&nbsp; <b>Peso máx:</b> 3 MB</p>
    </div>

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-xl font-semibold text-slate-800">Productos <span class="text-slate-400 font-normal text-base">(<?php echo e($products->total()); ?>)</span></h2>
        <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Nuevo Producto
        </a>
    </div>

    
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <form method="GET" action="<?php echo e(route('products.index')); ?>">
            <div class="flex flex-wrap lg:flex-nowrap gap-3 items-end">
                <div class="flex-1 min-w-[220px]">
                    <label for="prod-search" class="f-label">Buscar</label>
                    <div class="relative">
                        <input id="prod-search" type="text" name="search" value="<?php echo e($search); ?>" placeholder="Buscar por código o título..."
                               class="f-input pl-9">
                        <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label for="prod-categoria" class="f-label">Categoría</label>
                    <?php echo $__env->make('partials.category-select', [
                        'categories' => $categoriaOptions,
                        'selected' => $categoriaId,
                        'name' => 'categoria_id',
                        'id' => 'prod-categoria',
                        'clearLabel' => 'Todas las categorías',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div class="min-w-[150px]">
                    <label for="prod-destacado" class="f-label">Destacado</label>
                    <select id="prod-destacado" name="destacado" class="f-select">
                        <option value="" <?php echo e($destacado === '' ? 'selected' : ''); ?>>Todos</option>
                        <option value="1" <?php echo e($destacado === '1' ? 'selected' : ''); ?>>Destacados</option>
                        <option value="0" <?php echo e($destacado === '0' ? 'selected' : ''); ?>>No destacados</option>
                    </select>
                </div>

                <div class="min-w-[150px]">
                    <label for="prod-visible" class="f-label">Visible</label>
                    <select id="prod-visible" name="visible" class="f-select">
                        <option value="" <?php echo e($visible === '' ? 'selected' : ''); ?>>Todos</option>
                        <option value="1" <?php echo e($visible === '1' ? 'selected' : ''); ?>>Visibles</option>
                        <option value="0" <?php echo e($visible === '0' ? 'selected' : ''); ?>>Ocultos</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-ghost btn-sm">Limpiar</a>
                </div>
            </div>
        </form>
    </div>

    
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-center w-16">Orden</th>
                    <th class="px-4 py-3 text-center w-16">Img</th>
                    <th class="px-4 py-3 text-left">Título</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Categoría</th>
                    <th class="px-4 py-3 text-center w-20 hidden lg:table-cell">Cotiz.</th>
                    <th class="px-4 py-3 text-center w-20 hidden sm:table-cell">Visible</th>
                    <th class="px-4 py-3 text-center w-20 hidden sm:table-cell">Dest.</th>
                    <th class="px-4 py-3 text-center w-32">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3 text-center font-mono text-slate-500"><?php echo e($product->orden ?? '—'); ?></td>
                    <td class="px-4 py-3 text-center">
                        <?php $cover = $product->images->firstWhere('is_cover', true) ?? $product->images->first() ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cover): ?>
                        <img src="<?php echo e(Storage::url($cover->image)); ?>" alt="<?php echo e($product->title); ?>" class="h-9 w-9 object-cover rounded-lg mx-auto border border-slate-200">
                        <?php else: ?>
                        <div class="h-9 w-9 rounded-lg mx-auto bg-slate-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800"><?php echo e($product->title); ?></td>
                    <td class="px-4 py-3 text-slate-500 hidden md:table-cell"><?php echo e($product->category?->fullPath() ?? '—'); ?></td>
                    <td class="px-4 py-3 text-center hidden lg:table-cell">
                        <span class="text-sm"><?php echo e($product->requiresQuote() ? 'Si' : '—'); ?></span>
                    </td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">
                        <span class="text-sm"><?php echo e($product->visible ? '✅' : '—'); ?></span>
                    </td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">
                        <span class="text-sm"><?php echo e($product->destacado ? '⭐' : '—'); ?></span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="<?php echo e(route('products.edit', $product->id)); ?>" class="tbl-edit" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <button onclick="deleteProduct(<?php echo e($product->id); ?>)" class="tbl-del cursor-pointer" title="Eliminar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr><td colspan="8" class="px-4 py-10 text-center text-slate-400 text-sm">No hay productos cargados.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div><?php echo e($products->withQueryString()->links()); ?></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const bannerInput   = document.getElementById('file-image_banner');
    const bannerPreview = document.getElementById('banner-preview');
    const bannerHolder  = document.getElementById('banner-placeholder');
    const btnSave       = document.getElementById('btn-save-banner');
    const btnRemove     = document.getElementById('btn-remove-banner');
    const bannerError   = document.getElementById('banner-error');

    if (bannerInput) {
        bannerInput.addEventListener('change', () => {
            bannerError.classList.add('hidden');
            const file = bannerInput.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                bannerPreview.src = e.target.result;
                bannerPreview.classList.remove('hidden');
                if (bannerHolder) bannerHolder.classList.add('hidden');
                btnSave.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    }

    if (btnSave) {
        btnSave.addEventListener('click', () => {
            const file = bannerInput.files[0];
            if (!file) return;
            const formData = new FormData();
            formData.append('image_banner_productos', file);
            fetch("<?php echo e(route('products.banner.save')); ?>", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: formData,
            })
            .then(r => r.json())
            .then(data => {
                if (data.error) {
                    bannerError.textContent = data.error;
                    bannerError.classList.remove('hidden');
                } else {
                    bannerPreview.src = data.url;
                    bannerPreview.classList.remove('hidden');
                    if (bannerHolder) bannerHolder.classList.add('hidden');
                    btnRemove.classList.remove('hidden');
                    btnSave.classList.add('hidden');
                    bannerInput.value = '';
                }
            });
        });
    }

    if (btnRemove) {
        btnRemove.addEventListener('click', () => {
            if (!confirm('¿Eliminar el banner?')) return;
            fetch("<?php echo e(route('products.banner.remove')); ?>", {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With': 'XMLHttpRequest' },
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    bannerPreview.src = '';
                    bannerPreview.classList.add('hidden');
                    if (bannerHolder) bannerHolder.classList.remove('hidden');
                    btnRemove.classList.add('hidden');
                }
            });
        });
    }
});

function deleteProduct(id) {
    if (!confirm('¿Eliminar este producto?')) return;
    fetch('/admin/products/' + id, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    }).then(r => r.json()).then(d => { if (d.success) window.location.reload(); });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/products/index.blade.php ENDPATH**/ ?>