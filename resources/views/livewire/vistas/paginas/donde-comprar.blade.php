<div class="xu-page">
    @assets
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <style>
            .xu-map .leaflet-tile-pane { filter: grayscale(1) contrast(.95) brightness(1.05); }
            .xu-map .leaflet-popup-content { font-family: Roboto, sans-serif; font-size: 14px; margin: 10px 14px; }
            .xu-map .xu-map-web { display: inline-flex; align-items: center; gap: 6px; margin-top: 4px; color: #002561; text-decoration: underline; word-break: break-all; }
            .xu-map .xu-map-web:hover { color: #222969; }
            .xu-map .xu-map-web img { flex-shrink: 0; }
        </style>
    @endassets

    <x-breadcrumb :items="[['label' => 'Distribuidores']]" />

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[63px] pb-[110px] grid grid-cols-1 min-[76.25rem]:grid-cols-[392px_1fr] gap-6">
        <h1 class="sr-only">Dónde comprar — Distribuidores</h1>

        {{-- Buscador + listado --}}
        <div class="flex flex-col min-[76.25rem]:h-[772px]">
            <label class="relative flex items-center gap-[17px]">
                <span class="sr-only">Buscar distribuidor por zona o nombre</span>
                <input type="search" wire:model.live.debounce.400ms="busqueda" placeholder="Buscar por localidad, provincia o nombre"
                       class="flex-1 min-[76.25rem]:flex-none min-[76.25rem]:w-[345px] h-[44px] border border-[#f0f0f0] rounded-[4px] pl-[10px] pr-3 text-[16px] leading-[normal] text-black placeholder-[#555] focus:outline-none focus:border-xu-blue">
                <svg class="shrink-0 w-[24px] h-[24px] text-xu-deep pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
            </label>

            <div class="xu-distributors-list mt-[23px] flex-1 overflow-y-auto pr-[10px] [scrollbar-width:thin] [scrollbar-color:#c4c4c4_#f2f2f2]">
                @forelse($distribuidores as $d)
                    <article wire:key="dist-{{ $d->id }}"
                             x-data @click="$dispatch('enfocar-distribuidor', { id: {{ $d->id }} })"
                             class="border-t border-xu-line pt-[18px] pb-[15px] cursor-pointer group">
                        <h2 class="text-[18px] leading-[normal] font-semibold uppercase text-black group-hover:text-xu-blue">{{ $d->nombre }}</h2>
                        <ul class="mt-[9px] flex flex-col text-[14px] leading-[22px] text-black">
                            @if($d->direccion || $d->localidad)
                                <li class="flex gap-[10px]">
                                    <img src="{{ asset('img/icons/pin-dark.svg') }}" alt="" width="16" height="16" class="w-[16px] h-[16px] mt-[3px] shrink-0">
                                    <span>{{ collect([$d->direccion, $d->localidad, $d->provincia])->filter()->implode(', ') }}</span>
                                </li>
                            @endif
                            @if($d->telefono)
                                <li class="flex gap-[10px]">
                                    <img src="{{ asset('img/icons/phone-dark.svg') }}" alt="" width="16" height="16" class="w-[16px] h-[16px] mt-[3px] shrink-0">
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $d->telefono) }}" @click.stop class="hover:text-xu-blue">{{ $d->telefono }}</a>
                                </li>
                            @endif
                            @if($d->email)
                                <li class="flex gap-[10px]">
                                    <img src="{{ asset('img/icons/mail-dark.svg') }}" alt="" width="16" height="16" class="w-[16px] h-[16px] mt-[3px] shrink-0">
                                    <a href="mailto:{{ $d->email }}" @click.stop class="hover:text-xu-blue break-all">{{ $d->email }}</a>
                                </li>
                            @endif
                            @if($d->web)
                                <li class="flex gap-[10px]">
                                    {{-- 14px sin margen interno: centrado en la columna de 16px de los otros íconos --}}
                                    <img src="{{ asset('img/icons/web-dark.svg') }}" alt="" width="14" height="14" class="w-[14px] h-[14px] mx-[1px] mt-[4px] shrink-0">
                                    <a href="{{ $d->web_url }}" target="_blank" rel="noopener" @click.stop class="hover:text-xu-blue break-all">{{ $d->web }}</a>
                                </li>
                            @endif
                        </ul>
                    </article>
                @empty
                    <p class="border-t border-xu-line py-8 text-[15px] text-xu-text">No encontramos distribuidores para esa búsqueda.</p>
                @endforelse

                @if($distribuidores->count() < $total)
                    <button type="button" wire:click="cargarMas" class="w-full border-t border-xu-line py-[22px] text-[16px] text-black hover:text-xu-blue cursor-pointer">
                        <span wire:loading.remove wire:target="cargarMas">Cargar más resultados</span>
                        <span wire:loading wire:target="cargarMas">Cargando…</span>
                    </button>
                @endif
            </div>
        </div>

        {{-- Mapa (OpenStreetMap; no necesita API key) --}}
        <div wire:ignore
             x-data="{
                map: null, capa: null, marcadores: {},
                init() {
                    const arrancar = () => {
                        if (! window.L) return setTimeout(arrancar, 80);
                        this.map = L.map(this.$refs.mapa, { scrollWheelZoom: false }).setView([-34.6, -58.42], 11);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19, attribution: '&copy; OpenStreetMap'
                        }).addTo(this.map);
                        this.pintar(@js($puntos));
                    };
                    arrancar();
                },
                pintar(puntos) {
                    if (this.capa) this.capa.remove();
                    this.marcadores = {};
                    const icono = L.icon({ iconUrl: '{{ asset('img/icons/map-pin-lg.svg') }}', iconSize: [34, 34], iconAnchor: [17, 32], popupAnchor: [0, -28] });
                    // El globo se arma con nodos del DOM (textContent): sin HTML armado a mano ni comillas que escapar
                    const nodo = (tag, props = {}) => Object.assign(document.createElement(tag), props);
                    this.capa = L.featureGroup(puntos.map(p => {
                        const globo = nodo('div');
                        globo.append(nodo('strong', { textContent: p.nombre }));
                        if (p.direccion) globo.append(nodo('div', { textContent: p.direccion }));
                        // Web clickeable (solo http/https)
                        if (p.web && /^https?:\/\//i.test(p.web_url || '')) {
                            const link = nodo('a', { href: p.web_url, target: '_blank', rel: 'noopener', className: 'xu-map-web' });
                            link.append(nodo('img', { src: '{{ asset('img/icons/web-dark.svg') }}', alt: '', width: 12, height: 12 }));
                            link.append(p.web.replace(/^https?:\/\//i, '').replace(/\/$/, ''));
                            globo.append(link);
                        }
                        const m = L.marker([p.lat, p.lng], { icon: icono, title: p.nombre }).bindPopup(globo);
                        this.marcadores[p.id] = m;
                        return m;
                    })).addTo(this.map);
                    if (puntos.length) this.map.fitBounds(this.capa.getBounds(), { padding: [40, 40], maxZoom: 14 });
                },
                enfocar(id) {
                    const m = this.marcadores[id];
                    if (! m) return;
                    this.map.flyTo(m.getLatLng(), 15, { duration: .6 });
                    m.openPopup();
                }
             }"
             @distribuidores-filtrados.window="pintar($event.detail.puntos)"
             @enfocar-distribuidor.window="enfocar($event.detail.id)"
             class="xu-map h-[420px] min-[76.25rem]:h-[769px] min-[76.25rem]:mt-[3px] rounded-[4px] overflow-hidden bg-slate-100 z-0">
            <div x-ref="mapa" class="size-full"></div>
        </div>
    </section>
</div>
