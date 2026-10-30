<main class="min-h-[calc(100vh-100px)] bg-white">
    <section class="max-w-[1224px] mx-auto px-6 lg:px-0 pt-[22px] pb-[72px]">
        <nav class="flex items-center gap-1 text-[13px] text-[#74716A] mb-[82px]">
            <a wire:navigate href="{{ route('home') }}" class="font-semibold hover:text-[#F00] transition-colors">Inicio</a>
            <span>></span>
            <span class="font-semibold">Cortes/trabajos a medida</span>
            <span>></span>
            <span>Solicitar cotizacion</span>
        </nav>

        @if($product || $category)
        <div class="mb-8 border-l-4 border-[#F00] pl-4 py-1 text-[14px] text-[#555]">
            @if($product)
            <p class="font-semibold text-[#202020]">{{ $product->title }}</p>
            @endif
            @if($category)
            <p>{{ $category->fullPath() }}</p>
            @endif
        </div>
        @endif

        <form wire:submit.prevent="submit" class="space-y-[48px]">
            <div>
                <h1 class="text-[#202020] text-[32px] font-semibold leading-[120%] mb-[18px]">Datos de contacto</h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-[22px] gap-y-[24px]">
                    <div>
                        <label for="cotizacion-nombre" class="block text-[#202020] text-[16px] mb-[8px]">Nombre y Apellido*</label>
                        <input id="cotizacion-nombre" type="text" wire:model.blur="nombre" placeholder="Juan Perez"
                               class="w-full h-[44px] rounded-[4px] border border-[#DDDDE0] px-4 text-[15px] text-[#202020] placeholder:text-[#A7A7A7] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors @error('nombre') border-red-500 @enderror">
                        @error('nombre')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="cotizacion-email" class="block text-[#202020] text-[16px] mb-[8px]">Email*</label>
                        <input id="cotizacion-email" type="email" wire:model.blur="email" placeholder="juanperez@gmail.com"
                               class="w-full h-[44px] rounded-[4px] border border-[#DDDDE0] px-4 text-[15px] text-[#202020] placeholder:text-[#A7A7A7] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors @error('email') border-red-500 @enderror">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="cotizacion-celular" class="block text-[#202020] text-[16px] mb-[8px]">Celular*</label>
                        <input id="cotizacion-celular" type="text" wire:model.blur="celular" placeholder="11 1234 5678"
                               class="w-full h-[44px] rounded-[4px] border border-[#DDDDE0] px-4 text-[15px] text-[#202020] placeholder:text-[#A7A7A7] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors @error('celular') border-red-500 @enderror">
                        @error('celular')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-[#202020] text-[32px] font-semibold leading-[120%] mb-[18px]">Trabajo a cotizar</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-[22px] gap-y-[24px]">
                    <div>
                        <label for="cotizacion-cantidad" class="block text-[#202020] text-[16px] mb-[8px]">Cantidad*</label>
                        <input id="cotizacion-cantidad" type="number" min="1" step="1" wire:model.blur="cantidad" placeholder="2000"
                               class="w-full h-[44px] rounded-[4px] border border-[#DDDDE0] px-4 text-[15px] text-[#202020] placeholder:text-[#A7A7A7] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors @error('cantidad') border-red-500 @enderror">
                        @error('cantidad')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="cotizacion-diametro" class="block text-[#202020] text-[16px] mb-[8px]">Diametro (mm)*</label>
                        <input id="cotizacion-diametro" type="number" min="0.01" step="0.01" wire:model.blur="diametro_mm" placeholder="20"
                               class="w-full h-[44px] rounded-[4px] border border-[#DDDDE0] px-4 text-[15px] text-[#202020] placeholder:text-[#A7A7A7] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors @error('diametro_mm') border-red-500 @enderror">
                        @error('diametro_mm')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="cotizacion-largo" class="block text-[#202020] text-[16px] mb-[8px]">Largo (mm)*</label>
                        <input id="cotizacion-largo" type="number" min="0.01" step="0.01" wire:model.blur="largo_mm" placeholder="100"
                               class="w-full h-[44px] rounded-[4px] border border-[#DDDDE0] px-4 text-[15px] text-[#202020] placeholder:text-[#A7A7A7] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors @error('largo_mm') border-red-500 @enderror">
                        @error('largo_mm')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cotizacion-material" class="block text-[#202020] text-[16px] mb-[8px]">Calidad del material*</label>
                        <input id="cotizacion-material" type="text" wire:model.blur="calidad_material" placeholder="1010"
                               class="w-full h-[44px] rounded-[4px] border border-[#DDDDE0] px-4 text-[15px] text-[#202020] placeholder:text-[#A7A7A7] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors @error('calidad_material') border-red-500 @enderror">
                        @error('calidad_material')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="cotizacion-terminacion" class="block text-[#202020] text-[16px] mb-[8px]">Terminacion superficial*</label>
                        <input id="cotizacion-terminacion" type="text" wire:model.blur="terminacion_superficial" placeholder="Natural, zincada, pavonada..."
                               class="w-full h-[44px] rounded-[4px] border border-[#DDDDE0] px-4 text-[15px] text-[#202020] placeholder:text-[#A7A7A7] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors @error('terminacion_superficial') border-red-500 @enderror">
                        @error('terminacion_superficial')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cotizacion-detalle" class="block text-[#202020] text-[16px] mb-[8px]">Detalle</label>
                        <textarea id="cotizacion-detalle" wire:model.blur="detalle" rows="6"
                                  class="w-full min-h-[150px] rounded-[4px] border border-[#DDDDE0] px-4 py-3 text-[15px] text-[#202020] focus:outline-none focus:border-[#F00] focus:ring-1 focus:ring-[#F00] transition-colors resize-y @error('detalle') border-red-500 @enderror"></textarea>
                        @error('detalle')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex flex-col justify-end gap-[18px]">
                        <p class="text-[#202020] text-[16px]">*Campos obligatorios</p>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                class="w-full h-[45px] rounded-[6px] bg-[#F00] text-white text-[16px] font-normal cursor-pointer hover:bg-[#cc0000] focus:bg-[#cc0000] transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                            <span wire:loading.remove wire:target="submit">Solicitar cotizacion</span>
                            <span wire:loading wire:target="submit">Enviando...</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </section>
</main>
