<footer id="site-footer" class="bg-xu-gradient relative text-white flex flex-col">

    <div
        x-data="{ show: false, title: '', message: '', type: 'success', timer: null }"
        x-on:toast.window="
            title = $event.detail.title ?? ($event.detail.type === 'success' ? 'Listo' : 'Atencion');
            message = $event.detail.message;
            type = $event.detail.type ?? 'success';
            show = true;
            clearTimeout(timer);
            timer = setTimeout(() => show = false, 4200);
        "
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-[0.98]"
        class="fixed top-5 right-5 z-[9999] w-[calc(100vw-2.5rem)] max-w-[380px] rounded-2xl border bg-white/95 shadow-[0_18px_50px_rgba(0,0,0,0.18)] backdrop-blur-md overflow-hidden"
        :class="type === 'success' ? 'border-xu-blue/30' : 'border-red-300'"
    >
        <div class="flex items-start gap-3 p-4">
            <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-full"
                 :class="type === 'success' ? 'bg-xu-blue/10 text-xu-blue' : 'bg-red-100 text-red-600'">
                <svg x-show="type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <svg x-show="type !== 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M4.93 19h14.14c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.2 16c-.77 1.33.19 3 1.73 3z" />
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-[14px] font-semibold text-[#222]" x-text="title"></p>
                <p class="text-[13px] text-[#585858] mt-0.5" x-text="message"></p>
            </div>
            <button type="button" class="text-[#777] hover:text-[#111] cursor-pointer" @click="show=false" aria-label="Cerrar toast">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="h-[3px] w-full"
             :class="type === 'success' ? 'bg-xu-blue/20' : 'bg-red-100'">
            <div class="h-full animate-toast-progress"
                 :class="type === 'success' ? 'bg-gradient-to-r from-xu-dark to-xu-blue' : 'bg-red-500'"></div>
        </div>
    </div>

    <?php
        $c = $contactData;
        $logoFooter = $c?->icono_2 ? Storage::url($c->icono_2) : asset('img/brand/logo-footer.png');
        $wsspNumero = $c?->wssp ? preg_replace('/[^0-9]/', '', $c->wssp) : null;
        $socials = [
            ['url' => $c?->insta,    'label' => 'Instagram'],
            ['url' => $c?->facebook, 'label' => 'Facebook'],
            ['url' => $c?->youtube,  'label' => 'YouTube'],
            ['url' => $c?->linkedin, 'label' => 'LinkedIn'],
        ];
        $footerCategories = \App\Models\ProductCategory::visible()->roots()->ordered()->get();
    ?>

    <div class="max-w-[1224px] w-full mx-auto px-4 xl:px-0 pt-[55px] pb-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto_1fr] gap-10 lg:gap-x-[46px]">
        
        <div class="flex flex-col items-center sm:items-start">
            <a wire:navigate href="<?php echo e(route('home')); ?>">
                <img src="<?php echo e($logoFooter); ?>" alt="X-Urban, su decisión más segura" class="w-[241px] h-auto object-contain">
            </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasSocialMedia): ?>
                
                <div class="relative mt-[25px] sm:ml-[32px] w-[120px] h-[22px]">
                    <img src="<?php echo e(asset('img/icons/social-footer.svg')); ?>" alt="" width="120" height="22">
                    <div class="absolute inset-0 grid grid-cols-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $socials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($s['url']): ?>
                                <a href="<?php echo e($s['url']); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($s['label']); ?>" class="block hover:bg-white/10 rounded"></a>
                            <?php else: ?>
                                <span></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <nav class="flex flex-col gap-[23px] text-[16px] items-center sm:items-start">
            <a wire:navigate href="<?php echo e(route('nosotros')); ?>" class="hover:opacity-70">Nosotros</a>
            <a wire:navigate href="<?php echo e(url('/donde-comprar')); ?>" class="hover:opacity-70">Distribuidores</a>
            <a wire:navigate href="<?php echo e(url('/calidad')); ?>" class="hover:opacity-70">Certificaciones</a>
            <a wire:navigate href="<?php echo e(route('novedades.public')); ?>" class="hover:opacity-70">Blog</a>
            <a wire:navigate href="<?php echo e(route('contacto')); ?>" class="hover:opacity-70">Contacto</a>
        </nav>

        
        <nav class="flex flex-col gap-[23px] text-[16px] items-center sm:items-start">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $footerCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a wire:navigate href="<?php echo e(route('productos.public', ['category' => $cat->id])); ?>" class="hover:opacity-70"><?php echo e($cat->title); ?></a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::guard('cliente')->check()): ?>
                <a wire:navigate href="<?php echo e(route('cliente.productos')); ?>" class="hover:opacity-70">Zona privada</a>
            <?php else: ?>
                <button type="button" @click="Livewire.dispatch('open-login')" class="text-left hover:opacity-70 cursor-pointer">Zona privada</button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>

        
        <div class="lg:justify-self-end lg:w-[258px]">
            <p class="text-[20px] mb-[22px]">Información de Contacto</p>
            <ul class="flex flex-col gap-[17px] text-[16px]">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c?->direction_adm): ?>
                    <li class="flex gap-[10px] items-start">
                        <img src="<?php echo e(asset('img/icons/pin.svg')); ?>" alt="" class="w-[18px] h-[18px] mt-[2px] shrink-0">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c->maps_adm): ?>
                            <a href="<?php echo e($c->maps_adm); ?>" target="_blank" rel="noopener" class="hover:opacity-70 tracking-[-0.16px]"><?php echo e($c->direction_adm); ?></a>
                        <?php else: ?>
                            <span class="tracking-[-0.16px]"><?php echo e($c->direction_adm); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c?->mail_adm): ?>
                    <li class="flex gap-[10px] items-center">
                        <img src="<?php echo e(asset('img/icons/mail.svg')); ?>" alt="" class="w-[18px] h-[16px] shrink-0">
                        <a href="mailto:<?php echo e($c->mail_adm); ?>" class="hover:opacity-70 break-all"><?php echo e($c->mail_adm); ?></a>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c?->phone_amd): ?>
                    <li class="flex gap-[10px] items-center">
                        <img src="<?php echo e(asset('img/icons/phone.svg')); ?>" alt="" class="w-[18px] h-[18px] shrink-0">
                        <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $c->phone_amd)); ?>" class="hover:opacity-70"><?php echo e($c->phone_amd); ?></a>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($wsspNumero): ?>
                    <li class="flex gap-[10px] items-center">
                        <img src="<?php echo e(asset('img/icons/whatsapp-line.svg')); ?>" alt="" class="w-[20px] h-[20px] shrink-0">
                        <a href="https://wa.me/<?php echo e($wsspNumero); ?>" target="_blank" rel="noopener" class="hover:opacity-70"><?php echo e($c->wssp); ?></a>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c?->horario): ?>
                    <li class="flex gap-[10px] items-center">
                        <img src="<?php echo e(asset('img/icons/clock.svg')); ?>" alt="" class="w-[20px] h-[20px] shrink-0">
                        <span><?php echo e($c->horario); ?></span>
                    </li>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </ul>

            <form wire:submit.prevent="subscribe" class="mt-7">
                <label for="footer-newsletter" class="block text-[14px] opacity-80 mb-2">Suscribite a nuestras novedades</label>
                <div class="flex h-[40px] rounded overflow-hidden border border-white/40 focus-within:border-white">
                    <input id="footer-newsletter" type="email" wire:model="newsletterEmail" placeholder="Tu email"
                           class="flex-1 min-w-0 bg-transparent px-3 text-[14px] text-white placeholder-white/60 focus:outline-none">
                    <button type="submit" class="px-4 bg-white text-xu-dark text-[14px] font-medium hover:bg-white/90 cursor-pointer" wire:loading.attr="disabled">Enviar</button>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['newsletterEmail'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[12px] text-red-300 mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </form>
        </div>
    </div>

    
    <div class="bg-black/10">
        <div class="max-w-[1224px] mx-auto px-4 xl:px-0 py-[22px] flex flex-col sm:flex-row gap-2 justify-between items-center text-[14px] opacity-80">
            <p>© Copyright <?php echo e(date('Y')); ?> X Urban. Todos los derechos reservados</p>
            <span>by Osole</span>
        </div>
    </div>
</footer>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/footer.blade.php ENDPATH**/ ?>