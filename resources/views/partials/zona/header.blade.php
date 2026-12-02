@php
    $contactData = $contactData ?? \App\Models\Contact::first();
    $logoHeader = $contactData?->icono_1 ? Storage::url($contactData->icono_1) : asset('img/brand/logo-header.png');
    $cliente = Auth::guard('cliente')->user();
    $nombreCorto = $cliente ? \Illuminate\Support\Str::of($cliente->nombre)->squish()->explode(' ')->pipe(
        fn ($p) => $p->first() . ($p->count() > 1 ? ' ' . mb_substr($p->last(), 0, 1) . '.' : '')
    ) : '';

    $topLinks = [
        ['label' => 'Certificados de calidad', 'href' => route('cliente.certificados'), 'active' => 'zona-privada/certificados*'],
        ['label' => 'Cuenta corriente',        'href' => route('cliente.cuenta-corriente'),  'active' => 'zona-privada/cuenta-corriente*'],
        ['label' => 'Info de pagos',           'href' => route('cliente.info-pagos'),        'active' => 'zona-privada/info-pagos*'],
        ['label' => 'Descargas',               'href' => route('cliente.descargas'),     'active' => 'zona-privada/descargas*'],
        ['label' => 'Lista de precios',        'href' => route('cliente.precios'),           'active' => 'zona-privada/precios*'],
    ];
    $bottomLinks = [
        ['label' => 'Productos',   'href' => route('cliente.productos'), 'active' => 'zona-privada/productos*'],
        ['label' => 'Carrito',     'href' => route('cliente.carrito'),   'active' => 'zona-privada/carrito*'],
        ['label' => 'Mis pedidos', 'href' => route('cliente.pedidos'),   'active' => 'zona-privada/pedidos*'],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false"
        x-effect="document.documentElement.classList.toggle('xu-menu-open', open)"
        @resize.window="if (window.innerWidth >= 1220) open = false"
        :class="open && '!z-[120]'" class="sticky top-[env(safe-area-inset-top,0px)] z-50 bg-white shadow-[0_4px_15px_rgba(0,0,0,0.1)]">

    <div class="max-w-[1224px] mx-auto px-4 xl:px-0 h-[72px] min-[76.25rem]:h-[100px] flex items-center justify-between gap-6">
        <a wire:navigate href="{{ route('home') }}" class="shrink-0" title="Ir al sitio">
            <img src="{{ $logoHeader }}" alt="X-Urban" class="h-[44px] min-[76.25rem]:h-[72px] w-auto object-contain">
        </a>

        <nav class="hidden min-[76.25rem]:flex items-center gap-[18px] xl:gap-[24px] text-[15px] xl:text-[16px] leading-[normal] text-black">
            @foreach($topLinks as $link)
                <a wire:navigate href="{{ $link['href'] }}"
                   class="relative whitespace-nowrap hover:text-xu-blue transition-colors {{ request()->is($link['active']) ? 'after:absolute after:left-0 after:right-0 after:-bottom-[8px] after:h-[2px] after:rounded-full after:bg-xu-deep' : '' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach

            {{-- Usuario: datos y cierre de sesión --}}
            <div x-data="{ menu: false }" @click.outside="menu = false" class="relative">
                <button type="button" @click="menu = !menu" class="flex items-center gap-1.5 whitespace-nowrap hover:text-xu-blue cursor-pointer">
                    <img src="{{ asset('img/icons/lock.svg') }}" alt="" width="13" height="18">
                    {{ $nombreCorto }}
                </button>
                <div x-show="menu" x-cloak x-transition.origin.top.right
                     class="absolute right-0 mt-3 w-[220px] bg-white rounded-lg shadow-xl border border-xu-line py-2 z-50">
                    <div class="px-4 py-2 border-b border-xu-line">
                        <p class="text-[14px] font-medium text-black">{{ $cliente?->nombre }}</p>
                        <p class="text-[12px] text-xu-text break-all">{{ $cliente?->email }}</p>
                    </div>
                    <a wire:navigate href="{{ route('cliente.datos') }}" @click="menu = false"
                       class="block px-4 py-2.5 text-[14px] hover:bg-slate-50 {{ request()->routeIs('cliente.datos') ? 'font-semibold text-xu-blue' : 'text-black' }}">Mis datos</a>
                    <form method="POST" action="{{ route('cliente.logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2.5 text-[14px] text-red-600 hover:bg-red-50 border-t border-xu-line cursor-pointer">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </nav>

        <button @click="open = true" type="button" :aria-expanded="open" aria-controls="xu-mobile-menu" class="min-[76.25rem]:hidden flex flex-col justify-center items-end gap-[6px] w-[38px] h-[38px]" aria-label="Abrir menú">
            <span class="block w-8 h-[3px] bg-xu-blue rounded"></span>
            <span class="block w-6 h-[3px] bg-xu-blue rounded"></span>
            <span class="block w-8 h-[3px] bg-xu-blue rounded"></span>
        </button>
    </div>

    <div class="hidden min-[76.25rem]:block bg-xu-gradient">
        <div class="max-w-[1224px] mx-auto px-4 xl:px-0 h-[50px] flex items-center justify-end gap-[18px] text-white text-[17px] xl:text-[18px]">
            @foreach($bottomLinks as $link)
                <a wire:navigate href="{{ $link['href'] }}"
                   class="whitespace-nowrap h-full flex items-center relative after:absolute after:inset-x-0 after:bottom-[8px] after:h-[2px] after:rounded-full after:bg-white after:transition-opacity {{ request()->is($link['active']) ? '' : 'after:opacity-0 hover:after:opacity-50' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Menú mobile --}}
    <div x-show="open" x-cloak x-transition.opacity @click="open = false" class="fixed inset-0 bg-black/60 z-[98] min-[76.25rem]:hidden"></div>
    <aside id="xu-mobile-menu" aria-label="Men? de navegaci?n" x-show="open" x-cloak
           x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
           class="fixed top-0 right-0 h-full w-[85%] max-w-[380px] bg-white z-[99] shadow-2xl overflow-y-auto min-[76.25rem]:hidden">
        <div class="bg-xu-gradient px-6 py-6 flex justify-between items-center">
            <div>
                <span class="block text-white text-[20px] font-bold">Zona privada</span>
                <span class="block text-white/80 text-[14px]">{{ $cliente?->nombre }}</span>
            </div>
            <button @click="open = false" class="text-white p-2" aria-label="Cerrar menú">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <nav class="px-6 py-4">
            @foreach(array_merge($bottomLinks, $topLinks) as $link)
                <a wire:navigate href="{{ $link['href'] }}" @click="open = false"
                   class="block py-2.5 border-b border-xu-line text-[16px] {{ request()->is($link['active']) ? 'font-bold text-xu-blue' : 'text-black' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a wire:navigate href="{{ route('cliente.datos') }}" @click="open = false" class="block py-2.5 border-b border-xu-line text-[16px] {{ request()->routeIs('cliente.datos') ? 'font-bold text-xu-blue' : 'text-black' }}">Mis datos</a>
            <a wire:navigate href="{{ route('home') }}" class="block py-2.5 border-b border-xu-line text-[16px] text-black">Volver al sitio</a>
            <form method="POST" action="{{ route('cliente.logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="w-full h-[44px] rounded border border-red-200 text-red-600 text-[16px]">Cerrar sesión</button>
            </form>
        </nav>
    </aside>
</header>
