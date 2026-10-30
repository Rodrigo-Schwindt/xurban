<div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($open): ?>
    <div
        class="fixed inset-0 z-[200] flex items-center justify-center px-4"
        @keydown.escape.window="$wire.closeModal()"
    >
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="closeModal"></div>

        <div class="relative z-10 bg-white rounded-2xl shadow-2xl w-full max-w-[480px] max-h-[90vh] overflow-y-auto">
            <div class="bg-[#F00] px-6 py-5 sticky top-0">
                <h2 class="text-white text-[20px] font-semibold">Mis datos</h2>
                <p class="text-white/80 text-[13px] mt-1">Actualizá tu información personal</p>
            </div>

            <div class="px-6 py-6 space-y-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($successMessage): ?>
                <div class="p-3 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-green-700 text-[13px]"><?php echo e($successMessage); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage): ?>
                <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-700 text-[13px]"><?php echo e($errorMessage); ?></p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [['nombre','Nombre completo','text','Tu nombre'],['email','Email','email','Tu email'],['telefono','Teléfono','text','Tu teléfono'],['domicilio','Domicilio','text','Tu domicilio'],['localidad','Localidad','text','Tu localidad'],['provincia','Provincia','text','Tu provincia']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$field,$label,$type,$placeholder]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div>
                    <label class="block text-[13px] font-medium text-gray-700 mb-1"><?php echo e($label); ?></label>
                    <input
                        type="<?php echo e($type); ?>"
                        wire:model="<?php echo e($field); ?>"
                        placeholder="<?php echo e($placeholder); ?>"
                        class="w-full h-[44px] px-4 border border-gray-200 rounded-lg text-[14px] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00]"
                    >
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = [$field];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-red-600 text-[12px]"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                <div class="border-t border-gray-100 pt-4">
                    <p class="text-[13px] text-gray-500 mb-3">Cambiar contraseña (dejar vacío para no cambiarla)</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1">Nueva contraseña</label>
                            <input type="password" wire:model="password" placeholder="Mínimo 8 caracteres"
                                class="w-full h-[44px] px-4 border border-gray-200 rounded-lg text-[14px] focus:outline-none focus:border-[#F00]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-red-600 text-[12px]"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1">Confirmar contraseña</label>
                            <input type="password" wire:model="password_confirmation" placeholder="Repetí la contraseña"
                                class="w-full h-[44px] px-4 border border-gray-200 rounded-lg text-[14px] focus:outline-none focus:border-[#F00]">
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button wire:click="closeModal"
                        class="flex-1 h-[44px] rounded-[22px] border border-gray-200 text-gray-700 text-[15px] hover:bg-gray-50 transition-colors cursor-pointer">
                        Cancelar
                    </button>
                    <button wire:click="guardar" wire:loading.attr="disabled"
                        class="flex-1 h-[44px] rounded-[22px] bg-[#F00] text-white text-[15px] font-semibold hover:bg-[#cc0000] transition-colors cursor-pointer">
                        <span wire:loading.remove wire:target="guardar">Guardar</span>
                        <span wire:loading wire:target="guardar">Guardando...</span>
                    </button>
                </div>
            </div>

            <button wire:click="closeModal"
                class="absolute top-4 right-4 text-white/70 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/auth/editar-datos-modal.blade.php ENDPATH**/ ?>