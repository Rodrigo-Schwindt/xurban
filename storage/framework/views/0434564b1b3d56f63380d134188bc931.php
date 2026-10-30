<div x-data="{ show: false }"
    x-init="setTimeout(() => show = true, 50)"
    x-show="show"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 transform -translate-y-4"
    x-transition:enter-end="opacity-100 transform translate-y-0">
<style>
@media (max-width: 1239px) {
    .zc-main { margin-top: 40px !important; padding-bottom: 60px !important; }
}
@media (max-width: 767px) {
    .zc-main { margin-top: 28px !important; }
}
@keyframes zc-row-in {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}
.zc-row { animation: zc-row-in 0.32s cubic-bezier(.25,.46,.45,.94) both; }
.zc-row > td { transition: background-color 0.2s ease; }
.zc-row-divider > td { padding-top: 8px; padding-bottom: 8px; }
.zc-qty-control, .zc-qty-control input, .zc-qty-control button, .zc-qty-control div { background-color: #fff; }
</style>

    <div class="pt-[44px]">
        <div class="max-w-[1224px] mx-auto px-4 lg:px-0">
            <nav class="flex items-center gap-1 text-[13px] font-inter">
                <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>" class="text-black hover:text-black font-bold">Inicio</a>
                <span class="text-black/60">/</span>
                <span class="text-black/80">Carrito</span>
            </nav>
        </div>
    </div>

    <div class="zc-main max-w-[1224px] mx-auto px-4 sm:px-6 lg:px-0 pb-[127px] mt-[78px]"
         x-data="{ animate: false }"
         x-init="setTimeout(() => animate = true, 100)"
         x-show="animate"
         x-transition:enter="transition ease-out duration-400"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($items->isEmpty()): ?>
        <div class="text-center py-20">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <p class="text-[#777] text-[16px] mb-4">Tu carrito está vacío</p>
            <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>"
               class="inline-flex items-center h-[44px] px-8 rounded-[22px] bg-[#F00] text-white text-[15px] hover:bg-[#cc0000] transition-colors">
                Ver productos
            </a>
        </div>
        <?php else: ?>

        <div class="overflow-x-auto rounded-t-[8px] -mx-4 sm:mx-0 px-4 sm:px-0">
            <table class="w-full border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-[#202020] h-[52px] text-[13px] sm:text-[14px] lg:text-[16px] text-[#FFFFFF]">
                        <th class="text-left w-[72px] sm:w-[88px]"></th>
                        <th class="text-left pl-4 min-w-[280px]">Nombre</th>
                        <th class="text-center px-4 whitespace-nowrap">Unidades<br class="hidden sm:block"> x bolsa/caja/atado</th>
                        <th class="text-right px-4 whitespace-nowrap">Precio<br class="hidden sm:block"> x ud.</th>
                        <th class="text-right px-4 whitespace-nowrap">Precio x<br class="hidden sm:block"> bolsa/caja/atado</th>
                        <th class="text-center px-4">Descuento</th>
                        <th class="text-right px-4 whitespace-nowrap">Precio con<br class="hidden sm:block"> descuento</th>
                        <th class="text-center px-4 w-[120px]">Cantidad</th>
                        <th class="text-right pr-4 w-[60px]"></th>
                    </tr>
                </thead>

                <tbody class="bg-white">
                    <tr><td colspan="9" class="h-[18px]"></td></tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $producto    = $item->producto;
                        $precioUd    = (float) ($producto?->precio ?? 0);
                        $unidades    = (int) ($producto?->unidades_por_paquete ?? 0);
                        $precioBolsa = $unidades > 0 ? $precioUd * $unidades : $precioUd;
                        $descuento   = $cliente->porcentajeDescuento($producto?->product_category_id);
                        $precioConD  = $cliente->precioConDescuento($precioBolsa, $producto?->product_category_id);
                        $precioConDTotal = $precioConD * $item->cantidad;
                        $coverImg    = $producto?->images->firstWhere('is_cover', true) ?? $producto?->images->first();
                    ?>

                    <tr class="zc-row h-[73px]" style="animation-delay: <?php echo e($loop->index * 0.05); ?>s">

                        
                        <td <?php if($producto): ?> wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)" <?php endif; ?>
                            class="w-[85px] sm:w-[85px] h-[85px] px-2 <?php echo e($producto ? 'cursor-pointer' : ''); ?>">
                            <div class="w-[85px] sm:w-[85px] h-[85px] sm:h-[85px] bg-white relative rounded-[4px] border border-[#EAEAEA] overflow-hidden flex items-center justify-center">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($coverImg): ?>
                                <img src="<?php echo e(asset('storage/' . $coverImg->image)); ?>" class="w-full h-full object-contain" alt="<?php echo e($producto?->title); ?>">
                                <?php else: ?>
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(0deg, rgba(0,0,0,0.02) 0%, rgba(0,0,0,0.02) 100%);"></div>
                            </div>
                        </td>

                        
                        <td <?php if($producto): ?> wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)" <?php endif; ?>
                            class="pl-4 text-black font-inter text-[13px] sm:text-[14px] font-normal leading-[22px] <?php echo e($producto ? 'cursor-pointer hover:text-[#F00] transition-colors' : ''); ?> min-w-[280px] pr-4">
                            <span class="line-clamp-3" title="<?php echo e($producto?->title); ?>"><?php echo e($producto?->title ?? 'Producto eliminado'); ?></span>
                        </td>

                        
                        <td class="text-center px-4 text-black/60 font-inter text-[14px] lg:text-[16px]">
                            <?php echo e($unidades > 0 ? number_format($unidades, 0, ',', '.') : '—'); ?>

                        </td>

                        
                        <td <?php if($producto): ?> wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)" <?php endif; ?>
                            class="text-right px-4 text-black font-inter text-[14px] lg:text-[16px] <?php echo e($producto ? 'cursor-pointer' : ''); ?>">
                            $<?php echo e(number_format($precioUd, 2, ',', '.')); ?>

                        </td>

                        
                        <td <?php if($producto): ?> wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)" <?php endif; ?>
                            class="text-right px-4 text-black font-inter text-[14px] lg:text-[16px] <?php echo e($producto ? 'cursor-pointer' : ''); ?>">
                            $<?php echo e(number_format($precioBolsa, 2, ',', '.')); ?>

                        </td>

                        
                        <td class="text-center px-4 text-black font-inter text-[14px]">
                            <?php echo e($descuento > 0 ? number_format($descuento, 0, ',', '.') . '%' : '—'); ?>

                        </td>

                        
                        <td <?php if($producto): ?> wire:click="abrirDetalleProducto(<?php echo e($producto->id); ?>)" <?php endif; ?>
                            class="text-right px-4 text-[#222] font-inter text-[14px] lg:text-[16px] font-semibold <?php echo e($producto ? 'cursor-pointer' : ''); ?>">
                            $<?php echo e(number_format($precioConDTotal, 2, ',', '.')); ?>

                        </td>

                        
                        <td class="text-center align-middle px-2 w-[120px]">
                            <div class="zc-qty-control inline-flex text-center justify-between items-center border border-[#EEE] overflow-hidden h-[36px] w-[112px] bg-white">
                                <input
                                    type="text"
                                    readonly
                                    aria-label="Cantidad"
                                    class="w-[60px] text-center text-black/60 text-sm focus:outline-none bg-white cursor-default"
                                    value="<?php echo e($item->cantidad); ?>"
                                >
                                <div class="flex flex-col">
                                    <button type="button" wire:click="incrementar(<?php echo e($item->id); ?>)"
                                        class="w-[24px] h-[18px] flex items-center justify-center hover:bg-gray-100">
                                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none">
                                            <path d="M1 5L5 1L9 5" stroke="#74716A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                    <button type="button" wire:click="decrementar(<?php echo e($item->id); ?>)"
                                        class="w-[24px] h-[18px] flex items-center justify-center hover:bg-gray-100">
                                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none">
                                            <path d="M1 1L5 5L9 1" stroke="#74716A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </td>

                        
                        <td class="pr-4 align-middle text-right">
                            <button wire:click="eliminar(<?php echo e($item->id); ?>)"
                                wire:confirm="¿Estás seguro de eliminar este producto?"
                                class="cursor-pointer  w-[44px] h-[38px] text-[#F00] flex items-center justify-center ml-auto  transition-colors">
                                <img src="<?php echo e(asset('trash.svg')); ?>" alt="Eliminar"/>
                            </button>
                        </td>
                    </tr>

                    <tr class="zc-row-divider">
                        <td colspan="9">
                            <div class="w-full h-px bg-[#E5E5E5]"></div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-[44px]">
            <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>"
               class="inline-flex items-center gap-2 w-[236px] sm:w-auto h-[44px] px-8 rounded-[6px] border border-[#F00] text-[#F00] text-[13px] sm:text-[14px]  font-normal justify-center hover:bg-[#F00] hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Agregar más productos
            </a>
        </div>

        <form action="<?php echo e(route('cliente.carrito.pedido')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-[24px] mt-[60px] sm:mt-[80px] lg:mt-[123px]">

                
                <div class="space-y-[24px]">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($config && $config->informacion): ?>
                    <div>
                        <div class="bg-[#202020] text-white px-[20px] sm:px-[26px] h-[56px] flex items-center rounded-t-[8px]">
                            <h3 class="font-inter text-[16px] sm:text-[18px] font-semibold">Información importante</h3>
                        </div>
                        <div class="bg-white min-h-[120px] border border-gray-200 px-[20px] sm:px-[28px] pt-[24px] pb-[24px] rounded-b-[8px]">
                            <div class="prose prose-sm max-w-none text-[14px] sm:text-[16px]">
                                <?php echo $config->informacion; ?>

                            </div>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div>
                        <h3 class="text-black font-inter text-[18px] sm:text-[20px] font-semibold leading-normal mb-[11px]">Escribinos un mensaje</h3>
                        <div class="bg-white min-h-[150px] border border-gray-200 rounded-[8px] overflow-hidden">
                            <textarea name="mensaje"
                                placeholder="<?php echo e($config && $config->escribenos ? strip_tags($config->escribenos) : 'Escribenos'); ?>"
                                class="w-full h-full min-h-[150px] bg-transparent border-none outline-none resize-none px-[20px] sm:px-[27px] pt-[14px] pb-[14px] font-inter text-[14px] sm:text-[16px] text-black/80 placeholder-black/40"
                            ></textarea>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-black font-inter text-[18px] sm:text-[20px] font-semibold leading-normal mb-[11px]">Adjunta un archivo</h3>
                        <div class="flex flex-col sm:flex-row w-full gap-2 sm:gap-0">
                            <div class="bg-white border border-gray-200 px-[20px] sm:px-[24px] w-full h-[48px] flex items-center rounded-[6px] sm:rounded-r-none">
                                <input type="file" name="archivo" id="archivo" class="hidden"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    onchange="document.getElementById('archivo-nombre').textContent = this.files[0]?.name || 'Seleccionar archivo'">
                                <span class="text-black/60 font-inter text-[14px] sm:text-[16px] font-normal truncate" id="archivo-nombre">
                                    Seleccionar archivo
                                </span>
                            </div>
                            <label for="archivo"
                                class="bg-[#222] rounded-r-[6px] text-[#Ffff] w-full sm:w-[135px] h-[48px] flex items-center justify-center rounded-[4px] sm:rounded-l-none cursor-pointer text-[13px] sm:text-[14px]  transition-colors hover:bg-[#F00] hover:text-white">
                                Adjuntar
                            </label>
                        </div>
                    </div>
                </div>

                
                <div class="space-y-[24px]">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($tiposEntrega)): ?>
                    <div>
                        <div class="bg-[#202020] text-white px-[20px] sm:px-[26px] h-[56px] flex items-center rounded-t-[8px]">
                            <h3 class="font-inter text-[16px] sm:text-[18px] font-semibold">Entrega</h3>
                        </div>
                        <div class="bg-white min-h-[120px] border border-gray-200 px-[20px] sm:px-[24px] py-[18px] rounded-b-[8px] space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tiposEntrega; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <label class="flex items-center justify-between cursor-pointer">
                                <div class="flex items-center gap-[14px] sm:gap-[21px]">
                                    <input type="radio" name="tipo_entrega" value="<?php echo e($i); ?>"
                                           wire:model.live="tipo_entrega"
                                           class="w-[18px] h-[18px] sm:w-[20px] sm:h-[20px] accent-[#F00] flex-shrink-0">
                                    <span class="text-black font-inter text-[14px] sm:text-[16px] font-normal"><?php echo e($tipo['nombre']); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($tipo['costo'] ?? 0) > 0): ?>
                                <span class="text-black/70 text-right font-inter text-[13px] sm:text-[16px] whitespace-nowrap ml-2">
                                    +$<?php echo e(number_format($tipo['costo'], 2, ',', '.')); ?>

                                </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($formasPago)): ?>
                    <div>
                        <div class="bg-[#202020] text-white px-[20px] sm:px-[26px] h-[56px] flex items-center rounded-t-[8px]">
                            <h3 class="font-inter text-[16px] sm:text-[18px] font-semibold">Formas de pago</h3>
                        </div>
                        <div class="bg-white min-h-[120px] border border-gray-200 px-[20px] sm:px-[24px] py-[18px] rounded-b-[8px] space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $formasPago; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $forma): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <label class="flex items-center justify-between cursor-pointer">
                                <div class="flex items-center gap-[14px] sm:gap-[21px]">
                                    <input type="radio" name="forma_pago" value="<?php echo e($i); ?>"
                                           wire:model.live="forma_pago"
                                           class="w-[18px] h-[18px] sm:w-[20px] sm:h-[20px] accent-[#F00] flex-shrink-0">
                                    <span class="text-black font-inter text-[14px] sm:text-[16px] font-normal"><?php echo e($forma['nombre']); ?></span>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($forma['descuento'] ?? 0) > 0): ?>
                                <span class="text-[#308C05] text-right font-inter text-[13px] sm:text-[16px] whitespace-nowrap ml-2">
                                    <?php echo e(rtrim(rtrim(number_format($forma['descuento'], 2, '.', ''), '0'), '.')); ?>% descuento
                                </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="pt-4">
                        <div class="bg-[#202020] text-white px-[20px] sm:px-[26px] h-[56px] flex items-center rounded-t-[8px]">
                            <h3 class="font-inter text-[16px] sm:text-[18px] font-semibold">Tu pedido</h3>
                        </div>
                        <div class="bg-white border border-gray-200 px-4 sm:px-6 pt-[18px] pb-[12px] rounded-b-[8px] flex flex-col gap-4">

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($descuentoItems > 0): ?>
                            <div class="flex justify-between items-center gap-2">
                                <span class="text-black font-inter text-[14px] sm:text-[16px] font-normal">Subtotal sin descuento</span>
                                <span class="text-black text-right font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                                    $<?php echo e(number_format($subtotalSinDesc, 2, ',', '.')); ?>

                                </span>
                            </div>

                            <div class="flex justify-between items-center gap-2">
                                <span class="text-[#308C05] font-inter text-[14px] sm:text-[16px] font-normal">
                                    Desc. cliente/categoria (<?php echo e(rtrim(rtrim(number_format($descuentoItemsPorcentaje, 2, '.', ''), '0'), '.')); ?>%)
                                </span>
                                <span class="text-[#308C05] font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                                    -$<?php echo e(number_format($descuentoItems, 2, ',', '.')); ?>

                                </span>
                            </div>

                            <div class="flex justify-between items-center gap-2">
                                <span class="text-black font-inter text-[14px] sm:text-[16px] font-normal">Subtotal con descuento</span>
                                <span class="text-black text-right font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                                    $<?php echo e(number_format($subtotal, 2, ',', '.')); ?>

                                </span>
                            </div>
                            <?php else: ?>
                            <div class="flex justify-between items-center gap-2">
                                <span class="text-black font-inter text-[14px] sm:text-[16px] font-normal">Subtotal</span>
                                <span class="text-black text-right font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                                    $<?php echo e(number_format($subtotal, 2, ',', '.')); ?>

                                </span>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($descuentoPago > 0): ?>
                            <div class="flex justify-between items-center gap-2">
                                <span class="text-[#308C05] font-inter text-[14px] sm:text-[16px] font-normal">
                                    Desc. <?php echo e($nombrePago); ?> (<?php echo e(rtrim(rtrim(number_format($descuentoPago, 2, '.', ''), '0'), '.')); ?>%)
                                </span>
                                <span class="text-[#308C05] font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                                    -$<?php echo e(number_format($montoDescPago, 2, ',', '.')); ?>

                                </span>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($costoEntrega > 0): ?>
                            <div class="flex justify-between items-center gap-2">
                                <span class="text-black font-inter text-[14px] sm:text-[16px] font-normal">Costo de entrega</span>
                                <span class="text-black text-right font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                                    $<?php echo e(number_format($costoEntrega, 2, ',', '.')); ?>

                                </span>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ivaPorcentaje > 0): ?>
                            <div class="flex justify-between items-center gap-2">
                                <span class="text-black font-inter text-[14px] sm:text-[16px] font-normal">
                                    IVA <?php echo e(rtrim(rtrim(number_format($ivaPorcentaje, 2, '.', ''), '0'), '.')); ?>%
                                </span>
                                <span class="text-black text-right font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                                    $<?php echo e(number_format($ivaMonto, 2, ',', '.')); ?>

                                </span>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex justify-between items-center gap-2">
                                    <span class="text-black font-inter text-[20px] sm:text-[24px] font-semibold">
                                        Total <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ivaPorcentaje > 0): ?><span class="text-[12px] sm:text-[14px] font-normal text-black/50">(IVA incluido)</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                    <span class="text-black text-right font-inter text-[20px] sm:text-[24px] font-semibold whitespace-nowrap">
                                        $<?php echo e(number_format($total, 2, ',', '.')); ?>

                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-[16px] flex flex-col gap-4 lg:flex-row">
                        <a href="<?php echo e(route('cliente.productos')); ?>"
                            class="w-full h-[46px] cursor-pointer rounded-[6px] border border-[#F00] text-[#F00] text-center font-inter text-[13px] sm:text-[14px] font-normal  bg-transparent flex items-center justify-center hover:bg-[#F00] hover:text-white transition-colors">
                            Cancelar pedido
                        </a>
                        <button type="submit"
                            class="w-full rounded-[6px] cursor-pointer bg-[#F00] text-white text-center font-inter text-[13px] sm:text-[14px] font-normal  h-[46px] hover:bg-[#cc0000] transition-colors">
                            Realizar pedido
                        </button>
                    </div>
                </div>
            </div>
        </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productoDetalle): ?>
    <?php
        $pdActiveImg   = (string) ($productoDetalle->images->firstWhere('is_cover', true)?->id ?? $productoDetalle->images->first()?->id ?? '');
        $pdPrecioUd    = (float) ($productoDetalle->precio ?? 0);
        $pdUnidades    = (int) ($productoDetalle->unidades_por_paquete ?? 0);
        $pdPrecioBolsa = $pdUnidades > 0 ? $pdPrecioUd * $pdUnidades : $pdPrecioUd;
        $pdDescuento   = $cliente->porcentajeDescuento($productoDetalle->product_category_id);
        $pdPrecioConD  = $cliente->precioConDescuento($pdPrecioBolsa, $productoDetalle->product_category_id);
    ?>
    <div class="fixed inset-0 z-[150] flex items-center justify-center px-4"
         x-data="{ activeImg: '<?php echo e($pdActiveImg); ?>' }"
         x-on:keydown.escape.window="$wire.cerrarDetalleProducto()">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="cerrarDetalleProducto"></div>
        <div class="relative z-10 bg-white rounded-[10px] shadow-2xl w-full max-w-[680px] max-h-[90vh] overflow-y-auto">

            
            <div class="flex justify-between items-start gap-4 px-6 pt-6">
                <div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($productoDetalle->category): ?>
                    <p class="text-[#F00] text-[13px] font-semibold uppercase mb-1"><?php echo e($productoDetalle->category->title); ?></p>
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

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pdPrecioBolsa > 0): ?>
                <div class="bg-gray-50 rounded-[8px] p-4 space-y-2 text-[14px] mb-5">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Unidades por paquete</span>
                        <span class="font-medium"><?php echo e($pdUnidades > 0 ? number_format($pdUnidades, 0, ',', '.') : '—'); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Precio x ud.</span>
                        <span class="font-medium">$<?php echo e(number_format($pdPrecioUd, 2, ',', '.')); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Precio x bolsa/caja/atado</span>
                        <span class="font-medium">$<?php echo e(number_format($pdPrecioBolsa, 2, ',', '.')); ?></span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pdDescuento > 0): ?>
                    <div class="flex justify-between border-t border-gray-200 pt-2">
                        <span class="text-gray-500">Descuento</span>
                        <span class="text-[#F00] font-medium"><?php echo e(number_format($pdDescuento, 0)); ?>%</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700 font-semibold">Precio con descuento</span>
                        <span class="text-[#F00] font-bold text-[16px]">$<?php echo e(number_format($pdPrecioConD, 2, ',', '.')); ?></span>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                    <button wire:click="cerrarDetalleProducto"
                        class="flex flex-1 h-[44px] rounded-[6px] border border-gray-200 text-gray-700 font-medium hover:bg-gray-50 transition-colors cursor-pointer items-center justify-center">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div
        x-data="{
            show: false, title: '', message: '', type: 'success', timer: null,
            init() {
                <?php if(session('success')): ?>
                    setTimeout(() => this.lanzar('<?php echo e(session('success')); ?>', 'success'), 100);
                <?php elseif(session('error')): ?>
                    setTimeout(() => this.lanzar('<?php echo e(session('error')); ?>', 'error'), 100);
                <?php endif; ?>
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
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/zona/carrito-zona.blade.php ENDPATH**/ ?>