<div class="w-full overflow-hidden">

    
    <div class="relative w-full overflow-hidden" style="height:350px;">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($nosotros?->image_banner): ?>
        <img src="<?php echo e(Storage::url($nosotros->image_banner)); ?>"
             alt="Nosotros"
             class="absolute inset-0 w-full h-full object-cover object-center">
        <?php else: ?>
        <div class="absolute inset-0 bg-[#2a2a2a]"></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="absolute inset-0" style="background:linear-gradient(to bottom, rgba(0,0,0,0.55) 0%, rgba(0,0,0,0.45) 100%);"></div>

        <div class="relative h-full max-w-[1224px] mx-auto px-6 lg:px-0 flex flex-col justify-between">
            <nav class="flex items-center gap-1 text-[13px] text-white/70" style="padding-top:124px;">
                <a wire:navigate href="/" class="hover:text-white transition-colors">Inicio</a>
                <span class="mx-1">/</span>
                <span class="text-white/90">Nosotros</span>
            </nav>
            <h1 class="text-white text-[40px] font-bold leading-[120%] pb-[86px]">Nosotros</h1>
        </div>
    </div>

    
    <section class="py-[72px] max-w-[1224px] mx-auto px-6 lg:px-0">
        <div class="grid grid-cols-1 min-[1000px]:grid-cols-2 gap-[48px] items-start">

            <div class="w-full overflow-hidden" style="height:600px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($nosotros?->image): ?>
                <img src="<?php echo e(Storage::url($nosotros->image)); ?>"
                     alt="<?php echo e($nosotros->title ?? 'Nosotros'); ?>"
                     class="w-full h-full object-cover">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="flex flex-col justify-center">
                <h2 class="text-[#111] text-[32px] font-semibold leading-[120%] mb-[28px]">
                    <?php echo e(html_entity_decode($nosotros->title ?? '¿Quienes somos?')); ?>

                </h2>
                <div class="text-[#202020] text-[16px] nosotros-desc max-w-[530px]">
                    <?php echo str_replace('&nbsp;', ' ', $nosotros->description ?? ''); ?>

                </div>
            </div>

        </div>
    </section>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($nosotros?->title_1 || $nosotros?->title_2 || $nosotros?->title_3): ?>
    <section class="bg-[#f8f8f8] py-[72px]"
             x-data="{ shown: false }"
             x-intersect.once.threshold.0.1="shown = true">

        <div class="max-w-[1224px] mx-auto px-6 lg:px-0">
            <h2 class="text-[#111] text-[28px] font-bold leading-[120%] mb-[40px]">
                ¿Por qué elegirnos?
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-[24px]">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                    ['title' => $nosotros->title_1, 'desc' => $nosotros->description_1, 'img' => $nosotros->image_1],
                    ['title' => $nosotros->title_2, 'desc' => $nosotros->description_2, 'img' => $nosotros->image_2],
                    ['title' => $nosotros->title_3, 'desc' => $nosotros->description_3, 'img' => $nosotros->image_3],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($card['title']): ?>
                <div class="bg-white border border-[#e5e5e5] min-h-[392px] px-[24px] pt-[58px] pb-[12px] flex flex-col transition-all duration-700 ease-out"
                     :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                     :style="'transition-delay: <?php echo e($i * 100); ?>ms'">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($card['img']): ?>
                    <div class="w-[56px] h-[56px] mb-[35px]">
                        <img src="<?php echo e(asset('storage/' . $card['img'])); ?>"
                             alt="<?php echo e($card['title']); ?>"
                             class="w-full h-full object-contain">
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <h3 class="text-[#111] text-[24px] font-semibold leading-[120%] mb-[21px]">
                        <?php echo e(html_entity_decode($card['title'])); ?>

                    </h3>

                    <div class="text-[#2A2A2A] text-[14px] font-normal leading-[150%]">
                        <?php echo str_replace('&nbsp;', ' ', $card['desc'] ?? ''); ?>

                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            </div>
        </div>
    </section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <style>
        .nosotros-desc p { margin-bottom: 1rem; display: block; }
    </style>

</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/vistas/nosotros/nosotros.blade.php ENDPATH**/ ?>