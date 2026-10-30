@php
    $contactData = $contactData ?? \App\Models\Contact::first();
    $logoHeader = $contactData?->icono_1 ? Storage::url($contactData->icono_1) : asset('img/brand/logo-header.png');

    $navCategories = \App\Models\ProductCategory::visible()
        ->roots()
        ->ordered()
        ->with(['children' => fn ($q) => $q->visible()])
        ->get();

    $topLinks = [
        ['label' => 'Experiencia de usuario', 'href' => route('experiencia'),           'active' => 'experiencia-de-usuario'],
        ['label' => 'Donde comprar',          'href' => route('donde-comprar'),         'active' => 'donde-comprar'],
        ['label' => 'RES 18/25',              'href' => route('res-18-25'),             'active' => 'res-18-25'],
        ['label' => 'Calidad',                'href' => route('calidad'),               'active' => 'calidad'],
        ['label' => 'Blog',                   'href' => route('novedades.public'),      'active' => 'blog*'],
        ['label' => 'Nosotros',               'href' => route('nosotros'),              'active' => 'nosotros'],
        ['label' => 'Contacto',               'href' => route('contacto'),              'active' => 'contacto'],
    ];

    $isCliente = Auth::guard('cliente')->check();

    // Categoría raíz activa (listado filtrado o ficha de producto) para subrayarla en la barra
    $catActual = match (request()->route()?->getName()) {
        'productos.public' => \App\Models\ProductCategory::find(request('category')),
        'producto.detalle' => \App\Models\Product::find(request()->route('id'))?->category,
        default            => null,
    };
    while ($catActual?->parent_id) {
        $catActual = $catActual->parent;
    }
    $rootActivaId = $catActual?->id;
@endphp

