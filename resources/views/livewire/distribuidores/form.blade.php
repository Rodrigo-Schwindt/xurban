@extends('layouts.admin')
@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', [
        'titulo' => $distribuidor->exists ? 'Editar distribuidor' : 'Nuevo distribuidor',
        'volver' => route('admin.distribuidores.index'),
    ])

    <form method="POST" action="{{ $distribuidor->exists ? route('admin.distribuidores.update', $distribuidor) : route('admin.distribuidores.store') }}"
          class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 grid grid-cols-1 lg:grid-cols-2 gap-6"
          x-data="mapaDistribuidor({{ json_encode(['lat' => old('lat', $distribuidor->lat), 'lng' => old('lng', $distribuidor->lng)]) }})"
          @submit="alEnviar()">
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
                <input id="d-direccion" type="text" name="direccion" x-ref="direccion" @input="direccionCambio()" value="{{ old('direccion', $distribuidor->direccion) }}" class="f-input" placeholder="Av. Caseros 1980">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="d-localidad" class="f-label">Localidad</label>
                    <input id="d-localidad" type="text" name="localidad" x-ref="localidad" @input="direccionCambio()" value="{{ old('localidad', $distribuidor->localidad) }}" class="f-input">
                </div>
                <div>
                    <label for="d-provincia" class="f-label">Provincia</label>
                    <input id="d-provincia" type="text" name="provincia" x-ref="provincia" @input="direccionCambio()" value="{{ old('provincia', $distribuidor->provincia) }}" class="f-input">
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

        {{-- Ubicación en el mapa: "Generar" busca la dirección; el pin se ajusta arrastrándolo. Sin generar, se ubica sola al guardar --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-3">
                <span class="sec-label">Ubicación en el mapa</span>
                <button type="button" @click="generar()" class="btn btn-primary btn-sm" :disabled="buscando">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span x-text="buscando ? 'Buscando…' : 'Generar ubicación por dirección'"></span>
                </button>
            </div>
            <div x-ref="mapa" class="h-[320px] rounded-lg border border-slate-200 overflow-hidden z-0"></div>
            <p class="text-sm" :class="tipoAviso === 'error' ? 'text-red-600' : (tipoAviso === 'alerta' ? 'text-amber-700' : 'text-slate-500')"
               x-text="aviso || 'Completá la dirección y la localidad y tocá “Generar ubicación por dirección”. Después arrastrá el pin (o hacé clic en el mapa) para ajustarlo. Si guardás sin generar, se ubica sola.'"></p>
            <details @if($errors->has('lat') || $errors->has('lng')) open @endif>
                <summary class="cursor-pointer text-xs text-slate-500 hover:text-slate-700 select-none">Coordenadas (opcional)</summary>
                <div class="mt-3 grid grid-cols-2 gap-4">
                    <div>
                        <label for="d-lat" class="f-label">Latitud</label>
                        <input id="d-lat" type="text" name="lat" x-model="lat" @change="mover()" class="f-input f-input-mono" placeholder="-34.6037">
                        @error('lat') <p class="f-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="d-lng" class="f-label">Longitud</label>
                        <input id="d-lng" type="text" name="lng" x-model="lng" @change="mover()" class="f-input f-input-mono" placeholder="-58.3816">
                        @error('lng') <p class="f-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </details>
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
        lat: inicial.lat ?? '', lng: inicial.lng ?? '', map: null, pin: null, buscando: false, aviso: '', tipoAviso: '',
        // La dirección cambió después de ubicar el pin y no se volvió a generar ni se movió el pin
        desactualizado: false,
        init() {
            const centro = this.lat && this.lng ? [this.lat, this.lng] : [-34.6037, -58.3816];
            this.map = L.map(this.$refs.mapa).setView(centro, this.lat ? 15 : 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(this.map);
            if (this.lat && this.lng) this.ponerPin(this.lat, this.lng);
            this.map.on('click', e => { this.ponerPin(e.latlng.lat, e.latlng.lng); this.avisar('Pin ubicado a mano. Guardá para confirmar la ubicación.'); });
        },
        avisar(texto, tipo = '') { this.aviso = texto; this.tipoAviso = tipo; },
        ponerPin(lat, lng) {
            this.lat = (+lat).toFixed(7); this.lng = (+lng).toFixed(7);
            this.desactualizado = false;
            if (this.pin) { this.pin.setLatLng([lat, lng]); return; }
            this.pin = L.marker([lat, lng], { draggable: true }).addTo(this.map);
            this.pin.on('dragend', e => {
                const p = e.target.getLatLng();
                this.lat = p.lat.toFixed(7); this.lng = p.lng.toFixed(7);
                this.desactualizado = false;
                this.avisar('Pin ajustado. Guardá para confirmar la ubicación.');
            });
        },
        mover() {
            if (this.lat === '' || this.lng === '' || isNaN(+this.lat) || isNaN(+this.lng)) return;
            this.ponerPin(this.lat, this.lng); this.map.setView([this.lat, this.lng], 15);
        },
        direccionCambio() {
            if (this.pin && ! this.desactualizado) {
                this.desactualizado = true;
                this.avisar('Cambiaste la dirección: tocá “Generar ubicación por dirección” para mover el pin. Si guardás así, se vuelve a ubicar sola.', 'alerta');
            }
        },
        async generar() {
            const d = { direccion: this.$refs.direccion.value.trim(), localidad: this.$refs.localidad.value.trim(), provincia: this.$refs.provincia.value.trim() };
            if (! d.direccion && ! d.localidad) { this.avisar('Completá la dirección y la localidad primero.', 'error'); return; }
            this.buscando = true;
            this.avisar('Buscando la dirección…');
            try {
                const r = await fetch('{{ route('admin.distribuidores.geocodificar') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: JSON.stringify(d),
                });
                const res = await r.json();
                if (r.ok && res.lat) {
                    this.ponerPin(res.lat, res.lng);
                    this.map.setView([res.lat, res.lng], res.aproximada ? 13 : 17);
                    this.avisar(res.aproximada
                        ? 'No encontramos la calle exacta: el pin quedó en la localidad. Arrastralo hasta el lugar correcto.'
                        : 'Ubicación encontrada. Si hace falta, arrastrá el pin para ajustarlo y después guardá.', res.aproximada ? 'alerta' : '');
                } else {
                    this.avisar(res.error || 'No encontramos esa dirección. Ubicala con un clic en el mapa.', 'error');
                }
            } catch (e) {
                this.avisar('No se pudo consultar el mapa. Ubicala con un clic.', 'error');
            }
            this.buscando = false;
        },
        // Dirección cambiada sin regenerar: se mandan las coordenadas vacías y el servidor la ubica con la dirección nueva
        alEnviar() {
            // Se vacían los inputs directamente: x-model actualiza el DOM después y el formulario ya se habría enviado
            if (this.desactualizado) { this.lat = ''; this.lng = ''; document.getElementById('d-lat').value = ''; document.getElementById('d-lng').value = ''; }
        },
    };
}
</script>
@endsection
