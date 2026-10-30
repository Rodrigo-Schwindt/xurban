<div>
    @if($open)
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
                @if($successMessage)
                <div class="p-3 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-green-700 text-[13px]">{{ $successMessage }}</p>
                </div>
                @endif

                @if($errorMessage)
                <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                    <p class="text-red-700 text-[13px]">{{ $errorMessage }}</p>
                </div>
                @endif

                @foreach([['nombre','Nombre completo','text','Tu nombre'],['email','Email','email','Tu email'],['telefono','Teléfono','text','Tu teléfono'],['domicilio','Domicilio','text','Tu domicilio'],['localidad','Localidad','text','Tu localidad'],['provincia','Provincia','text','Tu provincia']] as [$field,$label,$type,$placeholder])
                <div>
                    <label class="block text-[13px] font-medium text-gray-700 mb-1">{{ $label }}</label>
                    <input
                        type="{{ $type }}"
                        wire:model="{{ $field }}"
                        placeholder="{{ $placeholder }}"
                        class="w-full h-[44px] px-4 border border-gray-200 rounded-lg text-[14px] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00]"
                    >
                    @error($field)<p class="mt-1 text-red-600 text-[12px]">{{ $message }}</p>@enderror
                </div>
                @endforeach

                <div class="border-t border-gray-100 pt-4">
                    <p class="text-[13px] text-gray-500 mb-3">Cambiar contraseña (dejar vacío para no cambiarla)</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-700 mb-1">Nueva contraseña</label>
                            <input type="password" wire:model="password" placeholder="Mínimo 8 caracteres"
                                class="w-full h-[44px] px-4 border border-gray-200 rounded-lg text-[14px] focus:outline-none focus:border-[#F00]">
                            @error('password')<p class="mt-1 text-red-600 text-[12px]">{{ $message }}</p>@enderror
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
    @endif
</div>
