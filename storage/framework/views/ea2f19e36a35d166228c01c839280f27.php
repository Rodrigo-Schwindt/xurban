<div x-data="{ show: false }"
    x-init="setTimeout(() => show = true, 50)"
    x-show="show"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 transform -translate-y-4"
    x-transition:enter-end="opacity-100 transform translate-y-0">
    <div class=" py-[24px]">
        <div class="max-w-[1224px] mx-auto px-4 lg:px-0">
            <nav class="flex items-center gap-2 text-[13px]">
                <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>" class="text-black font-bold">Inicio</a>
                <span class="text-black">/</span>
                <span class="text-black">Histórico de pedidos</span>
            </nav>
        </div>
    </div>

    <div class="max-w-[1224px] mx-auto px-4 lg:px-0 py-12">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pedidos->isEmpty()): ?>
        <div class="text-center py-20">
            <svg class="w-14 h-14 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <p class="text-[#777] text-[16px]">Todavía no tenés pedidos</p>
            <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>"
               class="mt-4 inline-block px-8 h-[44px] leading-[44px] rounded-[4px] bg-[#F00] text-white text-[15px] hover:bg-[#cc0000] transition-colors">
                Ver productos
            </a>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto rounded-t-[8px]">
            <table class="w-full border-collapse min-w-[880px]">
                <thead>
                    <tr class="bg-[#202020] h-[52px] text-[14px] sm:text-[16px] text-white">
                        <th class="text-left w-[72px] sm:w-[100px]"></th>
                        <th class="text-left pl-1">Fecha</th>
                        <th class="text-left px-4 whitespace-nowrap">Nº de pedido</th>
                        <th class="text-left px-4 whitespace-nowrap">Estado</th>
                        <th class="text-left px-4 whitespace-nowrap">Importe</th>
                        <th class="text-right pr-4 w-[320px]"></th>
                    </tr>
                </thead>

                <tbody class="bg-white">
                    <tr><td colspan="6" class="h-[14px]"></td></tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pedidos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pedido): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr class="h-[72px]">
                        
                        <td class="pr-18 pb-[10px]">
                            <div class="w-[80px] h-[80px] rounded-[6px] bg-[#F5F5F5] flex items-center justify-center">
                               <svg xmlns="http://www.w3.org/2000/svg" width="43" height="43" viewBox="0 0 43 43" fill="none">
  <path d="M10.7497 39.4167V7.16667C10.7497 6.21631 11.1272 5.30488 11.7992 4.63287C12.4712 3.96086 13.3826 3.58334 14.333 3.58334H28.6663C29.6167 3.58334 30.5281 3.96086 31.2001 4.63287C31.8721 5.30488 32.2497 6.21631 32.2497 7.16667V39.4167M10.7497 39.4167H32.2497M10.7497 39.4167H7.16634C6.21598 39.4167 5.30455 39.0391 4.63254 38.3671C3.96054 37.6951 3.58301 36.7837 3.58301 35.8333V25.0833C3.58301 24.133 3.96054 23.2215 4.63254 22.5495C5.30455 21.8775 6.21598 21.5 7.16634 21.5H10.7497M32.2497 39.4167H35.833C36.7834 39.4167 37.6948 39.0391 38.3668 38.3671C39.0388 37.6951 39.4163 36.7837 39.4163 35.8333V19.7083C39.4163 18.758 39.0388 17.8465 38.3668 17.1745C37.6948 16.5025 36.7834 16.125 35.833 16.125H32.2497M17.9163 10.75H25.083M17.9163 17.9167H25.083M17.9163 25.0833H25.083M17.9163 32.25H25.083" stroke="#FF0000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
                            </div>
                        </td>

                        
                        <td class="pl-1 text-black font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                            <?php echo e($pedido->fecha_compra?->format('d/m/Y') ?? '—'); ?>

                        </td>

                        
                        <td class="px-4 text-black/70 font-inter text-[14px] sm:text-[16px] whitespace-nowrap">
                            <?php echo e($pedido->numero_pedido); ?>

                        </td>

                        
                        <td class="px-4 whitespace-nowrap">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pedido->cancelado): ?>
                                <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 text-[12px] font-medium">Cancelado</span>
                            <?php elseif($pedido->entregado): ?>
                                <span class="px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 text-[12px] font-medium">Entregado</span>
                            <?php else: ?>
                                <span class="px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700 text-[12px] font-medium">En proceso</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>

                        
                        <td class="px-4 text-black font-inter text-[14px] sm:text-[16px] whitespace-nowrap">
                            $ <?php echo e(number_format($pedido->total, 2, ',', '.')); ?>

                        </td>

                        
                        <td class="">
                            <div class="flex items-center justify-end gap-[25px] pr-4">
                                <a wire:navigate href="<?php echo e(route('cliente.pedido.detalle', $pedido->id)); ?>"
                                   class="inline-flex items-center justify-center w-[138px] h-[44px] px-6 rounded-[4px] border border-[#F00] text-[#F00] text-[14px] sm:text-[15px] font-normal hover:bg-[#F00] hover:text-white transition-colors whitespace-nowrap">
                                    Ver detalle
                                </a>
                                <button wire:click="recomprar(<?php echo e($pedido->id); ?>)"
                                        class="inline-flex items-center justify-center w-[138px] h-[44px] px-6 rounded-[4px] bg-[#F00] text-white text-[14px] sm:text-[15px] font-normal hover:bg-[#cc0000] transition-colors cursor-pointer whitespace-nowrap">
                                    Recomprar
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="6">
                            <div class="w-full h-px bg-[#E5E5E5]"></div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-8"><?php echo e($pedidos->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/zona/mis-pedidos.blade.php ENDPATH**/ ?>