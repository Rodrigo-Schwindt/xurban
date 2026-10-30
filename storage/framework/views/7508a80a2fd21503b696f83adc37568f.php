<?php $__env->startSection('content'); ?>

<?php
use Illuminate\Support\Str;

$metadataName = function ($section, $products, $novedades) {
    if (str_starts_with($section,'producto-')) {
        $id = (int) str_replace('producto-','',$section);
        $p = $products->firstWhere('id',$id);
        return $p ? 'Producto: ' . trim(($p->codigo ? $p->codigo . ' - ' : '') . $p->title) : "Producto #$id";
    }
    if (str_starts_with($section,'novedad-')) {
        $id = (int) str_replace('novedad-','',$section);
        $n = $novedades->firstWhere('id',$id);
        return $n ? "Novedad: {$n->title}" : "Novedad #$id";
    }

    $map = [
        'home'      => 'Inicio',
        'nosotros'  => 'Nosotros',
        'productos' => 'Productos',
        'novedades' => 'Novedades',
        'contacto'  => 'Contacto',
    ];

    return $map[$section] ?? $section;
};

$currentFormMode = old('formMode','create');
$metadataId = old('metadataId');
$initialType = old('metadataType','section');
$descVal = old('description','');
?>

<script>
const PRODUCTS_DATA = <?php echo json_encode($products->map(fn($p) => ['id' => $p->id, 'label' => trim(($p->codigo ? $p->codigo . ' - ' : '') . $p->title)]), 512) ?>;
const NOVEDADES_DATA = <?php echo json_encode($novedades->map(fn($n) => ['id' => $n->id, 'label' => $n->title]), 512) ?>;
</script>

