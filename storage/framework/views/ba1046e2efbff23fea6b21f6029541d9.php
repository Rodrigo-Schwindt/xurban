<div x-data="{ show: false }"
    x-init="setTimeout(() => show = true, 50)"
    x-show="show"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 transform -translate-y-4"
    x-transition:enter-end="opacity-100 transform translate-y-0">

<style>
@media (max-width: 1239px) {
    .zp-filterbar { height: auto !important; padding-top: 22px !important; padding-bottom: 22px !important; }
}
@media (max-width: 767px) {
    .zp-filterbar { padding-top: 16px !important; padding-bottom: 16px !important; }
}
@keyframes zp-row-in {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0);   }
}
.zp-row { animation: zp-row-in 0.32s cubic-bezier(.25,.46,.45,.94) both; }
.zp-row > td { transition: background-color 0.2s ease; }

.zp-row-divider > td { padding-top: 8px; padding-bottom: 8px; }
.zp-qty-control, .zp-qty-control input, .zp-qty-control button, .zp-qty-control div { background-color: #fff; }
</style>

    
    <div class=" py-[24px]">
        <div class="max-w-[1224px] mx-auto px-4 lg:px-0">
            <nav class="flex items-center gap-2 text-[13px]">
                <a wire:navigate href="/" class="text-[#222] hover:text-[#222] font-bold">Inicio</a>
                <span class="text-[#222]">/</span>
                <span class="text-[#222]">Productos</span>
            </nav>
        </div>
    </div>

    
    <div class="zp-filterbar bg-[#222] py-6 flex items-center">
        <div class="max-w-[1224px] mx-auto w-full px-4 lg:px-0">
            <div class="flex flex-wrap lg:flex-nowrap gap-4 items-end">

                <div class="zp-combo flex-1 flex flex-col gap-1 min-w-[180px] relative"
                     x-data="{
                        open: false,
                        query: '',
                        get selectedId() { return parseInt(this.$wire.categoria_id) || 0; },
                        options: <?php echo e(Illuminate\Support\Js::from($categoriaOptions->map(fn ($c) => [
                            'id' => $c->id,
                            'title' => $c->title,
                            'depth' => $c->depth,
                            'path' => $c->fullPath(),
                            'parentPath' => $c->depth > 0 ? optional($c->parent)->fullPath() : null,
                        ])->values())); ?>,
                        get filtered() {
                            if (!this.query.trim()) return this.options;
                            const q = this.query.toLowerCase();
                            return this.options.filter(o => o.title.toLowerCase().includes(q) || o.path.toLowerCase().includes(q));
                        }
                     }"
                     x-on:click.outside="open = false"
                     x-on:keydown.escape="open = false">

                    <label for="zp-categoria" class="text-white text-[14px] font-normal">Categoría</label>

                    <button type="button" id="zp-categoria"
                            x-on:click="open = !open; if (open) $nextTick(() => $refs.zpCategoriaSearch.focus())"
                            :aria-expanded="open.toString()"
                            class="w-full h-[45px] flex items-center justify-between gap-2 rounded-[20px] border border-[#B2B2B2] bg-transparent text-[14px] px-4 text-white text-left cursor-pointer hover:border-white/70 transition-colors">
                        <span class="truncate"><?php echo e($categoriaSeleccionada->title ?? 'Todas las categorías'); ?></span>
                        <svg class="w-4 h-4 flex-shrink-0 text-white/70 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute z-30 top-full left-0 mt-2 w-full min-w-[260px] bg-white rounded-[12px] shadow-xl border border-black/5 overflow-hidden">

                        <div class="p-2 border-b border-gray-100">
                            <div class="relative">
                                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                                </svg>
                                <input type="text" id="zp-categoria-search" x-ref="zpCategoriaSearch" x-model="query"
                                       aria-label="Buscar categoría"
                                       placeholder="Buscar categoría..."
                                       class="w-full h-[38px] pl-9 pr-3 rounded-[8px] border border-gray-200 text-[13px] text-[#222] focus:outline-none focus:border-[#F00]">
                            </div>
                        </div>

                        <ul class="max-h-[280px] overflow-y-auto py-1">
                            <li>
                                <button type="button"
                                        wire:click="setCategoria"
                                        x-on:click="open = false; query = ''"
                                        class="w-full text-left px-4 py-2 text-[14px] transition-colors cursor-pointer"
                                        :class="selectedId === 0 ? 'text-[#F00] font-semibold bg-red-50' : 'text-[#333] hover:bg-gray-50'">
                                    Todas las categorías
                                </button>
                            </li>
                            <template x-for="option in filtered" :key="option.id">
                                <li>
                                    <button type="button"
                                            x-on:click="$wire.setCategoria(option.id); open = false; query = ''"
                                            class="w-full text-left px-4 py-2 transition-colors cursor-pointer"
                                            :class="[
                                                option.id === selectedId ? 'bg-red-50' : 'hover:bg-gray-50',
                                                option.depth === 0 ? 'border-t border-gray-100' : ''
                                            ]"
                                            :style="'padding-left:' + (16 + option.depth * 16) + 'px'">
                                        <span class="block text-[14px] leading-tight"
                                              :class="option.id === selectedId ? 'text-[#F00] font-semibold' : (option.depth === 0 ? 'text-[#222] font-semibold' : 'text-[#444]')"
                                              x-text="option.title"></span>
                                        <template x-if="option.parentPath">
                                            <span class="block text-[11px] text-gray-400 leading-tight mt-0.5" x-text="option.parentPath"></span>
                                        </template>
                                    </button>
                                </li>
                            </template>
                            <li x-show="filtered.length === 0" class="px-4 py-3 text-[13px] text-gray-400">No se encontraron categorías</li>
                        </ul>
                    </div>
                </div>

                <div class="flex-1 flex flex-col gap-1 min-w-[200px]">
                    <label for="zp-busqueda" class="text-white text-[14px] font-normal">Buscar</label>
                    <input id="zp-busqueda" type="text"
                           wire:model="busqueda"
                           wire:keydown.enter="buscar"
                           placeholder="Buscar por nombre..."
                           class="w-full h-[45px] bg-transparent rounded-[20px] border border-[#B2B2B2] text-white placeholder-[#B2B2B2]/60 text-[14px] px-4 focus:outline-none focus:border-white/50">
                </div>

                <div class="flex flex-col gap-1">
                    <button wire:click="limpiarFiltros" type="button"
                        class="text-white/60 underline text-[13px] text-center cursor-pointer hover:text-white/90 bg-transparent border-0">
                        Limpiar
                    </button>
                    <button wire:click="buscar"
                        class="h-[44px] px-8 flex justify-center items-center rounded-[22px] bg-[#F00] text-white text-[16px] font-normal transition-all hover:bg-[#cc0000] cursor-pointer">
                        BUSCAR
                    </button>
                </div>
            </div>
        </div>
    </div>

    
    <div class="max-w-[1224px] mx-auto px-4 sm:px-6 lg:px-0 pt-[43px] pb-[88px]"
         x-data="{ animate: false }"
         x-init="setTimeout(() => animate = true, 200)"
         x-show="animate"
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 transform translate-y-8"
         x-transition:enter-end="opacity-100 transform translate-y-0">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($productos && $productos->count()) || $visibleQuoteCards->isNotEmpty()): ?>
        <div class="overflow-x-auto rounded-t-[8px] -mx-4 sm:mx-0 px-4 sm:px-0">
            <table class="w-full border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-[#202020] h-[52px] text-[13px] sm:text-[14px] lg:text-[16px] text-[#FFFFFF] ">
                        <th class="text-left w-[72px] sm:w-[88px]"></th>
                        <th class="text-left pl-4 min-w-[280px]">Nombre</th>
                        <th class="text-center px-4 whitespace-nowrap">Unidades<br class="hidden sm:block"> x bolsa/caja/atado</th>
                        <th class="text-right px-4 whitespace-nowrap">Precio<br class="hidden sm:block"> x ud.</th>
                        <th class="text-right px-4 whitespace-nowrap">Precio x<br class="hidden sm:block"> bolsa/caja/atado</th>
                        <th class="text-center px-4">Descuento</th>
                        <th class="text-right px-4 whitespace-nowrap">Total con<br class="hidden sm:block"> descuento</th>
                        <th class="text-center px-4 w-[120px]">Cantidad</th>
                        <th class="text-right pr-4 w-[60px]"></th>
                    </tr>
                </thead>

                <tbody class="bg-white">
                    <tr><td colspan="9" class="h-[18px]"></td></tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($visibleQuoteCards->isNotEmpty()): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $visibleQuoteCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quoteCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'quote-card-'.e($quoteCategory->id).''; ?>wire:key="quote-card-<?php echo e($quoteCategory->id); ?>">
                        <td colspan="9" class="px-4 pb-[18px]">
                            <article class="grid grid-cols-1 md:grid-cols-[minmax(220px,0.9fr)_minmax(280px,1.1fr)] gap-[24px] items-center bg-white border border-[#DDDDE0] rounded-[8px] p-4">
                                <div class="w-full relative flex items-center justify-center bg-white border border-[#DDDDE0] rounded-[6px] overflow-hidden px-6 py-5 min-h-[180px]">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quoteCategory->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $quoteCategory->image)); ?>" alt="<?php echo e($quoteCategory->title); ?>" loading="lazy" class="max-h-full max-w-full object-contain">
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
                                    <h3 class="text-[#202020] text-[22px] font-semibold leading-[120%] mb-3">
                                        <?php echo e($quoteCategory->title); ?>

                                    </h3>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($quoteCategory->descripcion): ?>
                                    <p class="text-[#202020] text-[14px] leading-[145%] mb-5 whitespace-pre-line">
                                        <?php echo e($quoteCategory->descripcion); ?>

                                    </p>
                                    <?php else: ?>
                                    <p class="text-[#202020] text-[14px] leading-[145%] mb-5">
                                        Solicita una cotizacion para este trabajo.
                                    </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <a wire:navigate href="<?php echo e(route('cotizaciones.create', ['category' => $quoteCategory->id])); ?>"
                                       class="inline-flex h-[39px] w-full max-w-[270px] rounded-[6px] px-4 items-center justify-center bg-[#F00] text-white text-[15px] font-normal transition-colors duration-200 hover:bg-[#cc0000]">
                                        Solicitar cotizacion
                                    </a>
                                </div>
                            </article>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr class="zp-row-divider">
                        <td colspan="9">
                            <div class="w-full h-px bg-[#E5E5E5]"></div>
                        </td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $precioUd     = (float) ($producto->precio ?? 0);
                        $unidades     = (int) ($producto->unidades_por_paquete ?? 0);
                        $precioBolsa  = $unidades > 0 ? $precioUd * $unidades : $precioUd;
                        $descuento    = $cliente->porcentajeDescuento($producto->product_category_id);
                        $precioConD   = $cliente->precioConDescuento($precioBolsa, $producto->product_category_id);
                        $cantidad     = max(1, (int) ($cantidades[$producto->id] ?? 1));
                        $coverImage   = $producto->images->firstWhere('is_cover', true) ?? $producto->images->first();
                        $requiereCotizacion = $producto->requiresQuote();
                    ?>

                    <tr class="zp-row h-[73px]" style="animation-delay: <?php echo e($loop->index * 0.04); ?>s">

                        
                        <td wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)"
                            class="w-[85px] sm:w-[85px] h-[85px] px-2 cursor-pointer ">
                            <div class="w-[85px] sm:w-[85px] h-[85px] sm:h-[85px] bg-white relative rounded-[4px] border border-[#EAEAEA] overflow-hidden flex items-center justify-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coverImage): ?>
                                <img src="<?php echo e(asset('storage/' . $coverImage->image)); ?>"
                                     class="w-full h-full object-contain" alt="<?php echo e($producto->title); ?>">
                                <?php else: ?>
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                            <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(0deg, rgba(0,0,0,0.02) 0%, rgba(0,0,0,0.02) 100%);"></div>

                            </div>
                        </td>

                        
                        <td wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)"
                            class="pl-4 text-black font-inter text-[13px] sm:text-[14px] font-normal leading-[22px] cursor-pointer hover:text-[#F00] transition-colors min-w-[280px] pr-4">
                            <span class="line-clamp-3" title="<?php echo e($producto->title); ?>"><?php echo e($producto->title); ?></span>
                        </td>

                        
                        <td class="text-center px-4 text-black/60 font-inter text-[14px] lg:text-[16px]">
                            <?php echo e($requiereCotizacion ? '—' : ($unidades > 0 ? number_format($unidades, 0, ',', '.') : '—')); ?>

                        </td>

                        
                        <td wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)"
                            class="text-right px-4 text-black font-inter text-[14px] lg:text-[16px] cursor-pointer">
                            <?php echo e($requiereCotizacion ? 'Solicitar cotizacion' : '$' . number_format($precioUd, 2, ',', '.')); ?>

                        </td>

                        
                        <td wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)"
                            class="text-right px-4 text-black font-inter text-[14px] lg:text-[16px] cursor-pointer">
                            <?php echo e($requiereCotizacion ? '—' : '$' . number_format($precioBolsa, 2, ',', '.')); ?>

                        </td>

                        
                        <td class="text-center px-4 text-black font-inter text-[14px]">
                            <?php echo e($requiereCotizacion ? '—' : ($descuento > 0 ? number_format($descuento, 0, ',', '.') . '%' : '—')); ?>

                        </td>

                        
                        <td wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)"
                            class="text-right px-4 text-[#222] font-inter text-[14px] lg:text-[16px] font-semibold cursor-pointer">
                            <?php echo e($requiereCotizacion ? '—' : '$' . number_format($precioConD * $cantidad, 2, ',', '.')); ?>

                        </td>

                        
                        <td class="text-center align-middle px-2 w-[120px]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requiereCotizacion): ?>
                            <span class="text-black/40 text-[14px]">—</span>
                            <?php else: ?>
                            <div class="zp-qty-control inline-flex text-center justify-between items-center border border-[#EEE] overflow-hidden h-[36px] w-[99px] bg-white">
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    maxlength="3"
                                    aria-label="Cantidad"
                                    x-on:input="$el.value = $el.value.replace(/\D/g, '').slice(0, 3)"
                                    class="w-[60px] text-center text-black/60 text-sm focus:outline-none bg-white"
                                    wire:model.live.debounce.400ms="cantidades.<?php echo e($producto->id); ?>"
                                >
                                <div class="flex flex-col">
                                    <button type="button" wire:click="incrementar(<?php echo e($producto->id); ?>)"
                                        class="w-[24px] h-[18px] flex items-center justify-center hover:bg-gray-100">
                                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none">
                                            <path d="M1 5L5 1L9 5" stroke="#74716A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                    <button type="button" wire:click="decrementar(<?php echo e($producto->id); ?>)"
                                        class="w-[24px] h-[18px] flex items-center justify-center hover:bg-gray-100">
                                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none">
                                            <path d="M1 1L5 5L9 1" stroke="#74716A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        
                        <td class="pr-4 align-middle text-right">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requiereCotizacion): ?>
                            <a wire:navigate href="<?php echo e(route('cotizaciones.create', ['product' => $producto->id])); ?>"
                                class="ml-auto inline-flex min-w-[118px] h-[38px] px-3 items-center justify-center rounded-[4px] bg-[#F00] text-white text-[12px] leading-tight text-center hover:bg-[#cc0000] transition-colors">
                                Solicitar cotizacion
                            </a>
                            <?php else: ?>
                            <button wire:click="agregarAlCarrito(<?php echo e($producto->id); ?>)"
                                class="ml-auto  cursor-pointer  w-[44px] h-[38px] sm:w-[50px] sm:h-[44px] text-[#F00] justify-center flex items-center  transition-colors">
                 <img src="/botoncarri.svg" alt="Agregar al carrito ">
                            </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>

                    <tr class="zp-row-divider">
                        <td colspan="9">
                            <div class="w-full h-px bg-[#E5E5E5]"></div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productos->count() > 0): ?>
        <div class="mt-[48px]">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
                <div class="text-[#666] text-[13px] sm:text-[14px] text-center sm:text-left">
                    Mostrando
                    <span class="font-semibold text-black"><?php echo e($productos->firstItem()); ?></span>
                    a
                    <span class="font-semibold text-black"><?php echo e($productos->lastItem()); ?></span>
                    de
                    <span class="font-semibold text-black"><?php echo e($productos->total()); ?></span>
                    productos
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-[#666] text-[13px]">Mostrar:</span>
                    <select wire:model.live="perPage" class="h-[36px] px-3 rounded border border-[#E5E5E5] text-[13px] cursor-pointer">
                        <option value="12">12</option>
                        <option value="24">24</option>
                        <option value="48">48</option>
                        <option value="96">96</option>
                    </select>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productos->hasPages()): ?>
            <div class="flex items-center justify-center gap-2 flex-wrap">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productos->onFirstPage()): ?>
                    <button disabled class="w-[34px] h-[34px] flex items-center justify-center rounded border bg-gray-100 text-gray-400 cursor-not-allowed">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 12L4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                    <button disabled class="w-[34px] h-[34px] flex items-center justify-center rounded border bg-gray-100 text-gray-400 cursor-not-allowed">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                <?php else: ?>
                    <button wire:click="gotoPage(1)" class="w-[34px] h-[34px] flex items-center justify-center rounded border border-[#E5E5E5] hover:bg-[#F00] hover:text-white hover:border-[#F00] transition-colors">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 12L4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                    <button wire:click="previousPage" class="w-[34px] h-[34px] flex items-center justify-center rounded border border-[#E5E5E5] hover:bg-[#F00] hover:text-white hover:border-[#F00] transition-colors">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M10 12L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php
                    $currentPage = $productos->currentPage();
                    $lastPage    = $productos->lastPage();
                    $startPage   = max(1, $currentPage - 2);
                    $endPage     = min($lastPage, $currentPage + 2);
                ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($startPage > 1): ?>
                    <button wire:click="gotoPage(1)" class="w-[34px] h-[34px] flex items-center justify-center rounded border border-[#E5E5E5] hover:bg-[#F00] hover:text-white hover:border-[#F00] transition-colors text-[13px]">1</button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($startPage > 2): ?><span class="text-[#666] text-[13px]">...</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($page = $startPage; $page <= $endPage; $page++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($page == $currentPage): ?>
                        <button class="w-[34px] h-[34px] flex items-center justify-center rounded bg-[#F00] text-white text-[13px] font-semibold"><?php echo e($page); ?></button>
                    <?php else: ?>
                        <button wire:click="gotoPage(<?php echo e($page); ?>)" class="w-[34px] h-[34px] flex items-center justify-center rounded border border-[#E5E5E5] hover:bg-[#F00] hover:text-white hover:border-[#F00] transition-colors text-[13px]"><?php echo e($page); ?></button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($endPage < $lastPage): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($endPage < $lastPage - 1): ?><span class="text-[#666] text-[13px]">...</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <button wire:click="gotoPage(<?php echo e($lastPage); ?>)" class="w-[34px] h-[34px] flex items-center justify-center rounded border border-[#E5E5E5] hover:bg-[#F00] hover:text-white hover:border-[#F00] transition-colors text-[13px]"><?php echo e($lastPage); ?></button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productos->hasMorePages()): ?>
                    <button wire:click="nextPage" class="w-[34px] h-[34px] flex items-center justify-center rounded border border-[#E5E5E5] hover:bg-[#F00] hover:text-white hover:border-[#F00] transition-colors">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button wire:click="gotoPage(<?php echo e($productos->lastPage()); ?>)" class="w-[34px] h-[34px] flex items-center justify-center rounded border border-[#E5E5E5] hover:bg-[#F00] hover:text-white hover:border-[#F00] transition-colors">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 4L12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                <?php else: ?>
                    <button disabled class="w-[34px] h-[34px] flex items-center justify-center rounded border bg-gray-100 text-gray-400 cursor-not-allowed">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button disabled class="w-[34px] h-[34px] flex items-center justify-center rounded border bg-gray-100 text-gray-400 cursor-not-allowed">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 4L12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php else: ?>
        <div class="text-center text-[#777] py-20 text-[16px]">
            No se encontraron productos
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productoDetalle): ?>
    <?php
        $pdActiveImg = (string) ($productoDetalle->images->firstWhere('is_cover', true)?->id ?? $productoDetalle->images->first()?->id ?? '');
        $precioUd    = (float) ($productoDetalle->precio ?? 0);
        $unidades    = (int) ($productoDetalle->unidades_por_paquete ?? 0);
        $precioBolsa = $unidades > 0 ? $precioUd * $unidades : $precioUd;
        $descuento   = $cliente->porcentajeDescuento($productoDetalle->product_category_id);
        $precioConD  = $cliente->precioConDescuento($precioBolsa, $productoDetalle->product_category_id);
        $requiereCotizacionDetalle = $productoDetalle->requiresQuote();
    ?>
    <div class="fixed inset-0 z-[150] flex items-center justify-center px-4"
         x-data="{ activeImg: '<?php echo e($pdActiveImg); ?>' }"
         x-on:keydown.escape.window="$wire.cerrarDetalleProducto()">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="cerrarDetalleProducto"></div>
        <div class="relative z-10 bg-white rounded-[10px] shadow-2xl w-full max-w-[680px] max-h-[90vh] overflow-y-auto">

            
            <div class="flex justify-between items-start gap-4 px-6 pt-6">
                <div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productoDetalle->category): ?>
                    <p class="text-[#F00] text-[13px] font-semibold uppercase mb-1"><?php echo e($productoDetalle->category->fullPath()); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <h3 class="text-[#111] text-[22px] font-semibold leading-tight"><?php echo e($productoDetalle->title); ?></h3>
                </div>
                <button wire:click="cerrarDetalleProducto" class="text-gray-400 hover:text-[#F00] cursor-pointer flex-shrink-0 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="px-6 pt-4 pb-6">

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productoDetalle->images->count()): ?>
                <div class="flex gap-3 mb-5 justify-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productoDetalle->images->count() > 1): ?>
                    <div class="flex flex-col gap-2 w-[56px] flex-shrink-0 max-h-[280px] overflow-y-auto">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $productoDetalle->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button type="button" x-on:click="activeImg = '<?php echo e($img->id); ?>'"
                                class="w-[52px] h-[52px] border-2 transition-colors overflow-hidden flex items-center justify-center cursor-pointer rounded-[4px] flex-shrink-0"
                                :class="activeImg === '<?php echo e($img->id); ?>' ? 'border-[#F00]' : 'border-[#DDDDE0] hover:border-[#aaa]'">
                            <img src="<?php echo e(asset('storage/' . $img->image)); ?>" class="max-h-full max-w-full object-cover" alt="">
                        </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="w-[280px] h-[280px] border border-[#DDDDE0] rounded-[6px] overflow-hidden flex items-center justify-center flex-shrink-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $productoDetalle->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <img src="<?php echo e(asset('storage/' . $img->image)); ?>" alt="<?php echo e($productoDetalle->title); ?>"
                             class="w-full h-full object-contain transition-opacity duration-200"
                             x-show="activeImg === '<?php echo e($img->id); ?>'" x-cloak>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productoDetalle->characteristics->count() > 0): ?>
                <div class="mb-5">
                    <p class="text-[#74716A] text-[13px] font-bold uppercase pb-2 border-b border-[#DDDDE0]">Características</p>
                    <table class="w-full text-[14px]">
                        <tbody>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $productoDetalle->characteristics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $char): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="border-b border-[#DDDDE0]">
                                <th scope="row" class="py-2.5 text-[#111] font-normal text-left w-1/2"><?php echo e($char->nombre); ?></th>
                                <td class="py-2.5 text-[#111] font-semibold text-right"><?php echo e($char->valor); ?></td>
                            </tr>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$requiereCotizacionDetalle && $precioBolsa > 0): ?>
                <div class="bg-gray-50 rounded-[8px] p-4 space-y-2 text-[14px] mb-5">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Unidades por paquete</span>
                        <span class="font-medium"><?php echo e($unidades > 0 ? number_format($unidades, 0, ',', '.') : '—'); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Precio x ud.</span>
                        <span class="font-medium">$<?php echo e(number_format($precioUd, 2, ',', '.')); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Precio x bolsa/caja/atado</span>
                        <span class="font-medium">$<?php echo e(number_format($precioBolsa, 2, ',', '.')); ?></span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($descuento > 0): ?>
                    <div class="flex justify-between border-t border-gray-200 pt-2">
                        <span class="text-gray-500">Descuento</span>
                        <span class="text-[#F00] font-medium"><?php echo e(number_format($descuento, 0)); ?>%</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700 font-semibold">Precio con descuento</span>
                        <span class="text-[#F00] font-bold text-[16px]">$<?php echo e(number_format($precioConD, 2, ',', '.')); ?></span>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php elseif($requiereCotizacionDetalle): ?>
                <div class="bg-gray-50 rounded-[8px] p-4 text-[14px] mb-5">
                    <span class="text-[#F00] font-semibold">Solicitar cotizacion</span>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <div class="flex flex-col sm:flex-row gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productoDetalle->ficha_tecnica): ?>
                    <a href="<?php echo e(asset('storage/' . $productoDetalle->ficha_tecnica)); ?>" target="_blank"
                       class="flex flex-1 h-[44px] items-center justify-center gap-2 text-[#F00] text-[15px] font-normal border-[1.5px] border-[#F00] rounded-[6px] transition-colors hover:bg-[#F00] hover:text-white">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Ficha técnica
                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($requiereCotizacionDetalle): ?>
                    <a wire:navigate href="<?php echo e(route('cotizaciones.create', ['product' => $productoDetalle->id])); ?>"
                        class="flex flex-1 h-[44px] rounded-[6px] bg-[#F00] text-white font-semibold hover:bg-[#cc0000] transition-colors cursor-pointer items-center justify-center gap-2">
                        Solicitar cotizacion
                    </a>
                    <?php else: ?>
                    <button wire:click="agregarAlCarrito(<?php echo e($productoDetalle->id); ?>)"
                        class="flex flex-1 h-[44px] rounded-[6px] bg-[#F00] text-white font-semibold hover:bg-[#cc0000] transition-colors cursor-pointer items-center justify-center gap-2">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M2.05 2.05H4.05L6.71 14.47C6.81 14.92 7.06 15.33 7.43 15.62C7.79 15.91 8.24 16.06 8.71 16.05H18.49C18.95 16.05 19.39 15.89 19.74 15.61C20.1 15.32 20.34 14.92 20.44 14.48L22.09 7.05H5.12M9 21C9 21.55 8.55 22 8 22C7.45 22 7 21.55 7 21C7 20.45 7.45 20 8 20C8.55 20 9 20.45 9 21ZM20 21C20 21.55 19.55 22 19 22C18.45 22 18 21.55 18 21C18 20.45 18.45 20 19 20C19.55 20 20 20.45 20 21Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Agregar al carrito
                    </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div
        x-data="{
            show: false, title: '', message: '', type: 'success', timer: null,
            init() {
                Livewire.on('producto-agregado', (data) => {
                    const payload = Array.isArray(data) ? data[0] : data;
                    this.lanzar(payload.message || 'Operación exitosa', payload.type || 'success');
                });
            },
            lanzar(msg, tipo) {
                this.title = tipo === 'success' ? 'Listo' : 'Atención';
                this.message = msg; this.type = tipo; this.show = true;
                clearTimeout(this.timer);
                this.timer = setTimeout(() => this.show = false, 4200);
            }
        }"
        x-show="show" x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-[0.98]"
        class="fixed top-5 right-5 z-[9999] w-[calc(100vw-2.5rem)] max-w-[380px] rounded-2xl border bg-white/95 shadow-[0_18px_50px_rgba(0,0,0,0.18)] backdrop-blur-md overflow-hidden"
        :class="type === 'success' ? 'border-[#F00]/30' : 'border-red-300'"
    >
        <div class="flex items-start gap-3 p-4">
            <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-full"
                 :class="type === 'success' ? 'bg-[#F00]/10 text-[#F00]' : 'bg-red-100 text-red-600'">
                <svg x-show="type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <svg x-show="type !== 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M4.93 19h14.14c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.2 16c-.77 1.33.19 3 1.73 3z"/></svg>
            </div>
            <div class="flex-1">
                <p class="text-[14px] font-semibold text-[#222]" x-text="title"></p>
                <p class="text-[13px] text-[#585858] mt-0.5" x-text="message"></p>
            </div>
            <button type="button" class="text-[#777] hover:text-[#111] cursor-pointer" @click="show=false">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="h-[3px] w-full" :class="type === 'success' ? 'bg-[#F00]/20' : 'bg-red-100'">
            <div class="h-full animate-toast-progress" :class="type === 'success' ? 'bg-gradient-to-r from-[#F00] to-[#cc0000]' : 'bg-red-500'"></div>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/zona/productos-zona.blade.php ENDPATH**/ ?>