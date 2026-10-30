<?php
    $contactData = $contactData ?? \App\Models\Contact::first();
    $logoHeader = $contactData?->icono_1 ? Storage::url($contactData->icono_1) : asset('img/brand/logo-header.png');

    $navCategories = \App\Models\ProductCategory::visible()
        ->roots()
        ->ordered()
        ->with(['children' => fn ($q) => $q->visible()])
        ->get();

    $topLinks = [
        ['label' => 'Experiencia de usuario', 'href' => url('/experiencia-de-usuario'), 'active' => 'experiencia-de-usuario'],
        ['label' => 'Donde comprar',          'href' => url('/donde-comprar'),          'active' => 'donde-comprar'],
        ['label' => 'RES 18/25',              'href' => url('/res-18-25'),              'active' => 'res-18-25'],
        ['label' => 'Calidad',                'href' => url('/calidad'),                'active' => 'calidad'],
        ['label' => 'Blog',                   'href' => route('novedades.public'),      'active' => 'novedades*'],
        ['label' => 'Nosotros',               'href' => route('nosotros'),              'active' => 'nosotros'],
        ['label' => 'Contacto',               'href' => route('contacto'),              'active' => 'contacto'],
    ];

    $isCliente = Auth::guard('cliente')->check();
?>

<header x-data="{ open: false, mega: null, search: false }"
        @keydown.escape.window="open = false; mega = null; search = false"
        class="sticky top-[env(safe-area-inset-top,0px)] z-50 bg-white shadow-[0_4px_15px_rgba(0,0,0,0.1)]">

    
    <div class="max-w-[1224px] mx-auto px-4 xl:px-0 h-[72px] lg:h-[100px] flex items-center justify-between gap-6">
        <a wire:navigate href="<?php echo e(route('home')); ?>" class="shrink-0">
            <img src="<?php echo e($logoHeader); ?>" alt="X-Urban" class="h-[44px] lg:h-[72px] w-auto object-contain">
        </a>

        <nav class="hidden lg:flex items-center gap-[18px] xl:gap-[22px] text-[15px] xl:text-[16px] text-black">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $topLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a wire:navigate href="<?php echo e($link['href']); ?>"
                   class="whitespace-nowrap hover:text-xu-blue transition-colors <?php echo e(request()->is($link['active']) ? 'font-bold text-xu-blue' : ''); ?>">
                    <?php echo e($link['label']); ?>

                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCliente): ?>
                <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>" class="flex items-center gap-1.5 whitespace-nowrap hover:text-xu-blue">
                    <img src="<?php echo e(asset('img/icons/lock.svg')); ?>" alt="" width="13" height="18">
                    <?php echo e(\Illuminate\Support\Str::of(Auth::guard('cliente')->user()->nombre)->words(1, '')); ?>

                </a>
            <?php else: ?>
                <button type="button" @click="Livewire.dispatch('open-login')" class="flex items-center gap-1.5 whitespace-nowrap hover:text-xu-blue">
                    <img src="<?php echo e(asset('img/icons/lock.svg')); ?>" alt="" width="13" height="18">
                    Distribuidores
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>

        <button @click="open = true" class="lg:hidden flex flex-col justify-center items-end gap-[6px] w-[38px] h-[38px]" aria-label="Abrir menú">
            <span class="block w-8 h-[3px] bg-xu-blue rounded"></span>
            <span class="block w-6 h-[3px] bg-xu-blue rounded"></span>
            <span class="block w-8 h-[3px] bg-xu-blue rounded"></span>
        </button>
    </div>

    
    <div class="hidden lg:block bg-xu-gradient relative" @mouseleave="mega = null">
        <div class="max-w-[1224px] mx-auto px-4 xl:px-0 h-[50px] flex items-center justify-end gap-[18px] text-white text-[17px] xl:text-[18px]">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a wire:navigate href="<?php echo e(route('productos.public', ['category' => $cat->id])); ?>"
                   @mouseenter="mega = <?php echo e($cat->children->isNotEmpty() ? $cat->id : 'null'); ?>"
                   class="whitespace-nowrap h-full flex items-center border-b-2 border-transparent transition-colors"
                   :class="mega === <?php echo e($cat->id); ?> && '!border-white'">
                    <?php echo e($cat->title); ?>

                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            <div class="flex items-center gap-[22px] ml-2" @mouseenter="mega = null">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCliente): ?>
                    <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>" title="Zona privada">
                        <img src="<?php echo e(asset('img/icons/user.svg')); ?>" alt="" width="13" height="18">
                    </a>
                    <a wire:navigate href="<?php echo e(route('cliente.carrito')); ?>" title="Carrito">
                        <img src="<?php echo e(asset('img/icons/cart.svg')); ?>" alt="" width="18" height="18">
                    </a>
                <?php else: ?>
                    <button type="button" @click="Livewire.dispatch('open-login')" title="Ingresar">
                        <img src="<?php echo e(asset('img/icons/user.svg')); ?>" alt="" width="13" height="18">
                    </button>
                    <button type="button" @click="Livewire.dispatch('open-login')" title="Carrito">
                        <img src="<?php echo e(asset('img/icons/cart.svg')); ?>" alt="" width="18" height="18">
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <span class="block w-px h-[32px] bg-white/70"></span>
                <button type="button" @click="search = !search; $nextTick(() => $refs.q?.focus())" title="Buscar">
                    <img src="<?php echo e(asset('img/icons/search.svg')); ?>" alt="" width="18" height="18">
                </button>
            </div>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cat->children->isNotEmpty()): ?>
                <div x-show="mega === <?php echo e($cat->id); ?>" x-cloak x-transition.opacity.duration.150ms
                     class="absolute left-0 right-0 top-full bg-white border-b border-xu-line shadow-[0_8px_15px_rgba(0,0,0,0.08)]">
                    <div class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-4 pb-[14px]">
                        <div class="flex flex-wrap gap-x-[41px] gap-y-4 justify-center">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $cat->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <a wire:navigate href="<?php echo e(route('productos.public', ['category' => $sub->id])); ?>"
                                   class="group w-max max-w-[165px] min-w-[108px] flex flex-col items-center text-center text-[16px] leading-[19px] text-black">
                                    <span class="size-[108px] flex items-center justify-center">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sub->image): ?>
                                            <img src="<?php echo e(Storage::url($sub->image)); ?>" alt="" class="size-full object-cover group-hover:scale-105 transition-transform">
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </span>
                                    <span class="mt-[7px] group-hover:text-xu-blue"><?php echo e($sub->title); ?></span>
                                </a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

        
        <div x-show="search" x-cloak x-transition.opacity.duration.150ms @click.outside="search = false"
             class="absolute left-0 right-0 top-full bg-white border-b border-xu-line shadow-[0_8px_15px_rgba(0,0,0,0.08)]">
            <form action="<?php echo e(route('productos.public')); ?>" method="GET" class="max-w-[1224px] mx-auto px-4 xl:px-0 py-4 flex gap-3">
                <input x-ref="q" type="search" name="search" placeholder="Buscar productos…"
                       class="flex-1 h-[44px] border border-xu-line rounded px-4 text-[16px] focus:outline-none focus:border-xu-blue">
                <button class="h-[44px] px-6 rounded bg-xu-blue text-white text-[16px] hover:bg-xu-deep transition-colors">Buscar</button>
            </form>
        </div>
    </div>

    
    <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 bg-black/60 z-[98] lg:hidden"></div>
    <aside x-show="open" x-cloak
           x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
           class="fixed top-0 right-0 h-full w-[85%] max-w-[380px] bg-white z-[99] shadow-2xl overflow-y-auto lg:hidden">
        <div class="bg-xu-gradient px-6 py-6 flex justify-between items-center">
            <span class="text-white text-[22px] font-bold">Menú</span>
            <button @click="open = false" class="text-white p-2" aria-label="Cerrar menú">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form action="<?php echo e(route('productos.public')); ?>" method="GET" class="px-6 pt-5">
            <input type="search" name="search" placeholder="Buscar productos…"
                   class="w-full h-[42px] border border-xu-line rounded px-4 text-[15px] focus:outline-none focus:border-xu-blue">
        </form>

        <nav class="px-6 py-4">
            <p class="text-[12px] font-bold uppercase tracking-wide text-xu-text mb-2">Productos</p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a wire:navigate href="<?php echo e(route('productos.public', ['category' => $cat->id])); ?>" @click="open = false"
                   class="block py-2.5 border-b border-xu-line text-[16px] text-black"><?php echo e($cat->title); ?></a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            <p class="text-[12px] font-bold uppercase tracking-wide text-xu-text mt-6 mb-2">Empresa</p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $topLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a wire:navigate href="<?php echo e($link['href']); ?>" @click="open = false"
                   class="block py-2.5 border-b border-xu-line text-[16px] <?php echo e(request()->is($link['active']) ? 'font-bold text-xu-blue' : 'text-black'); ?>">
                    <?php echo e($link['label']); ?>

                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            <div class="mt-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isCliente): ?>
                    <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>" class="flex justify-center items-center h-[44px] rounded bg-xu-blue text-white text-[16px]">Zona privada</a>
                <?php else: ?>
                    <button type="button" @click="open = false; Livewire.dispatch('open-login')" class="w-full flex justify-center items-center gap-2 h-[44px] rounded bg-xu-blue text-white text-[16px]">
                        Distribuidores
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </nav>
    </aside>
</header>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/partials/public/header.blade.php ENDPATH**/ ?>