<div class="animate-fadeIn space-y-6">

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
    <div class="alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
    <div class="alert-error">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?><div><?php echo e($e); ?></div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div id="list" class="bg-white border border-slate-100 rounded-xl shadow-sm">

        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-slate-800">Metadatos SEO</h2>
                <p class="text-xs text-slate-400 mt-0.5">Gestioná las etiquetas meta de cada página.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="<?php echo e(route('admin.metadata.generate-products')); ?>"
                      onsubmit="return confirm('Se van a crear las metadata faltantes de todos los productos. Las existentes no se modifican. ¿Continuar?')">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-ghost btn-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6M5 19A9 9 0 0119 5m0 0h-5m5 0v5"/>
                        </svg>
                        Generar productos
                    </button>
                </form>
                <form method="GET" action="<?php echo e(route('admin.metadata')); ?>" class="relative">
                    <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Buscar..." class="f-input pl-9 w-48 py-2 text-sm">
                    <svg class="absolute top-1/2 -translate-y-1/2 left-3 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </form>
                <button onclick="openCreate()" class="btn btn-primary btn-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Nuevo
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-slate-700">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3 text-left">Sección / Elemento</th>
                        <th class="px-5 py-3 text-left hidden md:table-cell">Keywords</th>
                        <th class="px-5 py-3 text-left hidden lg:table-cell">Descripción</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody id="metadataTableBody" class="divide-y divide-slate-50">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr id="metadata-row-<?php echo e($item->id); ?>" class="hover:bg-slate-50/60 transition">
                        <td class="px-5 py-3 font-medium text-slate-800">
                            <?php echo e($metadataName($item->section, $products, $novedades)); ?>

                        </td>
                        <td class="px-5 py-3 text-slate-500 max-w-[200px] truncate hidden md:table-cell">
                            <?php echo e(Str::limit($item->keywords, 55)); ?>

                        </td>
                        <td class="px-5 py-3 text-slate-500 max-w-[260px] truncate hidden lg:table-cell">
                            <?php echo e(Str::limit($item->description, 65)); ?>

                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-3">
                                <button onclick="editMeta(this)"
                                        data-id="<?php echo e($item->id); ?>"
                                        data-section="<?php echo e($item->section); ?>"
                                        data-keywords="<?php echo e($item->keywords); ?>"
                                        data-description="<?php echo e($item->description); ?>"
                                        class="tbl-edit cursor-pointer" title="Editar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </button>
                                <button onclick="deleteMeta(<?php echo e($item->id); ?>)" class="tbl-del cursor-pointer" title="Eliminar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-slate-400 text-sm">No hay metadatos registrados.</td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-slate-100 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <p class="text-xs text-slate-400">
                Mostrando
                <span id="metadataFirstItem"><?php echo e($items->firstItem() ?? 0); ?></span>–<span id="metadataLastItem"><?php echo e($items->lastItem() ?? 0); ?></span>
                de <span id="metadataTotal"><?php echo e($items->total()); ?></span>
            </p>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->hasPages()): ?>
            <nav class="flex items-center gap-1.5" aria-label="Paginación de metadatos">
                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->onFirstPage()): ?>
                <span class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </span>
                <?php else: ?>
                <a href="<?php echo e($items->previousPageUrl()); ?>" rel="prev" aria-label="Anterior"
                   class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#222969] hover:text-[#222969] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->currentPage() > 3): ?>
                <a href="<?php echo e($items->url(1)); ?>" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors">1</a>
                <span class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">…</span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items->getUrlRange(max(1, $items->currentPage() - 2), min($items->lastPage(), $items->currentPage() + 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page === $items->currentPage()): ?>
                    <span aria-current="page" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg bg-[#222969] text-white text-sm font-semibold select-none"><?php echo e($page); ?></span>
                    <?php else: ?>
                    <a href="<?php echo e($url); ?>" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors"><?php echo e($page); ?></a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->currentPage() < $items->lastPage() - 2): ?>
                <span class="inline-flex items-center justify-center h-9 min-w-9 px-1 text-slate-400 select-none">…</span>
                <a href="<?php echo e($items->url($items->lastPage())); ?>" class="inline-flex items-center justify-center h-9 min-w-9 px-2.5 rounded-lg border border-slate-200 text-slate-600 text-sm hover:border-[#222969] hover:text-[#222969] transition-colors"><?php echo e($items->lastPage()); ?></a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->hasMorePages()): ?>
                <a href="<?php echo e($items->nextPageUrl()); ?>" rel="next" aria-label="Siguiente"
                   class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 text-slate-600 hover:border-[#222969] hover:text-[#222969] transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <?php else: ?>
                <span class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-100 text-slate-300 cursor-default select-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </nav>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div id="form" class="hidden bg-white border border-slate-100 rounded-xl shadow-sm">

        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-800" id="formTitle">Crear metadato</h2>
            <button type="button" onclick="closeForm()" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="<?php echo e(route('admin.metadata.save')); ?>" class="p-6 space-y-5">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="metadataId" id="metadataId" value="<?php echo e(old('metadataId')); ?>">
            <input type="hidden" name="formMode" id="formMode" value="<?php echo e($currentFormMode); ?>">
            <input type="hidden" name="itemId" id="itemId" value="<?php echo e(old('itemId')); ?>">

            <div>
                <label for="metadataType" class="f-label">Tipo <span class="text-red-400">*</span></label>
                <select name="metadataType" id="metadataType" class="f-select">
                    <option value="section" <?php echo e($initialType==='section'?'selected':''); ?>>Sección de página</option>
                    <option value="producto" <?php echo e($initialType==='producto'?'selected':''); ?>>Producto específico</option>
                    <option value="novedad" <?php echo e($initialType==='novedad'?'selected':''); ?>>Novedad específica</option>
                </select>
            </div>

            <div id="sectionGroup">
                <label for="section" class="f-label">Sección <span class="text-red-400">*</span></label>
                <select name="section" id="section" class="f-select">
                    <option value="">Seleccionar sección...</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($sec); ?>" <?php echo e(old('section') === $sec ? 'selected' : ''); ?>>
                        <?php echo e(ucfirst(str_replace('-', ' ', $sec))); ?>

                    </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <div id="itemGroup" class="hidden">
                <label for="comboProductoInput" class="f-label" id="itemLabel">Elemento <span class="text-red-400">*</span></label>

                <div id="wrapProducto" class="hidden">
                    <div class="relative" id="comboProductoWrap">
                        <input type="text" id="comboProductoInput" placeholder="Buscar por codigo o producto..." autocomplete="off" class="f-input pr-8">
                        <button type="button" id="comboProductoClear" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 hidden">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                        <div id="comboProductoDropdown" class="hidden absolute z-20 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg overflow-y-auto" style="max-height:220px"></div>
                    </div>
                    <p id="comboProductoEmpty" class="hidden f-hint mt-1">Sin resultados.</p>
                </div>

                <div id="wrapNovedad" class="hidden">
                    <div class="relative" id="comboNovedadWrap">
                        <input type="text" id="comboNovedadInput" placeholder="Buscar novedad..." autocomplete="off" class="f-input pr-8">
                        <button type="button" id="comboNovedadClear" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 hidden">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                        <div id="comboNovedadDropdown" class="hidden absolute z-20 left-0 right-0 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg overflow-y-auto" style="max-height:220px"></div>
                    </div>
                    <p id="comboNovedadEmpty" class="hidden f-hint mt-1">Sin resultados.</p>
                </div>
            </div>

            <div>
                <label for="keywords" class="f-label">Keywords <span class="text-red-400">*</span></label>
                <textarea name="keywords" id="keywords" rows="3" placeholder="palabra1, palabra2, palabra3..." class="f-textarea"><?php echo e(old('keywords')); ?></textarea>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="description" class="f-label">Descripción <span class="text-red-400">*</span></label>
                    <span class="f-hint"><span id="dCount"><?php echo e(Str::length($descVal)); ?></span>/160</span>
                </div>
                <textarea name="description" id="description" rows="4" maxlength="160" placeholder="Descripción breve para motores de búsqueda..." class="f-textarea"><?php echo e($descVal); ?></textarea>
            </div>

            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="btn btn-primary">Guardar metadato</button>
                <button type="button" onclick="closeForm()" class="btn btn-ghost">Cancelar</button>
            </div>
        </form>
    </div>

</div>

<script>
const list       = document.getElementById('list');
const form       = document.getElementById('form');
const tSel       = document.getElementById('metadataType');
const sectionGroup = document.getElementById('sectionGroup');
const itemGroup  = document.getElementById('itemGroup');
const itemId     = document.getElementById('itemId');
const section    = document.getElementById('section');
const keywords   = document.getElementById('keywords');
const description = document.getElementById('description');
const dCount     = document.getElementById('dCount');
const formTitle  = document.getElementById('formTitle');
const metadataId = document.getElementById('metadataId');
const formMode   = document.getElementById('formMode');
const itemLabel  = document.getElementById('itemLabel');

function makeCombo(data, inputId, dropdownId, clearBtnId, emptyId) {
    const input    = document.getElementById(inputId);
    const dropdown = document.getElementById(dropdownId);
    const clearBtn = document.getElementById(clearBtnId);
    const empty    = document.getElementById(emptyId);
    let selectedId = null;

    function render(q) {
        const filtered = q
            ? data.filter(d => d.label.toLowerCase().includes(q.toLowerCase()))
            : data;

        dropdown.innerHTML = '';

        if (!filtered.length) {
            dropdown.classList.add('hidden');
            empty.classList.remove('hidden');
            return;
        }

        empty.classList.add('hidden');

        filtered.forEach(d => {
            const el = document.createElement('button');
            el.type = 'button';
            el.textContent = d.label;
            el.dataset.id = d.id;
            el.className = [
                'w-full text-left px-3 py-2 text-sm text-slate-700',
                'hover:bg-slate-50 transition',
                d.id == selectedId ? 'bg-red-50 font-medium text-[#222969]' : ''
            ].join(' ');
            el.addEventListener('mousedown', e => {
                e.preventDefault();
                select(d);
            });
            dropdown.appendChild(el);
        });

        dropdown.classList.remove('hidden');
    }

    function select(d) {
        selectedId = d.id;
        input.value = d.label;
        itemId.value = d.id;
        clearBtn.classList.remove('hidden');
        dropdown.classList.add('hidden');
        empty.classList.add('hidden');
    }

    function clear() {
        selectedId = null;
        input.value = '';
        itemId.value = '';
        clearBtn.classList.add('hidden');
        dropdown.classList.add('hidden');
        empty.classList.add('hidden');
    }

    function setById(id) {
        const d = data.find(x => x.id == id);
        if (d) select(d);
    }

    input.addEventListener('focus', () => render(input.value));
    input.addEventListener('input', () => {
        selectedId = null;
        itemId.value = '';
        clearBtn.classList.toggle('hidden', !input.value);
        render(input.value);
    });
    input.addEventListener('blur', () => {
        setTimeout(() => dropdown.classList.add('hidden'), 150);
    });
    clearBtn.addEventListener('click', clear);

    return { clear, setById };
}

const comboProducto = makeCombo(
    PRODUCTS_DATA,
    'comboProductoInput', 'comboProductoDropdown', 'comboProductoClear', 'comboProductoEmpty'
);
const comboNovedad = makeCombo(
    NOVEDADES_DATA,
    'comboNovedadInput', 'comboNovedadDropdown', 'comboNovedadClear', 'comboNovedadEmpty'
);

function updateUI() {
    const type = tSel.value;
    if (type === 'section') {
        sectionGroup.classList.remove('hidden');
        itemGroup.classList.add('hidden');
        itemId.value = '';
    } else {
        sectionGroup.classList.add('hidden');
        itemGroup.classList.remove('hidden');
        document.getElementById('wrapProducto').classList.toggle('hidden', type !== 'producto');
        document.getElementById('wrapNovedad').classList.toggle('hidden', type !== 'novedad');
        itemLabel.textContent = type === 'producto' ? 'Producto * (codigo o nombre)' : 'Novedad *';
    }
}

tSel.addEventListener('change', updateUI);

function openCreate() {
    resetForm();
    formTitle.innerText = 'Crear metadato';
    list.classList.add('hidden');
    form.classList.remove('hidden');
}

function closeForm() {
    form.classList.add('hidden');
    list.classList.remove('hidden');
}

function resetForm() {
    metadataId.value = '';
    formMode.value = 'create';
    section.value = '';
    itemId.value = '';
    keywords.value = '';
    description.value = '';
    dCount.textContent = '0';
    tSel.value = 'section';
    comboProducto.clear();
    comboNovedad.clear();
    updateUI();
}

function editMeta(btn) {
    resetForm();
    formMode.value = 'edit';
    formTitle.innerText = 'Editar metadato';
    metadataId.value = btn.dataset.id;

    const sec = btn.dataset.section;
    keywords.value = btn.dataset.keywords;
    description.value = btn.dataset.description;
    dCount.innerText = btn.dataset.description.length;

    if (sec.startsWith('producto-')) {
        tSel.value = 'producto';
        updateUI();
        comboProducto.setById(sec.replace('producto-', ''));
    } else if (sec.startsWith('novedad-')) {
        tSel.value = 'novedad';
        updateUI();
        comboNovedad.setById(sec.replace('novedad-', ''));
    } else {
        tSel.value = 'section';
        section.value = sec;
        updateUI();
    }

    list.classList.add('hidden');
    form.classList.remove('hidden');
}

description.addEventListener('input', () => dCount.innerText = description.value.length);

function deleteMeta(id) {
    if (!confirm('¿Eliminar este metadato?')) return;
    const deleteUrl = <?php echo json_encode(route('admin.metadata.delete', ['id' => '__ID__'], false)) ?>.replace('__ID__', id);
    const row = document.getElementById(`metadata-row-${id}`);

    if (row) row.classList.add('opacity-50', 'pointer-events-none');

    fetch(deleteUrl, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('No se pudo eliminar el metadato');
        removeDeletedRow(id);
    })
    .catch(() => {
        if (row) row.classList.remove('opacity-50', 'pointer-events-none');
        alert('No se pudo eliminar el metadato. Intenta nuevamente.');
    });
}

