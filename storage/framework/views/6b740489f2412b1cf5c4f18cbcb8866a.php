<?php $__env->startSection('content'); ?>
<div class="space-y-6 animate-fadeIn">

    <div id="alert-success" class="hidden alert-success"></div>

    
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
        <span class="sec-label">Banner — Página Novedades</span>
        <div id="banner-error" class="hidden alert-error"></div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banner && $banner->image_banner): ?>
            <img id="banner-preview" src="<?php echo e(Storage::url($banner->image_banner)); ?>" alt="Banner Novedades"
                 class="w-full max-h-44 object-cover rounded-lg border border-slate-200">
        <?php else: ?>
            <div id="banner-placeholder" class="upload-zone">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p>Sin imagen de banner</p>
            </div>
            <img id="banner-preview" class="hidden w-full max-h-44 object-cover rounded-lg border border-slate-200" alt="Banner Novedades">
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex gap-2 flex-wrap items-center">
            <input id="file-image_banner" type="file" accept="image/*" class="hidden">
            <button type="button" onclick="document.getElementById('file-image_banner').click()" class="btn btn-primary btn-sm">
                <?php echo e($banner && $banner->image_banner ? 'Cambiar Banner' : 'Subir Banner'); ?>

            </button>
            <button id="btn-save-banner" type="button" class="hidden btn btn-success btn-sm">Guardar</button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banner && $banner->image_banner): ?>
            <button id="btn-remove-banner" type="button" class="btn btn-danger btn-sm">Eliminar</button>
            <?php else: ?>
            <button id="btn-remove-banner" type="button" class="hidden btn btn-danger btn-sm">Eliminar</button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <p class="upload-hint"><b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Tamaño ideal:</b> 1360×400 px &nbsp;·&nbsp; <b>Peso máx:</b> 3 MB</p>
    </div>

    
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-xl font-semibold text-slate-800">Novedades <span class="text-slate-400 font-normal text-base" id="total-count">(<?php echo e($novedades->total()); ?>)</span></h2>
        <a href="<?php echo e(route('novedades.create')); ?>" class="btn btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Nueva Novedad
        </a>
    </div>

    
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-4">
        <div class="relative">
            <input type="text" id="search-input" value="<?php echo e($search); ?>" placeholder="Buscar por título…" class="f-input pl-9">
            <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <p class="text-xs text-slate-400 text-center" id="pagination-info">
        Página <?php echo e($novedades->currentPage()); ?> de <?php echo e($novedades->lastPage()); ?> · <?php echo e($novedades->firstItem()); ?>–<?php echo e($novedades->lastItem()); ?> de <?php echo e($novedades->total()); ?>

    </p>

    <div id="ajax-wrapper">
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm text-slate-700">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3 text-center w-20">Orden</th>
                        <th class="px-4 py-3 text-left">Título</th>
                        <th class="px-4 py-3 text-center w-20 hidden sm:table-cell">Imagen</th>
                        <th class="px-4 py-3 text-center w-24 hidden sm:table-cell">Dest.</th>
                        <th class="px-4 py-3 text-center w-28">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $novedades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="px-4 py-3 text-center font-mono text-slate-500 uppercase"><?php echo e($nov->orden); ?></td>
                        <td class="px-4 py-3 font-medium text-slate-800"><?php echo e($nov->title); ?></td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($nov->image): ?>
                                <img src="<?php echo e(Storage::url($nov->image)); ?>" alt="<?php echo e($nov->title); ?>" class="h-9 w-9 object-cover rounded-lg mx-auto border border-slate-200">
                            <?php else: ?>
                                <span class="text-slate-300">—</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-center hidden sm:table-cell">
                            <button data-id="<?php echo e($nov->id); ?>" class="btn-toggle-destacado text-lg hover:scale-110 transition cursor-pointer">
                                <?php echo e($nov->destacado ? '⭐' : '—'); ?>

                            </button>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-3">
                                <a href="<?php echo e(route('novedades.edit', $nov->id)); ?>" class="tbl-edit" title="Editar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <button data-id="<?php echo e($nov->id); ?>" class="btn-delete tbl-del cursor-pointer" title="Eliminar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($novedades->count() === 0): ?>
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400 text-sm italic">No hay novedades disponibles.</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pt-4 flex justify-center">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($novedades->lastPage() > 1): ?>
            <?php
                $cur = $novedades->currentPage();
                $last = $novedades->lastPage();
                $start = max(1, $cur - 2);
                $end = min($last, $cur + 2);
            ?>
            <div class="flex items-center gap-1.5">
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cur > 1): ?>
                <a href="#" data-page="<?php echo e($cur - 1); ?>" aria-label="Anterior"
                   class="ajax-page inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#222969] hover:text-[#222969] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <?php else: ?>
                <span class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($start > 1): ?>
                <a href="#" data-page="1" class="ajax-page inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors">1</a>
                <span class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">…</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = $start; $i <= $end; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($i == $cur): ?>
                    <span aria-current="page" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg bg-[#222969] text-white text-sm font-semibold select-none"><?php echo e($i); ?></span>
                    <?php else: ?>
                    <a href="#" data-page="<?php echo e($i); ?>" class="ajax-page inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors"><?php echo e($i); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($end < $last): ?>
                <span class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">…</span>
                <a href="#" data-page="<?php echo e($last); ?>" class="ajax-page inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors"><?php echo e($last); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cur < $last): ?>
                <a href="#" data-page="<?php echo e($cur + 1); ?>" aria-label="Siguiente"
                   class="ajax-page inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#222969] hover:text-[#222969] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <?php else: ?>
                <span class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const searchInput      = document.getElementById("search-input");
    const alertBox         = document.getElementById("alert-success");
    const bannerInput      = document.getElementById("file-image_banner");
    const bannerPreview    = document.getElementById("banner-preview");
    const bannerPlaceholder= document.getElementById("banner-placeholder");
    const btnSaveBanner    = document.getElementById("btn-save-banner");
    const btnRemoveBanner  = document.getElementById("btn-remove-banner");
    const bannerError      = document.getElementById("banner-error");
    let currentPage = <?php echo e($novedades->currentPage()); ?>;

    if (searchInput) searchInput.addEventListener("input", () => { currentPage = 1; loadTable(1); });

    document.addEventListener("click", (e) => {
        const pageLink = e.target.closest(".ajax-page");
        if (pageLink) { e.preventDefault(); currentPage = parseInt(pageLink.dataset.page); loadTable(currentPage); }

        const del = e.target.closest(".btn-delete");
        if (del && confirm("¿Eliminar novedad?")) deleteNovedad(del.dataset.id);

        const btn = e.target.closest(".btn-toggle-destacado");
        if (btn) toggleDestacado(btn.dataset.id);
    });

    if (bannerInput) {
        bannerInput.addEventListener("change", () => {
            bannerError.classList.add("hidden");
            const file = bannerInput.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = ev => {
                bannerPreview.src = ev.target.result;
                bannerPreview.classList.remove("hidden");
                if (bannerPlaceholder) bannerPlaceholder.classList.add("hidden");
                btnSaveBanner.classList.remove("hidden");
            };
            reader.readAsDataURL(file);
        });
    }

    if (btnSaveBanner) {
        btnSaveBanner.addEventListener("click", () => {
            const file = bannerInput.files[0];
            if (!file) return;
            const formData = new FormData();
            formData.append("image_banner", file);
            fetch("<?php echo e(route('novedades.banner.save')); ?>", { method: "POST", headers: { "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>" }, body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.errors || data.error) {
                    bannerError.textContent = data.errors?.image_banner?.[0] || data.error || "Error al guardar";
                    bannerError.classList.remove("hidden");
                } else {
                    showSuccess(data.success || "Banner actualizado");
                    if (data.url) { bannerPreview.src = data.url; bannerPreview.classList.remove("hidden"); if (bannerPlaceholder) bannerPlaceholder.classList.add("hidden"); if (btnRemoveBanner) btnRemoveBanner.classList.remove("hidden"); }
                    bannerInput.value = ""; btnSaveBanner.classList.add("hidden");
                }
            });
        });
    }

    if (btnRemoveBanner) {
        btnRemoveBanner.addEventListener("click", () => {
            if (!confirm("¿Eliminar el banner?")) return;
            fetch("<?php echo e(route('novedades.banner.remove')); ?>", { method: "DELETE", headers: { "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>", "X-Requested-With": "XMLHttpRequest" } })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showSuccess(data.success);
                    bannerPreview.src = ""; bannerPreview.classList.add("hidden");
                    if (bannerPlaceholder) bannerPlaceholder.classList.remove("hidden");
                    btnRemoveBanner.classList.add("hidden");
                }
            });
        });
    }

    function loadTable(page = 1) {
        const search = searchInput ? searchInput.value : "";
        fetch(`<?php echo e(route('novedades.index')); ?>?page=${page}&search=${encodeURIComponent(search)}`, { headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then(r => r.json())
        .then(data => {
            if (data.html) {
                document.getElementById("ajax-wrapper").innerHTML = data.html;
                const tc = document.getElementById("total-count"); if (tc) tc.innerText = `(${data.total || 0})`;
                const info = document.getElementById("pagination-info");
                if (info) info.innerText = data.total > 0 ? `Página ${page} de ${data.pages} · ${data.from || 0}–${data.to || 0} de ${data.total}` : "Sin resultados";
            }
        })
        .catch(console.error);
    }

    function deleteNovedad(id) {
        const row = document.querySelector(`.btn-delete[data-id="${id}"]`)?.closest('tr');
        if (row) row.style.opacity = '0.5';
        fetch(`<?php echo e(url('/admin/novedades')); ?>/${id}`, { method: "DELETE", headers: { "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>", "X-Requested-With": "XMLHttpRequest" } })
        .then(r => r.json())
        .then(data => {
            if (data.success) { showSuccess(data.success); if (row) row.remove(); loadTable(currentPage); }
            else { if (row) row.style.opacity = '1'; }
        })
        .catch(() => { if (row) row.style.opacity = '1'; });
    }

    function toggleDestacado(id) {
        fetch(`<?php echo e(url('/admin/novedades')); ?>/${id}/destacado`, { method: "POST", headers: { "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>", "X-Requested-With": "XMLHttpRequest" } })
        .then(r => r.json())
        .then(data => { if (data.success) { showSuccess(data.success); loadTable(currentPage); } })
        .catch(console.error);
    }

    function showSuccess(msg) {
        if (!alertBox) return;
        alertBox.innerText = msg; alertBox.classList.remove("hidden");
        setTimeout(() => alertBox.classList.add("hidden"), 2500);
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/novedades/index.blade.php ENDPATH**/ ?>