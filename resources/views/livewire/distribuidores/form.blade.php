@extends('layouts.admin')
@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<div class="space-y-6 animate-fadeIn max-w-5xl">
    @include('partials.admin.encabezado', [
        'titulo' => $distribuidor->exists ? 'Editar distribuidor' : 'Nuevo distribuidor',
        'volver' => route('admin.distribuidores.index'),
    ])

    <form method="POST" action="{{ $distribuidor->exists ? route('admin.distribuidores.update', $distribuidor) : route('admin.distribuidores.store') }}"
          class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 grid grid-cols-1 lg:grid-cols-2 gap-6"
          x-data="mapaDistribuidor({{ json_encode(['lat' => old('lat', $distribuidor->lat), 'lng' => old('lng', $distribuidor->lng)]) }})">
        @csrf
        @if($distribuidor->exists) @method('PUT') @endif

        <div class="space-y-5">
            <div class="grid grid-cols-4 gap-4">
                <div class="col-span-3">
                    <label for="d-nombre" class="f-label">Nombre <span class="text-red-400">*</span></label>
                    <input id="d-nombre" type="text" name="nombre" value="{{ old('nombre', $distribuidor->nombre) }}" required class="f-input">
                </div>
                <div>
                    <label for="d-orden" class="f-label">Orden</label>
                    <input id="d-orden" type="text" name="orden" value="{{ old('orden', $distribuidor->orden) }}" class="f-input f-input-mono">
                </div>
            </div>
            <div>
                <label for="d-direccion" class="f-label">Dirección</label>
                <input id="d-direccion" type="text" name="direccion" x-ref="direccion" value="{{ old('direccion', $distribuidor->direccion) }}" class="f-input" placeholder="Av. Caseros 1980">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="d-localidad" class="f-label">Localidad</label>
                    <input id="d-localidad" type="text" name="localidad" x-ref="localidad" value="{{ old('localidad', $distribuidor->localidad) }}" class="f-input">
                </div>
                <div>
                    <label for="d-provincia" class="f-label">Provincia</label>
                    <input id="d-provincia" type="text" name="provincia" x-ref="provincia" value="{{ old('provincia', $distribuidor->provincia) }}" class="f-input">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="d-telefono" class="f-label">Teléfono</label>
                    <input id="d-telefono" type="text" name="telefono" value="{{ old('telefono', $distribuidor->telefono) }}" class="f-input">
                </div>
                <div>
                    <label for="d-email" class="f-label">Email</label>
                    <input id="d-email" type="email" name="email" value="{{ old('email', $distribuidor->email) }}" class="f-input">
                </div>
            </div>
            <div>
                <label for="d-web" class="f-label">Sitio web</label>
                <input id="d-web" type="text" name="web" value="{{ old('web', $distribuidor->web) }}" class="f-input" placeholder="www.ejemplo.com.ar">
            </div>
            <label class="flex items-center gap-2.5 cursor-pointer select-none">
                <input type="checkbox" name="visible" value="1" @checked(old('visible', $distribuidor->visible)) class="w-4 h-4 rounded accent-[#222969]">
                <span class="text-sm font-medium text-slate-700">Visible en "Dónde comprar"</span>
            </label>
        </div>

        {{-- Ubicación en el mapa --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <span class="sec-label">Ubicación en el mapa</span>
                <button type="button" @click="buscar()" class="btn btn-ghost btn-xs" :disabled="buscando">
                    <span x-text="buscando ? 'Buscando…' : 'Ubicar por dirección'"></span>
                </button>
            </div>
            <div x-ref="mapa" class="h-[320px] rounded-lg border border-slate-200 overflow-hidden z-0"></div>
            <p class="f-hint" x-text="aviso || 'Hacé clic en el mapa o arrastrá el pin para ajustar la ubicación.'"></p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="d-lat" class="f-label">Latitud</label>
                    <input id="d-lat" type="text" name="lat" x-model="lat" @change="mover()" class="f-input f-input-mono" placeholder="-34.6037">
                </div>
                <div>
                    <label for="d-lng" class="f-label">Longitud</label>
                    <input id="d-lng" type="text" name="lng" x-model="lng" @change="mover()" class="f-input f-input-mono" placeholder="-58.3816">
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">{{ $distribuidor->exists ? 'Guardar cambios' : 'Crear' }}</button>
            <a href="{{ route('admin.distribuidores.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>

<script>
function mapaDistribuidor(inicial) {
    return {
        lat: inicial.lat ?? '', lng: inicial.lng ?? '', map: null, pin: null, buscando: false, aviso: '',
        init() {
            const centro = this.lat && this.lng ? [this.lat, this.lng] : [-34.6037, -58.3816];
            this.map = L.map(this.$refs.mapa).setView(centro, this.lat ? 15 : 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(this.map);
            if (this.lat && this.lng) this.ponerPin(this.lat, this.lng);
            this.map.on('click', e => this.ponerPin(e.latlng.lat, e.latlng.lng));
        },
        ponerPin(lat, lng) {
            this.lat = (+lat).toFixed(7); this.lng = (+lng).toFixed(7);
            if (this.pin) { this.pin.setLatLng([lat, lng]); return; }
            this.pin = L.marker([lat, lng], { draggable: true }).addTo(this.map);
            this.pin.on('dragend', e => { const p = e.target.getLatLng(); this.lat = p.lat.toFixed(7); this.lng = p.lng.toFixed(7); });
        },
        mover() {
            if (this.lat === '' || this.lng === '' || isNaN(+this.lat) || isNaN(+this.lng)) return;
            this.ponerPin(this.lat, this.lng); this.map.setView([this.lat, this.lng], 15);
        },
        // Geocodificación con Nominatim (OpenStreetMap): sin API key, uso moderado
        async buscar() {
            const q = [this.$refs.direccion.value, this.$refs.localidad.value, this.$refs.provincia.value, 'Argentina'].filter(Boolean).join(', ');
            if (! this.$refs.direccion.value) { this.aviso = 'Completá la dirección primero.'; return; }
            this.buscando = true; this.aviso = '';
            try {
                const r = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q), { headers: { 'Accept-Language': 'es' } });
                const [res] = await r.json();
                if (res) { this.ponerPin(res.lat, res.lon); this.map.setView([res.lat, res.lon], 16); this.aviso = 'Ubicación encontrada. Verificá que el pin esté bien ubicado.'; }
                else this.aviso = 'No encontramos esa dirección. Ubicala con un clic en el mapa.';
            } catch (e) { this.aviso = 'No se pudo consultar el mapa. Ubicala con un clic.'; }
            this.buscando = false;
        },
    };
}
</script>
@endsection
