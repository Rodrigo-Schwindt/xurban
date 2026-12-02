@php
    use App\Models\Contact;
    $contact = Contact::first();
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>window.CKEDITOR_BASEPATH = 'https://cdn.ckeditor.com/4.22.1/standard/';</script>
    <script>document.addEventListener('DOMContentLoaded', function() { if (window.CKEDITOR) CKEDITOR.config.versionCheck = false; });</script>

    <style>
        :root {
            --ap: #222969;
            --as: #242F62;
            --aa: #141832;
            --ap-light: rgba(34,41,105,.12);
        }

        /* ── animations ── */
        @@keyframes fadeIn { from { opacity:0; transform:translateY(8px) } to { opacity:1; transform:translateY(0) } }
        .animate-fadeIn { animation: fadeIn .35s ease; }

        [x-cloak] { display:none!important; }

        /* ── scrollbar ── */
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: var(--as); border-radius: 10px; }

        /* ── sidebar nav ── */
        .nav-item {
            display:flex; align-items:center; gap:10px;
            padding:9px 14px; border-radius:8px;
            font-size:.875rem; font-weight:500;
            transition:all .18s;
        }
        .nav-item:hover:not(.active-link) { background:#f1f3fa; }
        .active-link {
            background:linear-gradient(135deg, var(--ap), var(--aa));
            color:#fff !important;
            box-shadow:0 3px 10px rgba(34,41,105,.25);
        }
        .submenu-item { padding-left:44px; font-size:.82rem; color:#6b7280; }
        .submenu-item:hover { color:var(--as); }
        .submenu-active { color:var(--ap) !important; font-weight:700; }

        /* ── buttons ── */
        .btn {
            display:inline-flex; align-items:center; gap:0.5rem;
            border-radius:.5rem; font-size:.875rem; font-weight:500;
            cursor:pointer; transition:all .15s; border:none;
            padding:.5rem 1.25rem; text-decoration:none;
            white-space:nowrap;
        }
        .btn-primary {
            background:linear-gradient(135deg, var(--ap), var(--as));
            color:#fff;
            box-shadow:0 2px 6px rgba(34,41,105,.22);
        }
        .btn-primary:hover { filter:brightness(1.08); box-shadow:0 4px 12px rgba(34,41,105,.32); }
        .btn-ghost {
            background:#f8fafc; color:#475569;
            border:1px solid #e2e8f0;
        }
        .btn-ghost:hover { background:#f1f5f9; border-color:#cbd5e1; }
        .btn-danger {
            background:#fef2f2; color:#dc2626;
            border:1px solid #fecaca;
        }
        .btn-danger:hover { background:#fee2e2; }
        .btn-success {
            background:#f0fdf4; color:#16a34a;
            border:1px solid #bbf7d0;
        }
        .btn-success:hover { background:#dcfce7; }
        .btn-amber {
            background:#fffbeb; color:#b45309;
            border:1px solid #fde68a;
        }
        .btn-amber:hover { background:#fef3c7; }
        .btn-sm { padding:.375rem .875rem; font-size:.8125rem; border-radius:.4rem; }
        .btn-xs { padding:.25rem .625rem; font-size:.75rem; border-radius:.35rem; }
        .btn:disabled, .btn[disabled] { opacity:.55; cursor:not-allowed; pointer-events:none; }

        /* ── form fields ──
           En la capa "components" de Tailwind v4: así las utilidades (pl-9, pr-10, w-44, py-1.5…)
           pueden pisar estos valores. Fuera de una capa, este CSS les ganaba siempre. */
        @layer components {
            .f-input, .f-select, .f-textarea {
                width:100%; border:1px solid #e2e8f0; border-radius:.5rem;
                padding:.5rem .75rem; font-size:.875rem; background:#fff;
                color:#0f172a; transition:border-color .15s, box-shadow .15s;
            }
            .f-input:focus, .f-select:focus, .f-textarea:focus {
                outline:none; border-color:var(--ap);
                box-shadow:0 0 0 3px var(--ap-light);
            }
            .f-input-mono { font-family:ui-monospace, monospace; letter-spacing:.05em; text-transform:uppercase; }
        }
        .f-label { display:block; font-size:.875rem; font-weight:500; color:#374151; margin-bottom:.35rem; }
        .f-hint { font-size:.75rem; color:#94a3b8; margin-top:.35rem; }
        .f-error { font-size:.75rem; color:#dc2626; margin-top:.25rem; }

        /* ── file input ── */
        .file-input { font-size:.875rem; color:#64748b; width:100%; cursor:pointer; }
        .file-input::file-selector-button {
            margin-right:.75rem; padding:.375rem 1rem;
            border-radius:.4rem; border:none;
            background:linear-gradient(135deg, var(--ap), var(--as));
            color:#fff; font-size:.8125rem; font-weight:500;
            cursor:pointer; transition:filter .15s;
        }
        .file-input::file-selector-button:hover { filter:brightness(1.08); }

        /* ── upload zone ── */
        .upload-zone {
            border:2px dashed #b8bdd9; border-radius:.75rem;
            background:linear-gradient(135deg,#f7f8fc,#fff);
            padding:1.5rem; text-align:center; cursor:pointer;
            transition:all .2s;
        }
        .upload-zone:hover { border-color:var(--ap); background:#e6e9f4; }
        .upload-zone svg { color:#9aa1c8; margin:0 auto .5rem; }
        .upload-zone p { font-size:.875rem; color:#9ca3af; }

        .upload-hint {
            font-size:.7rem; color:#94a3b8;
            margin-top:.5rem; line-height:1.7;
        }
        .upload-hint b { color:#64748b; }

        /* ── section labels ── */
        .sec-label {
            font-size:.7rem; font-weight:700; color:#b0bec5;
            text-transform:uppercase; letter-spacing:.07em;
        }

        /* ── table action icons ── */
        .tbl-edit { color:#d97706; transition:color .15s; }
        .tbl-edit:hover { color:#92400e; }
        .tbl-del { color:#ef4444; transition:color .15s; }
        .tbl-del:hover { color:#b91c1c; }

        /* ── alert ── */
        .alert-success { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; padding:.75rem 1rem; border-radius:.5rem; font-size:.875rem; }
        .alert-error { background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:.75rem 1rem; border-radius:.5rem; font-size:.875rem; }

        /* ── pagination brand ── */
        .page-brand { background:var(--ap)!important; border-color:var(--ap)!important; color:#fff!important; }

        /* ── sidebar: oculto en mobile salvo que esté abierto (.is-open), siempre visible en desktop ──
           En fatan la regla por #id le ganaba a la clase de Alpine y el menú nunca se abría en mobile. */
        #admin-sidebar { transition: translate .25s ease; }
        #admin-sidebar:not(.is-open) { translate: -100% 0; }
        @@media (min-width:1024px) {
            #admin-sidebar { translate: 0 0 !important; display: flex !important; }
            #sidebar-backdrop { display: none !important; }
        }

        /* ── tablas: en pantallas chicas scrollean dentro de su caja en vez de desbordar la página ── */
        #admin-main div:has(> table) { overflow-x: auto; position: relative; }
        #admin-main table { min-width: 640px; }
        @@media (min-width:1024px) { #admin-main table { min-width: 0; } }
    </style>
</head>
<body class="bg-slate-50" x-data="{ sidebarOpen: false }">

    {{-- Mobile backdrop --}}
    <div id="sidebar-backdrop"
         x-show="sidebarOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/40 z-30 lg:hidden">
    </div>

    {{-- Sidebar --}}
    <aside
        id="admin-sidebar"
        :class="sidebarOpen && 'is-open'"
        @click="if ($event.target.closest('a')) sidebarOpen = false"
        @keydown.escape.window="sidebarOpen = false"
        class="w-64 max-w-[85vw] bg-white border-r border-slate-200 shadow-xl flex flex-col fixed inset-y-0 left-0 z-40"
    >
        {{-- Logo --}}
        <div class="flex items-center justify-center py-4 px-5 border-b border-slate-100 shrink-0">
            <a href="{{ url('/') }}" title="Ver sitio">
                <img src="{{ $contact && $contact->icono_1 ? Storage::url($contact->icono_1) : asset('img/brand/logo-header.png') }}" class="h-10 w-auto object-contain" alt="X-Urban">
            </a>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-3 space-y-0.5 overflow-y-auto custom-scroll">

            {{-- Inicio --}}
            <div x-data="{ open: {{ request()->routeIs('sliders.*') || request()->is('admin/paginas/home') ? 'true' : 'false' }} }">
                <button @click="open=!open" class="nav-item w-full text-gray-700 justify-between">
                    <div class="flex items-center gap-3">
                        <svg class="w-4.5 h-4.5 shrink-0" style="color:var(--as)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Inicio</span>
                    </div>
                    <svg class="w-4 h-4 shrink-0 transition-transform" :class="open?'rotate-180':''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" class="space-y-0.5 mt-0.5" style="display:none">
                    <a href="{{ route('sliders.index') }}" class="nav-item submenu-item {{ request()->routeIs('sliders.*') ? 'submenu-active' : '' }}">Sliders</a>
                    <a href="{{ route('admin.paginas.edit', 'home') }}" class="nav-item submenu-item {{ request()->is('admin/paginas/home') ? 'submenu-active' : '' }}">Contenido de la home</a>
                </div>
            </div>

            {{-- Mismo orden que el menú del sitio: Experiencia de usuario, Donde comprar, RES 18/25, Calidad, Blog, Nosotros --}}
            @php
                $navExperiencia = [
                    ['url' => route('admin.paginas.edit', 'experiencia-de-usuario'), 'activo' => request()->is('admin/paginas/experiencia-de-usuario'), 'label' => 'Experiencia de usuario',
                     'icono' => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ];
                $navPaginas = [
                    ['url' => route('admin.paginas.edit', 'res-18-25'), 'activo' => request()->is('admin/paginas/res-18-25'), 'label' => 'RES 18/25',
                     'icono' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ];
                // Documentos: los de Calidad (públicos) van dentro de Calidad; los de la zona privada, abajo
                $docSeccion = request()->routeIs('admin.documentos.*')
                    ? (request()->route('documento')?->seccion ?? (array_key_exists(request('seccion'), \App\Models\Documento::SECCIONES) ? request('seccion') : 'calidad'))
                    : null;
                $docCalidad = $docSeccion && ! \App\Models\Documento::esPrivada($docSeccion);
                $docPrivados = $docSeccion && \App\Models\Documento::esPrivada($docSeccion);
                $enCalidad = request()->is('admin/paginas/calidad') || $docCalidad;
            @endphp
            {{-- Oculto a pedido: "Experiencia de usuario" (título y texto de la página). La pantalla sigue en /admin/paginas/experiencia-de-usuario.
            @foreach($navExperiencia as $item)
                <a href="{{ $item['url'] }}" class="nav-item {{ $item['activo'] ? 'active-link' : 'text-gray-700' }}">
                    <svg class="w-4.5 h-4.5 shrink-0" style="{{ $item['activo'] ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icono'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
            --}}

            <a href="{{ route('admin.distribuidores.index') }}" class="nav-item {{ request()->routeIs('admin.distribuidores.*') ? 'active-link' : 'text-gray-700' }}">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.distribuidores.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Donde comprar
            </a>

            @foreach($navPaginas as $item)
                <a href="{{ $item['url'] }}" class="nav-item {{ $item['activo'] ? 'active-link' : 'text-gray-700' }}">
                    <svg class="w-4.5 h-4.5 shrink-0" style="{{ $item['activo'] ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icono'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            @endforeach

            {{-- Calidad: contenido de la página + documentos descargables que se listan en ella --}}
            <div x-data="{ open: {{ $enCalidad ? 'true' : 'false' }} }">
                <button @click="open=!open" class="nav-item w-full text-gray-700 justify-between">
                    <div class="flex items-center gap-3">
                        <svg class="w-4.5 h-4.5 shrink-0" style="color:var(--as)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        <span>Calidad</span>
                    </div>
                    <svg class="w-4 h-4 shrink-0 transition-transform" :class="open?'rotate-180':''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" class="space-y-0.5 mt-0.5" style="display:none">
                    <a href="{{ route('admin.paginas.edit', 'calidad') }}" class="nav-item submenu-item {{ request()->is('admin/paginas/calidad') ? 'submenu-active' : '' }}">Contenido</a>
                    <a href="{{ route('admin.documentos.index', ['seccion' => 'calidad']) }}" class="nav-item submenu-item {{ $docCalidad ? 'submenu-active' : '' }}">Documentos descargables</a>
                </div>
            </div>

            {{-- Novedades --}}
            <div x-data="{ open: {{ request()->routeIs('novedades.*','novcategories.*') ? 'true' : 'false' }} }">
                <button @click="open=!open" class="nav-item w-full text-gray-700 justify-between">
                    <div class="flex items-center gap-3">
                        <svg class="w-4.5 h-4.5 shrink-0" style="color:var(--as)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span>Blog</span>
                    </div>
                    <svg class="w-4 h-4 shrink-0 transition-transform" :class="open?'rotate-180':''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" class="space-y-0.5 mt-0.5" style="display:none">
                    <a href="{{ route('novcategories.index') }}" class="nav-item submenu-item {{ request()->routeIs('novcategories.*') ? 'submenu-active' : '' }}">Categorías</a>
                    <a href="{{ route('novedades.index') }}" class="nav-item submenu-item {{ request()->routeIs('novedades.*') ? 'submenu-active' : '' }}">Novedades</a>
                </div>
            </div>

            <a href="{{ route('nosotros.index') }}" class="nav-item {{ request()->routeIs('nosotros.index') ? 'active-link' : 'text-gray-700' }}">
                <svg class="w-4.5 h-4.5 shrink-0 {{ request()->routeIs('nosotros.index') ? 'text-white' : '' }}" style="{{ request()->routeIs('nosotros.index') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Nosotros
            </a>

            <a href="{{ route('admin.lineas-vida.index') }}" class="nav-item {{ request()->routeIs('admin.lineas-vida.*') ? 'active-link' : 'text-gray-700' }}">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.lineas-vida.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 20h16M6 20V8l6-4 6 4v12M10 20v-6h4v6"/></svg>
                Líneas de vida
            </a>

            {{-- Productos --}}
            <div x-data="{ open: {{ request()->routeIs('product-categories.*','products.*','admin.usos.*') ? 'true' : 'false' }} }">
                <button @click="open=!open" class="nav-item w-full text-gray-700 justify-between">
                    <div class="flex items-center gap-3">
                        <svg class="w-4.5 h-4.5 shrink-0" style="color:var(--as)" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>Productos</span>
                    </div>
                    <svg class="w-4 h-4 shrink-0 transition-transform" :class="open?'rotate-180':''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" class="space-y-0.5 mt-0.5" style="display:none">
                    <a href="{{ route('product-categories.index') }}" class="nav-item submenu-item {{ request()->routeIs('product-categories.*') ? 'submenu-active' : '' }}">Categorías</a>
                    <a href="{{ route('products.index') }}" class="nav-item submenu-item {{ request()->routeIs('products.*') ? 'submenu-active' : '' }}">Productos</a>
                    <a href="{{ route('admin.usos.index') }}" class="nav-item submenu-item {{ request()->routeIs('admin.usos.*') ? 'submenu-active' : '' }}">Usos</a>
                </div>
            </div>

            <div class="h-px bg-slate-200 my-2"></div>
            {{-- Zona privada: todo lo que usan los distribuidores (mismos nombres que su menú) --}}
            <p class="px-3.5 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 select-none">Zona privada · Distribuidores</p>
            <a href="{{ route('clientes.index') }}" class="nav-item {{ request()->routeIs('clientes.*') ? 'active-link' : 'text-gray-700' }}" title="Usuarios de la zona privada (requieren aprobación)">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('clientes.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="flex-1">Cuentas de distribuidores</span>
                @if($pendientesAprobacion = \App\Models\Cliente::where('activo', false)->count())
                <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-amber-500 text-white text-[11px] font-semibold" title="Pendientes de aprobación">{{ $pendientesAprobacion }}</span>
                @endif
            </a>

            @php($pedidosPendientes = \App\Models\Pedido::where('entregado', false)->where('cancelado', false)->count())
            <a href="{{ route('admin.pedidos.index') }}" class="nav-item {{ request()->routeIs('admin.pedidos.*') ? 'active-link' : 'text-gray-700' }}" title="Pedidos que los distribuidores hacen desde Carrito / Mis pedidos">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.pedidos.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span class="flex-1">Pedidos</span>
                @if($pedidosPendientes > 0)
                <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-[#222969] text-white text-[11px] font-semibold">{{ $pedidosPendientes }}</span>
                @endif
            </a>

            <a href="{{ route('admin.ordenes-compra.index') }}" class="nav-item {{ request()->routeIs('admin.ordenes-compra.*') ? 'active-link' : 'text-gray-700' }}" title="Archivos subidos con el botón Subir orden de compra (Productos de la zona privada)">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.ordenes-compra.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                <span class="flex-1">Órdenes de compra</span>
                @if($ocNuevas = \App\Models\OrdenCompra::whereNull('leida_at')->count())
                <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-[#222969] text-white text-[11px] font-semibold">{{ $ocNuevas }}</span>
                @endif
            </a>

            <a href="{{ route('admin.cuenta-corriente') }}" class="nav-item {{ request()->routeIs('admin.cuenta-corriente*') ? 'active-link' : 'text-gray-700' }}" title="Facturas y movimientos que cada distribuidor ve en Cuenta corriente">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.cuenta-corriente*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                Cuenta corriente
            </a>

            <a href="{{ route('admin.pagos.index') }}" class="nav-item {{ request()->routeIs('admin.pagos.*') ? 'active-link' : 'text-gray-700' }}" title="Comprobantes que los distribuidores envían desde Info de pagos">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.pagos.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Info de pagos (comprobantes)
            </a>

            <a href="{{ route('admin.lista-precios') }}" class="nav-item {{ request()->routeIs('admin.lista-precios') ? 'active-link' : 'text-gray-700' }}" title="Archivos que los distribuidores descargan desde Lista de precios">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.lista-precios') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Lista de precios
            </a>

            <a href="{{ route('admin.certificados-lote.index') }}" class="nav-item {{ request()->routeIs('admin.certificados-lote.*') ? 'active-link' : 'text-gray-700' }}" title="Certificados por producto y lote: los distribuidores los buscan en Certificados de calidad">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.certificados-lote.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Certificados de calidad
            </a>

            <a href="{{ route('admin.documentos.index', ['seccion' => 'certificados']) }}" class="nav-item {{ $docPrivados ? 'active-link' : 'text-gray-700' }}" title="Archivos de las páginas Descargas y Certificados de calidad (generales) de la zona privada">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ $docPrivados ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Descargas y certificados generales
            </a>

            <a href="{{ route('admin.carrito-config') }}" class="nav-item {{ request()->routeIs('admin.carrito-config') ? 'active-link' : 'text-gray-700' }}" title="Configuración del carrito de la zona privada: textos, tipos de entrega, IVA y formas de pago">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.carrito-config') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Carrito: entrega, IVA y pagos
            </a>

            {{-- Tienda online: público que compra con su cuenta de comprador --}}
            <p class="px-3.5 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 select-none">Tienda online · Público</p>
            <a href="{{ route('admin.compradores.index') }}" class="nav-item {{ request()->routeIs('admin.compradores.*') ? 'active-link' : 'text-gray-700' }}" title="Usuarios registrados en el sitio para comprar (no requieren aprobación)">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.compradores.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Compradores
            </a>

            <a href="{{ route('admin.ventas.index') }}" class="nav-item {{ request()->routeIs('admin.ventas.*') ? 'active-link' : 'text-gray-700' }}">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.ventas.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span class="flex-1">Ventas</span>
                @if($ventasPorPreparar = \App\Models\Venta::where('estado', 'pagada')->count())
                <span class="ml-auto inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-[#222969] text-white text-[11px] font-semibold" title="Pagadas para preparar">{{ $ventasPorPreparar }}</span>
                @endif
            </a>

            <a href="{{ route('admin.tienda.config') }}" class="nav-item {{ request()->routeIs('admin.tienda.*') ? 'active-link' : 'text-gray-700' }}" title="Mercado Pago, transferencia, envíos por código postal y retiro">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.tienda.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                Pagos y envíos
            </a>

            {{-- Lo que llega desde los formularios del sitio --}}
            <p class="px-3.5 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 select-none">Consultas del sitio</p>
            <a href="{{ route('admin.cotizaciones.index') }}" class="nav-item {{ request()->routeIs('admin.cotizaciones.*') ? 'active-link' : 'text-gray-700' }}" title="Consultas enviadas con el botón Consultar / Solicitar cotización de cada producto">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.cotizaciones.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg>
                Pedidos de cotización
            </a>

            <a href="{{ route('admin.contacto-mensajes.index') }}" class="nav-item {{ request()->routeIs('admin.contacto-mensajes.*') ? 'active-link' : 'text-gray-700' }}" title="Formularios de Contacto y de cada línea de vida">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.contacto-mensajes.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-4l-4 4v-4z"/></svg>
                Mensajes de contacto
            </a>

            <a href="{{ route('admin.solicitudes-certificado.index') }}" class="nav-item {{ request()->routeIs('admin.solicitudes-certificado.*') ? 'active-link' : 'text-gray-700' }}" title="Pedidos de certificado del formulario de Experiencia de usuario">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.solicitudes-certificado.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                Solicitudes de certificado
                @if($pendientesCert = \App\Models\SolicitudCertificado::where('estado', 'pendiente')->count())
                    <span class="ml-auto text-[11px] font-semibold rounded-full px-2 py-0.5 {{ request()->routeIs('admin.solicitudes-certificado.*') ? 'bg-white/25 text-white' : 'bg-[#222969] text-white' }}">{{ $pendientesCert }}</span>
                @endif
            </a>

            <p class="px-3.5 pt-4 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400 select-none">Configuración</p>
            <a href="{{ route('admin.contacto') }}" class="nav-item {{ request()->routeIs('admin.contacto') ? 'active-link' : 'text-gray-700' }}" title="Dirección, teléfonos, redes sociales y logos del sitio">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.contacto') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Datos de contacto y logos
            </a>

            <a href="{{ route('usuarios.index') }}" class="nav-item {{ request()->routeIs('usuarios.*') ? 'active-link' : 'text-gray-700' }}" title="Personas que pueden ingresar a este panel">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('usuarios.*') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Usuarios del admin
            </a>

            <a href="{{ route('admin.metadata') }}" class="nav-item {{ request()->routeIs('admin.metadata') ? 'active-link' : 'text-gray-700' }}">
                <svg class="w-4.5 h-4.5 shrink-0" style="{{ request()->routeIs('admin.metadata') ? '' : 'color:var(--as)' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Metadata SEO
            </a>


        </nav>

        {{-- Logout --}}
        <div class="p-3 border-t border-slate-100 shrink-0">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-primary w-full justify-center py-2.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile top header --}}
    <header class="lg:hidden fixed top-0 left-0 right-0 z-20 bg-white border-b border-slate-200 shadow-sm flex items-center justify-between px-4 py-3">
        <button @click="sidebarOpen = !sidebarOpen" class="p-1.5 rounded-lg hover:bg-slate-100 transition" aria-label="Menú">
            <svg class="w-6 h-6" style="color:var(--ap)" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <img src="{{ $contact && $contact->icono_1 ? Storage::url($contact->icono_1) : asset('img/brand/logo-header.png') }}" class="h-7 w-auto object-contain" alt="X-Urban">
        <a href="{{ url('/') }}" class="p-1.5 rounded-lg hover:bg-slate-100 transition" title="Ver sitio">
            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
    </header>

    {{-- Main --}}
    <main id="admin-main" class="lg:ml-64 min-h-screen bg-slate-50 min-w-0">
        <div class="px-5 pb-5 pt-20 lg:p-7 animate-fadeIn">
            @yield('content')
            {{ $slot ?? '' }}
        </div>
    </main>

    <script>
        // Borrado compartido por los ABM de X-Urban: DELETE + recarga si el servidor confirma
        window.xuDelete = function (url, mensaje = '¿Eliminar este registro?') {
            if (! confirm(mensaje)) return;
            fetch(url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
            })
                .then(r => r.json().then(d => ({ ok: r.ok, d })))
                .then(({ ok, d }) => ok ? window.location.reload() : alert(d.error || 'No se pudo eliminar.'))
                .catch(() => alert('No se pudo eliminar. Revisá tu conexión.'));
        };
        // <textarea data-editor="alto"> se convierte en CKEditor
        document.addEventListener('DOMContentLoaded', () => {
            if (window.CKEDITOR) document.querySelectorAll('textarea[data-editor]').forEach(t => CKEDITOR.replace(t.id, { height: +(t.dataset.editor || 200) }));
        });
    </script>

    @livewireScripts
</body>
</html>