<header x-data="{ open: false, mega: null, search: false }"
        @keydown.escape.window="open = false; mega = null; search = false"
        :class="open && '!z-[120]'" class="sticky top-[env(safe-area-inset-top,0px)] z-50 bg-white shadow-[0_4px_15px_rgba(0,0,0,0.1)]">

    {{-- Barra superior --}}
    <div class="max-w-[1224px] mx-auto px-4 xl:px-0 h-[72px] lg:h-[100px] flex items-center justify-between gap-6">
        <a wire:navigate href="{{ route('home') }}" class="shrink-0">
            <img src="{{ $logoHeader }}" alt="X-Urban" class="h-[44px] lg:h-[72px] w-auto object-contain">
        </a>

        <nav class="hidden lg:flex items-center gap-[18px] xl:gap-[24px] text-[15px] xl:text-[16px] leading-[normal] text-black">
            @foreach($topLinks as $link)
                <a wire:navigate href="{{ $link['href'] }}"
                   class="relative whitespace-nowrap hover:text-xu-blue transition-colors {{ request()->is($link['active']) ? 'after:absolute after:left-0 after:right-0 after:-bottom-[8px] after:h-[2px] after:rounded-full after:bg-xu-deep' : '' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            @if($isCliente)
                <a wire:navigate href="{{ route('cliente.productos') }}" class="flex items-center gap-1.5 whitespace-nowrap hover:text-xu-blue">
                    <img src="{{ asset('img/icons/lock.svg') }}" alt="" width="13" height="18">
                    {{ \Illuminate\Support\Str::of(Auth::guard('cliente')->user()->nombre)->words(1, '') }}
                </a>
            @else
                <button type="button" @click="Livewire.dispatch('open-login')" class="flex items-center gap-1.5 whitespace-nowrap hover:text-xu-blue">
                    <img src="{{ asset('img/icons/lock.svg') }}" alt="" width="13" height="18">
                    Distribuidores
                </button>
            @endif
        </nav>

        <div class="lg:hidden ml-auto mr-1 flex items-center">
            @include('partials.public.boton-carrito', ['icono' => 'brightness-0 w-[22px] h-[22px]'])
        </div>
        <button @click="open = true" class="lg:hidden flex flex-col justify-center items-end gap-[6px] w-[38px] h-[38px]" aria-label="Abrir menú">
            <span class="block w-8 h-[3px] bg-xu-blue rounded"></span>
            <span class="block w-6 h-[3px] bg-xu-blue rounded"></span>
            <span class="block w-8 h-[3px] bg-xu-blue rounded"></span>
        </button>
    </div>

    {{-- Barra de categorías --}}
    <div class="hidden lg:block bg-xu-gradient relative" @mouseleave="mega = null">
        <div class="max-w-[1224px] mx-auto px-4 xl:px-0 h-[50px] flex items-center justify-end gap-[18px] xl:gap-[25px] text-white text-[17px] xl:text-[18px] font-normal">
            @foreach($navCategories as $cat)
                <a wire:navigate href="{{ route('productos.public', ['category' => $cat->id]) }}"
                   @mouseenter="mega = {{ $cat->children->isNotEmpty() ? $cat->id : 'null' }}"
                   class="whitespace-nowrap h-full flex items-center relative after:absolute after:inset-x-0 after:bottom-[8px] after:h-[2px] after:rounded-full after:bg-white after:transition-opacity {{ $rootActivaId === $cat->id ? '' : 'after:opacity-0' }}"
                   :class="mega === {{ $cat->id }} && 'after:!opacity-100'">
                    {{ $cat->title }}
                </a>
            @endforeach
            <a wire:navigate href="{{ route('lineas-vida.index') }}" @mouseenter="mega = null"
               class="whitespace-nowrap h-full flex items-center relative after:absolute after:inset-x-0 after:bottom-[8px] after:h-[2px] after:rounded-full after:bg-white after:transition-opacity {{ request()->is('lineas-de-vida*') ? '' : 'after:opacity-0 hover:after:opacity-50' }}">
                Lineas de vida
            </a>

            <div class="flex items-center gap-[24px] xl:-ml-px" @mouseenter="mega = null">
                @if($isCliente)
                    <a wire:navigate href="{{ route('cliente.productos') }}" title="Zona privada">
                        <img src="{{ asset('img/icons/user.svg') }}" alt="" width="13" height="18">
                    </a>
                @else
                    <button type="button" @click="Livewire.dispatch('open-login')" title="Ingresar (distribuidores)">
                        <img src="{{ asset('img/icons/user.svg') }}" alt="" width="13" height="18">
                    </button>
                @endif
                @include('partials.public.boton-carrito')
                <span class="block w-px h-[32px] bg-white/70"></span>
                <button type="button" @click="search = !search; $nextTick(() => $refs.q?.focus())" title="Buscar">
                    <img src="{{ asset('img/icons/search.svg') }}" alt="" width="18" height="18">
                </button>
            </div>
        </div>

        {{-- Mega menú (subcategorías con imagen) --}}
        @foreach($navCategories as $cat)
            @if($cat->children->isNotEmpty())
                <div x-show="mega === {{ $cat->id }}" x-cloak x-transition.opacity.duration.150ms
                     class="absolute left-0 right-0 top-full bg-white border-b border-xu-line shadow-[0_8px_15px_rgba(0,0,0,0.08)]">
                    <div class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-4 pb-[14px]">
                        <div class="flex flex-wrap gap-x-[41px] gap-y-4 justify-center">
                            @foreach($cat->children as $sub)
                                <a wire:navigate href="{{ route('productos.public', ['category' => $sub->id]) }}"
                                   class="group w-max max-w-[165px] min-w-[108px] flex flex-col items-center text-center text-[16px] leading-[19px] text-black">
                                    <span class="size-[108px] flex items-center justify-center">
                                        @if($sub->image)
                                            <img src="{{ Storage::url($sub->image) }}" alt="" class="size-full object-cover group-hover:scale-105 transition-transform">
                                        @endif
                                    </span>
                                    <span class="mt-[7px] group-hover:text-xu-blue">{{ $sub->title }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

        {{-- Buscador --}}
        <div x-show="search" x-cloak x-transition.opacity.duration.150ms @click.outside="search = false"
             class="absolute left-0 right-0 top-full bg-white border-b border-xu-line shadow-[0_8px_15px_rgba(0,0,0,0.08)]">
            <form action="{{ route('productos.public') }}" method="GET" class="max-w-[1224px] mx-auto px-4 xl:px-0 py-4 flex gap-3">
                <input x-ref="q" type="search" name="search" placeholder="Buscar productos…"
                       class="flex-1 h-[44px] border border-xu-line rounded px-4 text-[16px] focus:outline-none focus:border-xu-blue">
                <button class="h-[44px] px-6 rounded bg-xu-blue text-white text-[16px] hover:bg-xu-deep transition-colors">Buscar</button>
            </form>
        </div>
    </div>

    {{-- Menú mobile --}}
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

        <form action="{{ route('productos.public') }}" method="GET" class="px-6 pt-5">
            <input type="search" name="search" placeholder="Buscar productos…"
                   class="w-full h-[42px] border border-xu-line rounded px-4 text-[15px] focus:outline-none focus:border-xu-blue">
        </form>

        <nav class="px-6 py-4">
            <p class="text-[12px] font-bold uppercase tracking-wide text-xu-text mb-2">Productos</p>
            @foreach($navCategories as $cat)
                <a wire:navigate href="{{ route('productos.public', ['category' => $cat->id]) }}" @click="open = false"
                   class="block py-2.5 border-b border-xu-line text-[16px] text-black">{{ $cat->title }}</a>
            @endforeach

            <a wire:navigate href="{{ route('lineas-vida.index') }}" @click="open = false"
               class="block py-2.5 border-b border-xu-line text-[16px] text-black">Lineas de vida</a>

            <p class="text-[12px] font-bold uppercase tracking-wide text-xu-text mt-6 mb-2">Empresa</p>
            @foreach($topLinks as $link)
                <a wire:navigate href="{{ $link['href'] }}" @click="open = false"
                   class="block py-2.5 border-b border-xu-line text-[16px] {{ request()->is($link['active']) ? 'font-bold text-xu-blue' : 'text-black' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach

            <div class="mt-6">
                @if($isCliente)
                    <a wire:navigate href="{{ route('cliente.productos') }}" class="flex justify-center items-center h-[44px] rounded bg-xu-blue text-white text-[16px]">Zona privada</a>
                @else
                    <button type="button" @click="open = false; Livewire.dispatch('open-login')" class="w-full flex justify-center items-center gap-2 h-[44px] rounded bg-xu-blue text-white text-[16px]">
                        Distribuidores
                    </button>
                @endif
            </div>
        </nav>
    </aside>
</header>
