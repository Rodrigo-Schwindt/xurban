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
                <span class="text-black">Lista de precios</span>
            </nav>
        </div>
    </div>

    <div class="max-w-[1224px] mx-auto px-4 lg:px-0 py-12">
        

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($listas->isEmpty()): ?>
        <div class="text-center py-20">
            <svg class="w-14 h-14 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-[#777] text-[16px]">No hay listas de precios disponibles</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto rounded-t-[8px]">
            <table class="w-full border-collapse min-w-[760px]">
                <thead>
                    <tr class="bg-[#202020] h-[52px] text-[14px] sm:text-[16px] text-white">
                        <th class="text-left w-[72px] sm:w-[100px]"></th>
                        <th class="text-left pl-1">Nombre</th>
                        <th class="text-left px-4 whitespace-nowrap">Formato</th>
                        <th class="text-left px-4 whitespace-nowrap">Peso</th>
                        <th class="text-right pr-4 w-[300px]"></th>
                    </tr>
                </thead>

                <tbody class="bg-white">
                    <tr><td colspan="5" class="h-[14px]"></td></tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $listas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lista): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr class="h-[72px]">
                        
                        <td class="pr-18 pb-[10px]">
                            <div class="w-[80px] h-[80px] rounded-[6px] bg-[#F5F5F5] flex items-center justify-center">
                             <svg xmlns="http://www.w3.org/2000/svg" width="43" height="43" viewBox="0 0 43 43" fill="none">
  <path d="M25.0832 3.58334V10.75C25.0832 11.7004 25.4607 12.6118 26.1327 13.2838C26.8047 13.9558 27.7161 14.3333 28.6665 14.3333H35.8332M17.9165 16.125H14.3332M28.6665 23.2917H14.3332M28.6665 30.4583H14.3332M26.8748 3.58334H10.7498C9.79948 3.58334 8.88804 3.96086 8.21604 4.63287C7.54403 5.30488 7.1665 6.21631 7.1665 7.16667V35.8333C7.1665 36.7837 7.54403 37.6951 8.21604 38.3671C8.88804 39.0391 9.79948 39.4167 10.7498 39.4167H32.2498C33.2002 39.4167 34.1116 39.0391 34.7836 38.3671C35.4556 37.6951 35.8332 36.7837 35.8332 35.8333V12.5417L26.8748 3.58334Z" stroke="#FF0000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
                            </div>
                        </td>

                        
                        <td class="pl-1 pr-22 text-black font-inter text-[14px] sm:text-[16px] font-normal">
                            <?php echo e($lista->nombre); ?>

                        </td>

                        
                        <td class="px-4 text-black/70 font-inter text-[14px] sm:text-[16px] whitespace-nowrap">
                            <?php echo e($lista->formato); ?>

                        </td>

                        
                        <td class="px-4 text-black/70 font-inter text-[14px] sm:text-[16px] whitespace-nowrap">
                            <?php echo e($lista->peso); ?>

                        </td>

                        
                        <td class="">
                            <div class="flex items-center justify-end gap-[25px]">
                                <a href="<?php echo e($lista->url); ?>" target="_blank" rel="noopener"
                                   class="inline-flex items-center justify-center w-[138px] h-[44px] px-6 rounded-[4px] border border-[#F00] text-[#F00] text-[14px] sm:text-[15px] font-normal hover:bg-[#F00] hover:text-white transition-colors whitespace-nowrap">
                                    Ver online
                                </a>
                                <button wire:click="descargar(<?php echo e($lista->id); ?>)"
                                        class="inline-flex items-center justify-center w-[138px] h-[44px] px-6 rounded-[4px] bg-[#F00] text-white text-[14px] sm:text-[15px] font-normal hover:bg-[#cc0000] transition-colors cursor-pointer whitespace-nowrap">
                                    Descargar
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="5">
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
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/zona/precios.blade.php ENDPATH**/ ?>