function removeDeletedRow(id) {
    const row = document.getElementById(`metadata-row-${id}`);
    const tbody = document.getElementById('metadataTableBody');

    if (row) row.remove();

    const total = document.getElementById('metadataTotal');
    const last = document.getElementById('metadataLastItem');
    const first = document.getElementById('metadataFirstItem');

    const newTotal = total ? Math.max(parseInt(total.textContent || '0', 10) - 1, 0) : 0;

    if (total) total.textContent = newTotal;
    if (last) last.textContent = Math.max(parseInt(last.textContent || '0', 10) - 1, 0);
    if (first && total && parseInt(total.textContent || '0', 10) === 0) first.textContent = '0';

    const remainingRows = tbody ? tbody.querySelectorAll('tr[id^="metadata-row-"]').length : 0;

    if (remainingRows === 0 && newTotal > 0) {
        const url = new URL(window.location.href);
        const page = parseInt(url.searchParams.get('page') || '1', 10);
        if (page > 1) { url.searchParams.set('page', page - 1); window.location.href = url.toString(); return; }
        window.location.reload();
        return;
    }

    if (tbody && remainingRows === 0) {
        tbody.innerHTML = `<tr><td colspan="4" class="px-5 py-10 text-center text-slate-400 text-sm">No hay metadatos registrados.</td></tr>`;
    }
}

updateUI();

<?php if($errors->any()): ?>
formTitle.innerText = formMode.value === 'edit' ? 'Editar metadato' : 'Crear metadato';
updateUI();
dCount.innerText = description.value.length;
<?php if(in_array($initialType, ['producto', 'novedad']) && old('itemId')): ?>
    <?php if($initialType === 'producto'): ?>
comboProducto.setById(<?php echo e((int) old('itemId')); ?>);
    <?php else: ?>
comboNovedad.setById(<?php echo e((int) old('itemId')); ?>);
    <?php endif; ?>
<?php endif; ?>
list.classList.add('hidden');
form.classList.remove('hidden');
<?php endif; ?>
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/metadata/crud.blade.php ENDPATH**/ ?>