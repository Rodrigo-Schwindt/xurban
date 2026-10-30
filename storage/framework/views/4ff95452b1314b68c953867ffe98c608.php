<?php use Carbon\Carbon; ?>

<div x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)"
     x-show="show"
     x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100">

    
    <div class="relative w-full overflow-hidden" style="height:350px;">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($banner && $banner->image_banner): ?>
        <img src="<?php echo e(asset('storage/' . $banner->image_banner)); ?>"
             alt="Novedades"
             class="absolute inset-0 w-full h-full object-cover object-center">
        <?php else: ?>
        <div class="absolute inset-0 bg-[#2a2a2a]"></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="absolute inset-0" style="background:linear-gradient(to bottom, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.45) 100%);"></div>

        <div class="relative h-full max-w-[1224px] mx-auto px-6 lg:px-0 flex flex-col justify-between">
            <nav class="flex items-center gap-1 text-[13px] text-white/70" style="padding-top:124px;">
                <a wire:navigate href="/" class="hover:text-white transition-colors">Inicio</a>
                <span class="mx-1">/</span>
                <span class="text-white/90">Novedades</span>
            </nav>
            <h1 class="text-white text-[40px] font-bold leading-[120%] pb-[86px]">Novedades</h1>
        </div>
    </div>

    
    <section class="bg-white py-[72px]">
        <div class="max-w-[1224px] mx-auto px-6 lg:px-0">

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($novedades->count() > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[24px]">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $novedades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="/novedades/<?php echo e($item->id); ?>"
                   class="block bg-white border border-[#e5e5e5] overflow-hidden cursor-pointer group no-underline">

                    
                    <div class="w-full overflow-hidden" style="height:260px;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->image): ?>
                        <img src="<?php echo e(Storage::url($item->image)); ?>"
                             alt="<?php echo e($item->title); ?>"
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
                            <?php echo e(html_entity_decode($item->novcategories->first()->title ?? 'Novedad')); ?>

                        </p>

                        <h3 class="text-[#111] group-hover:text-[#F00] text-[24px] font-semibold leading-[120%] mb-[12px] line-clamp-2 transition-colors duration-200">
                            <?php echo e(html_entity_decode($item->title)); ?>

                        </h3>

                        <p class="text-[#74716A] text-[16px] font-normal leading-[170%] line-clamp-3">
                            <?php echo e(html_entity_decode(preg_replace('/(&nbsp;)+$/', '', strip_tags($item->description)))); ?>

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

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($novedades->hasPages()): ?>
            <div class="mt-[48px] flex justify-center" x-on:novedades-scroll.window="window.scrollTo({top: 0, behavior:'smooth'})">
                <?php echo e($novedades->links()); ?>

            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php else: ?>
            <p class="text-gray-400 text-center py-16">No hay novedades disponibles.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>
    </section>

</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/vistas/novedades/novedades-public.blade.php ENDPATH**/ ?>