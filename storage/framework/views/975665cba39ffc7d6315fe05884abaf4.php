<div>
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($variant === 'hidden'): ?>
    <?php elseif(Auth::guard('cliente')->check()): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($variant === 'outline'): ?>
        <a
            wire:navigate href="<?php echo e(route('cliente.productos')); ?>"
            class="cursor-pointer font-inter text-[16px] font-normal
                   min-w-[150px] px-6 h-[44px] rounded-[8px] border border-white
                   bg-transparent text-white
                   flex justify-center items-center text-center gap-2
                   hover:bg-white hover:text-[#111] transition-colors">
            <span>Zona Cliente</span>
        </a>
        <?php else: ?>
        <a
            wire:navigate href="<?php echo e(route('cliente.productos')); ?>"
            class="text-white cursor-pointer font-inter text-[16px] font-normal
                   min-w-[164px] px-6 h-[44px] rounded-[8px]
                   bg-[#F00]
                   flex justify-center items-center text-center gap-2
                   hover:bg-[#cc0000] transition-colors">
            <span>Zona Cliente</span>
        </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php else: ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($variant === 'outline'): ?>
        <button
            wire:click="openModal"
            class="cursor-pointer font-inter text-[16px] font-normal
                   min-w-[150px] px-6 h-[44px] rounded-[8px] border border-white
                   bg-transparent text-white
                   flex justify-center items-center text-center gap-2
                   hover:bg-white hover:text-[#111] transition-colors">
            <span>Zona cliente</span>
        </button>
        <?php else: ?>
        <button
            wire:click="openModal"
            class="text-white cursor-pointer font-inter text-[16px] font-normal
                   min-w-[164px] px-6 h-[44px] rounded-[8px]
                   bg-[#F00]
                   flex justify-center items-center text-center gap-2
                   hover:bg-[#cc0000] transition-colors">
            <span>Zona Cliente</span>
        </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($open): ?>
    <div
        x-data
        class="fixed inset-0 z-[200] flex items-center justify-center px-4"
        @keydown.escape.window="$wire.closeModal()"
    >
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="closeModal"></div>

        <div class="relative z-10 bg-white rounded-2xl shadow-2xl w-full <?php echo e($mode === 'register' ? 'max-w-[560px]' : 'max-w-[420px]'); ?> max-h-[calc(100vh-2rem)] overflow-hidden flex flex-col">
            <div class="bg-[#F00] px-6 py-5 shrink-0">
                <h2 class="text-white text-[20px] font-semibold"><?php echo e($mode === 'login' ? 'Zona Cliente' : 'Registrarse'); ?></h2>
                <p class="text-white/80 text-[13px] mt-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mode === 'login'): ?>
                        Ingresá con tu usuario o email
                    <?php elseif($mode === 'register'): ?>
                        Completá tus datos para solicitar una cuenta
                    <?php else: ?>
                        Solicitud enviada
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            </div>

            <div class="px-6 py-6 overflow-y-auto">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($mode === 'login'): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($error): ?>
                <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-700 text-[13px]"><?php echo e($error); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="space-y-4">
                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1">Usuario o Email</label>
                        <input
                            type="text"
                            wire:model="username"
                            wire:keydown.enter="login"
                            placeholder="Tu usuario o email"
                            autofocus
                            class="w-full h-[44px] px-4 border border-gray-200 rounded-lg text-[14px] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00]"
                        >
                    </div>

                    <div>
                        <label class="block text-[13px] font-medium text-gray-700 mb-1">Contraseña</label>
                        <input
                            type="password"
                            wire:model="password"
                            wire:keydown.enter="login"
                            placeholder="Tu contraseña"
                            class="w-full h-[44px] px-4 border border-gray-200 rounded-lg text-[14px] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00]"
                        >
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" wire:model="remember" id="remember-me" class="accent-[#F00]">
                        <label for="remember-me" class="text-[13px] text-gray-600">Recordarme</label>
                    </div>

                    <button
                        wire:click="login"
                        wire:loading.attr="disabled"
                        class="w-full h-[44px] rounded-[22px] bg-[#F00] text-white text-[15px] font-semibold
                               hover:bg-[#cc0000] transition-colors cursor-pointer flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="login">Ingresar</span>
                        <span wire:loading wire:target="login">Ingresando...</span>
                    </button>

                    <p class="text-center text-[13px] text-gray-600">
                        ¿No tenés cuenta?
                        <button type="button" wire:click="showRegister" class="font-semibold text-[#F00] hover:text-[#cc0000] hover:underline cursor-pointer">Registrarse</button>
                    </p>
                </div>

                <?php elseif($mode === 'register'): ?>
                <?php
                    $fields = [
                        ['reg_nombre', 'Nombre y apellido / Razón social *', 'text', 'sm:col-span-2'],
                        ['reg_usuario', 'Usuario *', 'text', ''],
                        ['reg_email', 'Email *', 'email', ''],
                        ['reg_cuit', 'CUIT', 'text', ''],
                        ['reg_telefono', 'Teléfono', 'tel', ''],
                        ['reg_domicilio', 'Domicilio', 'text', 'sm:col-span-2'],
                        ['reg_localidad', 'Localidad', 'text', ''],
                        ['reg_provincia', 'Provincia', 'text', ''],
                        ['reg_password', 'Contraseña *', 'password', ''],
                        ['reg_password_confirmation', 'Repetir contraseña *', 'password', ''],
                    ];
                ?>
                <form wire:submit="register" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name, $label, $type, $span]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="<?php echo e($span); ?>">
                        <label for="<?php echo e($name); ?>" class="block text-[13px] font-medium text-gray-700 mb-1"><?php echo e($label); ?></label>
                        <input
                            id="<?php echo e($name); ?>"
                            type="<?php echo e($type); ?>"
                            wire:model="<?php echo e($name); ?>"
                            class="w-full h-[44px] px-4 border rounded-lg text-[14px] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] <?php echo e($errors->has($name) ? 'border-red-400' : 'border-gray-200'); ?>"
                        >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-600 text-[12px] mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <div class="sm:col-span-2 space-y-4 pt-1">
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-full h-[44px] rounded-[22px] bg-[#F00] text-white text-[15px] font-semibold
                                   hover:bg-[#cc0000] transition-colors cursor-pointer flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="register">Registrarse</span>
                            <span wire:loading wire:target="register">Enviando...</span>
                        </button>

                        <p class="text-center text-[13px] text-gray-600">
                            ¿Ya tenés cuenta?
                            <button type="button" wire:click="showLogin" class="font-semibold text-[#F00] hover:text-[#cc0000] hover:underline cursor-pointer">Ingresar</button>
                        </p>
                    </div>
                </form>

                <?php else: ?>
                <div class="text-center space-y-4">
                    <div class="mx-auto w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-[15px] font-semibold text-gray-800">¡Gracias por registrarte!</p>
                    <p class="text-[13px] text-gray-600">Tu cuenta quedó pendiente de aprobación. Te vamos a avisar cuando esté activa para que puedas ingresar.</p>
                    <button
                        type="button"
                        wire:click="showLogin"
                        class="w-full h-[44px] rounded-[22px] bg-[#F00] text-white text-[15px] font-semibold
                               hover:bg-[#cc0000] transition-colors cursor-pointer">
                        Volver al ingreso
                    </button>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <button
                wire:click="closeModal"
                class="absolute top-4 right-4 text-white/70 hover:text-white cursor-pointer"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/auth/login-modal.blade.php ENDPATH**/ ?>