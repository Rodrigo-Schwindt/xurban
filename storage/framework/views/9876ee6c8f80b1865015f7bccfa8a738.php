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
                <span class="text-black">Cuenta corriente</span>
            </nav>
        </div>
    </div>

    <div class="max-w-[1224px] mx-auto px-4 lg:px-0 py-12">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($movimientos->isEmpty()): ?>
        <div class="text-center py-20">
            <svg class="w-14 h-14 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <p class="text-[#777] text-[16px]">No hay movimientos en tu cuenta corriente</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto rounded-t-[8px]">
            <table class="w-full border-collapse min-w-[760px]">
                <thead>
                    <tr class="bg-[#202020] h-[52px] text-[14px] sm:text-[16px] text-white">
                        <th class="text-left w-[72px] sm:w-[100px]"></th>
                        <th class="text-left pl-1">Fecha</th>
                        <th class="text-left px-4 whitespace-nowrap">Nº de pedido</th>
                        <th class="text-left px-4 whitespace-nowrap">Nº de factura</th>
                        <th class="text-left px-4 whitespace-nowrap">Importe</th>
                        <th class="text-right pr-4 w-[180px]"></th>
                    </tr>
                </thead>

                <tbody class="bg-white">
                    <tr><td colspan="6" class="h-[14px]"></td></tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $movimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr class="h-[72px]">
                        
                        <td class="pr-18 pb-[10px]">
                            <div class="w-[80px] h-[80px] rounded-[6px] bg-[#F5F5F5] flex items-center justify-center">
                             <svg xmlns="http://www.w3.org/2000/svg" width="43" height="43" viewBox="0 0 43 43" fill="none">
  <path d="M5.375 16.125C5.375 15.1746 5.75253 14.2632 6.42453 13.5912C7.09654 12.9192 8.00797 12.5417 8.95833 12.5417H34.0417C34.992 12.5417 35.9035 12.9192 36.5755 13.5912C37.2475 14.2632 37.625 15.1746 37.625 16.125M5.375 19.7083H10.75C12.1833 19.7083 13.6167 20.2458 14.5125 21.3208L16.4833 22.9333C19.35 25.8 23.8292 25.8 26.6958 22.9333L28.6667 21.3208C29.5625 20.425 30.9958 19.7083 32.4292 19.7083H37.625M8.95833 5.375H34.0417C36.0207 5.375 37.625 6.97931 37.625 8.95833V34.0417C37.625 36.0207 36.0207 37.625 34.0417 37.625H8.95833C6.97931 37.625 5.375 36.0207 5.375 34.0417V8.95833C5.375 6.97931 6.97931 5.375 8.95833 5.375Z" stroke="#FF0000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
                            </div>
                        </td>

                        
                        <td class="pl-1 text-black font-inter text-[14px] sm:text-[16px] font-normal whitespace-nowrap">
                            <?php echo e($mov->fecha?->format('d/m/Y')); ?>

                        </td>

                        
                        <td class="px-4 text-black/70 font-inter text-[14px] sm:text-[16px] whitespace-nowrap">
                            <?php echo e($mov->numero_pedido ?: '—'); ?>

                        </td>

                        
                        <td class="px-4 text-black/70 font-inter text-[14px] sm:text-[16px] whitespace-nowrap">
                            <?php echo e($mov->numero_factura ?: '—'); ?>

                        </td>

                        
                        <td class="px-4 text-black font-inter text-[14px] sm:text-[16px] whitespace-nowrap">
                            $ <?php echo e(number_format($mov->importe, 2, ',', '.')); ?>

                        </td>

                        
                        <td class="">
                            <div class="flex items-center justify-end pr-4">
                                <button wire:click="descargar(<?php echo e($mov->id); ?>)"
                                        class="inline-flex items-center justify-center w-[138px] h-[44px] px-6 rounded-[4px] bg-[#F00] text-white text-[14px] sm:text-[15px] font-normal hover:bg-[#cc0000] transition-colors cursor-pointer whitespace-nowrap">
                                    Descargar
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
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/zona/cuenta-corriente.blade.php ENDPATH**/ ?>