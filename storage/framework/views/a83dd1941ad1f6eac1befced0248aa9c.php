<div x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)"
     x-show="show" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">

    <style>
        @keyframes pp-panel-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pp-card-in {
            from { opacity: 0; transform: translateY(12px) scale(0.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes pp-loading-line {
            from { transform: translateX(-100%); }
            to { transform: translateX(100%); }
        }

        .pp-panel-in { animation: pp-panel-in 0.28s cubic-bezier(.25,.46,.45,.94) both; }
        .pp-product-card { animation: pp-card-in 0.36s cubic-bezier(.25,.46,.45,.94) both; }
        .pp-products-area { transition: opacity 0.22s ease, transform 0.22s ease, filter 0.22s ease; }
        .pp-products-area.is-loading { opacity: .48; transform: translateY(4px); filter: saturate(.85); pointer-events: none; }
        .pp-loading-line { animation: pp-loading-line 0.9s ease-in-out infinite; }

        @media (prefers-reduced-motion: reduce) {
            .pp-panel-in,
            .pp-product-card,
            .pp-loading-line {
                animation: none !important;
            }
            .pp-products-area {
                transition: none !important;
            }
        }

        .pp-filter-toggle {
            display: none;
            width: 100%;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            margin-bottom: 16px;
            border: 1px solid #DDDDE0;
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
            text-align: left;
        }
        .pp-filter-toggle svg { transition: transform 0.2s ease; flex-shrink: 0; }
        .pp-filter-toggle[aria-expanded="true"] svg { transform: rotate(180deg); }

        @media (max-width: 1199px) {
            .pp-wrap {
                padding-left: 24px !important;
                padding-right: 24px !important;
            }
            .pp-products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }

        @media (max-width: 1023px) {
            .pp-filter-toggle { display: flex; }
            .pp-filter-panel {
                overflow: hidden;
                max-height: 0;
                opacity: 0;
                transition: max-height 0.3s ease, opacity 0.25s ease;
            }
            .pp-filter-panel.is-open {
                max-height: 2000px;
                opacity: 1;
            }
        }

        @media (max-width: 639px) {
            .pp-banner { height: 220px !important; }
            .pp-banner h1 { font-size: 28px !important; padding-bottom: 32px !important; }
            .pp-banner nav { padding-top: 56px !important; }
            .pp-products-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    
    <div class="pp-banner relative w-full overflow-hidden" style="height:350px;">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact?->image_banner_productos): ?>
        <img src="<?php echo e(Storage::url($contact->image_banner_productos)); ?>" alt="Productos"
             class="absolute inset-0 w-full h-full object-cover object-center">
        <?php else: ?>
        <div class="absolute inset-0 bg-[#2a2a2a]"></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="absolute inset-0" style="background:linear-gradient(to bottom,rgba(0,0,0,0.55) 0%,rgba(0,0,0,0.45) 100%);"></div>
        <div class="pp-wrap relative h-full max-w-[1224px] mx-auto px-6 lg:px-0 flex flex-col justify-between">
            <nav class="flex items-center gap-1 text-[13px] text-white/70" style="padding-top:124px;">
                <a wire:navigate href="/" class="hover:text-white transition-colors">Inicio</a>
                <span class="mx-1">/</span>
                <span class="text-white/90">Productos</span>
            </nav>
            <h1 class="text-white text-[40px] font-bold leading-[120%] pb-[86px]">Productos</h1>
        </div>
    </div>

    
    <section class="pp-wrap py-[64px] max-w-[1224px] mx-auto px-6 lg:px-0">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-[48px]">

            
            <aside class="lg:col-span-3" x-data="{ filtersOpen: false }">
                <button type="button"
                        class="pp-filter-toggle"
                        x-on:click="filtersOpen = !filtersOpen"
                        :aria-expanded="filtersOpen.toString()">
                    <span class="flex flex-col">
                        <span class="text-[11px] uppercase tracking-wide text-[#999]">Filtrar por categoría</span>
                        <span class="text-[15px] font-semibold text-[#202020] truncate">
                            <?php echo e($selectedCategory ? $selectedCategory->fullPath() : 'Todos los productos'); ?>

                        </span>
                    </span>
                    <svg class="w-4 h-4 text-[#555]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div class="pp-filter-panel" :class="filtersOpen ? 'is-open' : ''">
                    <h2 class="text-[#202020] text-[22px] font-semibold mb-4 pb-[15px] border-b border-[#DDDDE0]">Productos</h2>
                    <ul class="space-y-1">
                        <li>
                            <button wire:click="setCategory"
                                    x-on:click="filtersOpen = false"
                                    class="w-full text-left uppercase py-1.5 text-[16px] transition-colors cursor-pointer <?php echo e(is_null($category) ? 'text-[#F00] font-semibold' : 'text-[#555] hover:text-[#F00]'); ?>">
                                Todos los productos
                            </button>
                        </li>
                        <?php echo $__env->make('livewire.vistas.productos.partials.category-tree', ['items' => $categoryTree, 'level' => 0, 'openCategoryIds' => $openCategoryIds], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </ul>
                </div>
            </aside>

            <div class="lg:col-span-9 relative pp-products-area"
                 wire:loading.class="is-loading"
                 wire:target="setCategory,gotoPage,nextPage,previousPage">
                <div wire:loading
                     wire:target="setCategory,gotoPage,nextPage,previousPage"
                     class="absolute left-0 right-0 top-0 h-[2px] overflow-hidden bg-[#F00]/10 rounded-full">
                    <div class="pp-loading-line h-full w-1/2 bg-[#F00]"></div>
                </div>

                <?php
                    $visibleQuoteCards = $products->currentPage() === 1 ? $quoteCards : collect();
                    $showCategoryHeading = $selectedCategory && ! $visibleQuoteCards->contains('id', $selectedCategory->id);
                ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showCategoryHeading): ?>
                <div class="mb-6 pp-panel-in" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'category-heading-'.e($selectedCategory->id).''; ?>wire:key="category-heading-<?php echo e($selectedCategory->id); ?>">
                    <p class="text-[#F00] text-[14px] font-semibold uppercase mb-2"><?php echo e($selectedCategory->fullPath()); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedCategory->descripcion): ?>
                    <div class="text-[#555] text-[16px] leading-[1.6] whitespace-pre-line"><?php echo e($selectedCategory->descripcion); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->count() > 0 || $visibleQuoteCards->isNotEmpty()): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($visibleQuoteCards->isNotEmpty()): ?>
                <div class="space-y-[34px] pp-panel-in mb-[34px]"
                     <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'quote-cards-'.e($category ?? 'all').'-'.e($products->currentPage()).''; ?>wire:key="quote-cards-<?php echo e($category ?? 'all'); ?>-<?php echo e($products->currentPage()); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $visibleQuoteCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quoteCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <article class="pp-product-card grid grid-cols-1 md:grid-cols-[minmax(260px,1.1fr)_minmax(280px,0.9fr)] gap-[24px] items-center"
                             style="animation-delay: <?php echo e(min($loop->index, 12) * 35); ?>ms">
                        <div class="w-full relative flex items-center justify-center bg-white border border-[#DDDDE0] rounded-[6px] overflow-hidden px-6 py-5 min-h-[210px]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quoteCategory->image): ?>
                            <img src="<?php echo e(Storage::url($quoteCategory->image)); ?>" alt="<?php echo e($quoteCategory->title); ?>" loading="lazy" class="max-h-full max-w-full object-contain">
                            <?php else: ?>
                            <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="flex flex-col items-start">
                            <p class="text-[#F00] text-[13px] font-bold uppercase tracking-wide mb-2">
                                <?php echo e($quoteCategory->title); ?>

                            </p>
                            <h3 class="text-[#202020] text-[30px] font-semibold leading-[120%] mb-7">
                                <?php echo e($quoteCategory->title); ?>

                            </h3>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quoteCategory->descripcion): ?>
                            <p class="text-[#202020] text-[16px] leading-[145%] mb-9 whitespace-pre-line">
                                <?php echo e($quoteCategory->descripcion); ?>

                            </p>
                            <?php else: ?>
                            <p class="text-[#202020] text-[16px] leading-[145%] mb-9">
                                Solicita una cotizacion para este trabajo.
                            </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <a wire:navigate href="<?php echo e(route('cotizaciones.create', ['category' => $quoteCategory->id])); ?>"
                               class="inline-flex h-[39px] w-full max-w-[270px] rounded-[6px] px-4 items-center justify-center bg-[#F00] text-white text-[15px] font-normal transition-colors duration-200 hover:bg-[#cc0000]"
                               style="border-radius:6px;">
                                Solicitar cotizacion
                            </a>
                        </div>
                    </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->count() > 0): ?>
                <div class="pp-products-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[24px] pp-panel-in"
                     <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'products-grid-'.e($category ?? 'all').'-'.e($products->currentPage()).''; ?>wire:key="products-grid-<?php echo e($category ?? 'all'); ?>-<?php echo e($products->currentPage()); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php $cover = $product->images->firstWhere('is_cover', true) ?? $product->images->first() ?>
                    <a href="<?php echo e($product->requiresQuote() ? route('cotizaciones.create', ['product' => $product->id]) : route('producto.detalle', $product->id)); ?>"
                       class="pp-product-card flex flex-col h-full bg-white border border-[#DDDDE0] overflow-hidden cursor-pointer group no-underline rounded-[8px] transition-[border-color,box-shadow,transform] duration-300 ease-out hover:border-[#F00] hover:shadow-[0_14px_34px_rgba(0,0,0,0.08)] hover:-translate-y-0.5"
                       style="animation-delay: <?php echo e(min($loop->index, 12) * 35); ?>ms"
                       wire:navigate>

                        
                        <div class="w-full relative flex items-center justify-center" style="height:260px;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cover): ?>
                            <img src="<?php echo e(Storage::url($cover->image)); ?>" alt="<?php echo e($product->title); ?>"
                                 loading="lazy" class="max-h-full max-w-full object-cover transition duration-300 group-hover:scale-105">
                            <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(0deg, rgba(0,0,0,0.02) 0%, rgba(0,0,0,0.02) 100%);"></div>
                            <?php else: ?>
                            <svg class="w-16 h-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        
                        <div class="p-4 flex flex-col flex-1">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->category): ?>
                            <p class="text-[#F00] text-[12px] font-semibold uppercase tracking-wide mb-2">
                                <?php echo e($product->category->fullPath()); ?>

                            </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <h3 class="text-[#202020] text-[16px] font-medium leading-[130%] mb-4 line-clamp-2 group-hover:text-[#F00] transition-colors duration-200">
                                <?php echo e($product->title); ?>

                            </h3>
                            <div class="mt-auto inline-flex h-[46px] w-full rounded-[6px] px-4 items-center justify-center text-[#F00] text-[16px] font-normal transition-colors duration-200 group-hover:bg-[#F00] group-hover:text-white"
                                 style="border:1px solid #F00; border-radius:6px;">
                                <?php echo e($product->requiresQuote() ? 'Solicitar cotizacion' : 'Mas informacion'); ?>

                            </div>
                        </div>
                    </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($products->hasPages()): ?>
                <div class="mt-[48px] flex justify-center">
                    <?php echo e($products->onEachSide(1)->links('pagination::fatan')); ?>

                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php else: ?>
                <div class="pp-panel-in flex items-center justify-center py-24 text-slate-400 text-[15px]">
                    No hay productos disponibles.
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

        </div>
    </section>

</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/vistas/productos/productos-public.blade.php ENDPATH**/ ?>