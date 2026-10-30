<?php
    $contactData = $contactData ?? \App\Models\Contact::first();
    $logoHeader = $contactData?->icono_1 ? Storage::url($contactData->icono_1) : asset('img/brand/logo-header.png');
    $cliente = Auth::guard('cliente')->user();
    $nombreCorto = $cliente ? \Illuminate\Support\Str::of($cliente->nombre)->squish()->explode(' ')->pipe(
        fn ($p) => $p->first() . ($p->count() > 1 ? ' ' . mb_substr($p->last(), 0, 1) . '.' : '')
    ) : '';

    $topLinks = [
        ['label' => 'Certificados de calidad', 'href' => url('/zona-privada/certificados'), 'active' => 'zona-privada/certificados*'],
        ['label' => 'Cuenta corriente',        'href' => route('cliente.cuenta-corriente'),  'active' => 'zona-privada/cuenta-corriente*'],
        ['label' => 'Info de pagos',           'href' => route('cliente.info-pagos'),        'active' => 'zona-privada/info-pagos*'],
        ['label' => 'Descargas',               'href' => url('/zona-privada/descargas'),     'active' => 'zona-privada/descargas*'],
        ['label' => 'Lista de precios',        'href' => route('cliente.precios'),           'active' => 'zona-privada/precios*'],
    ];
    $bottomLinks = [
        ['label' => 'Productos',   'href' => route('cliente.productos'), 'active' => 'zona-privada/productos*'],
        ['label' => 'Carrito',     'href' => route('cliente.carrito'),   'active' => 'zona-privada/carrito*'],
        ['label' => 'Mis pedidos', 'href' => route('cliente.pedidos'),   'active' => 'zona-privada/pedidos*'],
    ];
?>

<header x-data="{ open: false }" @keydown.escape.window="open = false"
        class="sticky top-[env(safe-area-inset-top,0px)] z-50 bg-white shadow-[0_4px_15px_rgba(0,0,0,0.1)]">

    <div class="max-w-[1224px] mx-auto px-4 xl:px-0 h-[72px] lg:h-[100px] flex items-center justify-between gap-6">
        <a wire:navigate href="<?php echo e(route('home')); ?>" class="shrink-0" title="Ir al sitio">
            <img src="<?php echo e($logoHeader); ?>" alt="X-Urban" class="h-[44px] lg:h-[72px] w-auto object-contain">
        </a>

        <nav class="hidden lg:flex items-center gap-[18px] xl:gap-[22px] text-[15px] xl:text-[16px] text-black">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $topLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a wire:navigate href="<?php echo e($link['href']); ?>"
                   class="whitespace-nowrap hover:text-xu-blue transition-colors <?php echo e(request()->is($link['active']) ? 'font-bold text-xu-blue' : ''); ?>">
                    <?php echo e($link['label']); ?>

                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            
            <div x-data="{ menu: false }" @click.outside="menu = false" class="relative">
                <button type="button" @click="menu = !menu" class="flex items-center gap-1.5 whitespace-nowrap hover:text-xu-blue cursor-pointer">
                    <img src="<?php echo e(asset('img/icons/lock.svg')); ?>" alt="" width="13" height="18">
                    <?php echo e($nombreCorto); ?>

                </button>
                <div x-show="menu" x-cloak x-transition.origin.top.right
                     class="absolute right-0 mt-3 w-[220px] bg-white rounded-lg shadow-xl border border-xu-line py-2 z-50">
                    <div class="px-4 py-2 border-b border-xu-line">
                        <p class="text-[14px] font-medium text-black"><?php echo e($cliente?->nombre); ?></p>
                        <p class="text-[12px] text-xu-text break-all"><?php echo e($cliente?->email); ?></p>
                    </div>
                    <button type="button" @click="menu = false; $dispatch('open-editar-datos')"
                            class="w-full text-left px-4 py-2.5 text-[14px] text-black hover:bg-slate-50 cursor-pointer">Mis datos</button>
                    <form method="POST" action="<?php echo e(route('cliente.logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full text-left px-4 py-2.5 text-[14px] text-red-600 hover:bg-red-50 border-t border-xu-line cursor-pointer">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </nav>

        <button @click="open = true" class="lg:hidden flex flex-col justify-center items-end gap-[6px] w-[38px] h-[38px]" aria-label="Abrir menú">
            <span class="block w-8 h-[3px] bg-xu-blue rounded"></span>
            <span class="block w-6 h-[3px] bg-xu-blue rounded"></span>
            <span class="block w-8 h-[3px] bg-xu-blue rounded"></span>
        </button>
    </div>

    <div class="hidden lg:block bg-xu-gradient">
        <div class="max-w-[1224px] mx-auto px-4 xl:px-0 h-[50px] flex items-center justify-end gap-[18px] text-white text-[17px] xl:text-[18px]">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $bottomLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a wire:navigate href="<?php echo e($link['href']); ?>"
                   class="whitespace-nowrap h-full flex items-center border-b-2 <?php echo e(request()->is($link['active']) ? 'border-white' : 'border-transparent hover:border-white/50'); ?>">
                    <?php echo e($link['label']); ?>

                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>

    
    <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 bg-black/60 z-[98] lg:hidden"></div>
    <aside x-show="open" x-cloak
           x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
           class="fixed top-0 right-0 h-full w-[85%] max-w-[380px] bg-white z-[99] shadow-2xl overflow-y-auto lg:hidden">
        <div class="bg-xu-gradient px-6 py-6 flex justify-between items-center">
            <div>
                <span class="block text-white text-[20px] font-bold">Zona privada</span>
                <span class="block text-white/80 text-[14px]"><?php echo e($cliente?->nombre); ?></span>
            </div>
            <button @click="open = false" class="text-white p-2" aria-label="Cerrar menú">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <nav class="px-6 py-4">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = array_merge($bottomLinks, $topLinks); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a wire:navigate href="<?php echo e($link['href']); ?>" @click="open = false"
                   class="block py-2.5 border-b border-xu-line text-[16px] <?php echo e(request()->is($link['active']) ? 'font-bold text-xu-blue' : 'text-black'); ?>">
                    <?php echo e($link['label']); ?>

                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <button type="button" @click="open = false; $dispatch('open-editar-datos')" class="block w-full text-left py-2.5 border-b border-xu-line text-[16px] text-black">Mis datos</button>
            <a wire:navigate href="<?php echo e(route('home')); ?>" class="block py-2.5 border-b border-xu-line text-[16px] text-black">Volver al sitio</a>
            <form method="POST" action="<?php echo e(route('cliente.logout')); ?>" class="mt-6">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full h-[44px] rounded border border-red-200 text-red-600 text-[16px]">Cerrar sesión</button>
            </form>
        </nav>
    </aside>
</header>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/partials/zona/header.blade.php ENDPATH**/ ?>