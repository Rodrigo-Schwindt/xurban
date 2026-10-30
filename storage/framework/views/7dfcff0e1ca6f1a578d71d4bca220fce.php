<section class="bg-white w-full pt-[72px] pb-[72px]"
    x-data="{ show: false }"
    x-intersect.once.threshold.0.1="show = true">

    <div class="max-w-[1224px] mx-auto px-6 lg:px-0">

        
        <div class="flex items-center justify-between mb-[32px] transition-all duration-700 ease-out"
             :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">

            <h2 class="text-[#111] text-[32px] font-bold leading-[120%]">
                Novedades
            </h2>

            <a wire:navigate href="<?php echo e(route('novedades.public')); ?>"
               class="inline-flex h-[44px] px-[24px] justify-center items-center text-[#F00] text-[15px] font-normal leading-[150%] transition-colors duration-300 hover:bg-[#F00] hover:text-white"
               style="border:1.5px solid #F00; border-radius:4px;">
                Ver más
            </a>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($destacadas->count() > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 transition-all duration-700 delay-200 ease-out"
             :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $destacadas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <a href="/novedades/<?php echo e($nov->id); ?>"
               class="block bg-white border border-[#e5e5e5] overflow-hidden cursor-pointer group no-underline"
               style="border-radius:0;">

                
                <div class="w-full overflow-hidden" style="height:260px;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($nov->image): ?>
                    <img src="<?php echo e(Storage::url($nov->image)); ?>"
                         alt="<?php echo e($nov->title); ?>"
                         loading="lazy"
                         class="w-full h-full object-cover transition duration-300 group-hover:scale-105">
                    <?php else: ?>
                    <div class="w-full h-full bg-slate-100 flex items-center justify-center">
                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="flex flex-col px-4 pt-4 pb-4" style="min-height:220px;">

                    <p class="text-[#F00] text-[14px] font-bold leading-[22px] mb-[10px] uppercase tracking-wide">
                        <?php echo e(html_entity_decode($nov->novcategories->first()->title ?? 'Novedad')); ?>

                    </p>

                    <h3 class="text-[#111] group-hover:text-[#F00] text-[24px] font-semibold leading-[120%] mb-[12px] line-clamp-2 transition-colors duration-200">
                        <?php echo e(html_entity_decode($nov->title)); ?>

                    </h3>

                    <p class="text-[#74716A] text-[16px] font-normal leading-[170%] line-clamp-3">
                        <?php echo e(html_entity_decode(preg_replace('/(&nbsp;)+$/', '', strip_tags($nov->description)))); ?>

                    </p>

                    <div class="flex items-center justify-between mt-auto pt-[16px] text-[14px] text-[#aaa] group-hover:text-[#F00] transition-colors duration-200">
                        <span>Leer más</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" class="transition-transform duration-300 group-hover:translate-x-1">
                            <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
            </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        </div>
        <?php else: ?>
        <p class="text-gray-400 text-center py-12">No hay novedades destacadas disponibles.</p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
</section>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/novedades/destacadas.blade.php ENDPATH**/ ?>