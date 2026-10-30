@extends('layouts.admin')

@section('content')
<div class="animate-fadeIn space-y-6">

    <h2 class="text-xl font-semibold text-slate-800">Contacto &amp; Configuración</h2>

    <form id="contact-form" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- Banners --}}
        <div class="grid grid-cols-1 md:grid-cols-1 gap-6">

            {{-- Banner Contacto --}}
            <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
                <span class="sec-label">Banner — Contacto</span>

                @if($contact && $contact->image_banner)
                    <img id="preview-contact-banner" src="{{ Storage::url($contact->image_banner) }}" alt="Banner Contacto"
                         class="w-full max-h-40 object-cover rounded-lg border border-slate-200">
                @else
                    <div id="placeholder-contact-banner" class="upload-zone">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p>Sin imagen</p>
                    </div>
                    <img id="preview-contact-banner" class="hidden w-full max-h-40 object-cover rounded-lg border border-slate-200" alt="Banner Contacto">
                @endif

                <div class="flex gap-2 flex-wrap items-center">
                    <label for="file-contact-banner" class="btn btn-primary btn-sm cursor-pointer">
                        {{ $contact && $contact->image_banner ? 'Cambiar' : 'Subir banner' }}
                    </label>
                    <input id="file-contact-banner" type="file" name="image_banner" accept="image/*" class="hidden"
                           onchange="
                               const f=this.files[0]; if(!f) return;
                               const r=new FileReader();
                               r.onload=e=>{
                                   const p=document.getElementById('preview-contact-banner');
                                   const ph=document.getElementById('placeholder-contact-banner');
                                   p.src=e.target.result; p.classList.remove('hidden');
                                   if(ph) ph.classList.add('hidden');
                               };
                               r.readAsDataURL(f);
                           ">
                    @if($contact && $contact->image_banner)
                    <button type="button" class="btn btn-danger btn-sm"
                            onclick="if(confirm('¿Eliminar banner?')){this.form.appendChild(Object.assign(document.createElement('input'),{type:'hidden',name:'remove_image_banner',value:'1'}));this.form.submit();}">
                        Eliminar
                    </button>
                    @endif
                </div>
                <p class="upload-hint"><b>Tamaño ideal:</b> 1360×400 px &nbsp;·&nbsp; <b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Peso máx:</b> 3 MB</p>
            </div>

            {{-- Banner Productos --}}
            {{-- <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
                <span class="sec-label">Banner — Productos</span>

                @if($contact && $contact->image_banner_productos)
                    <img src="{{ Storage::url($contact->image_banner_productos) }}" alt="Banner Productos"
                         class="w-full max-h-40 object-cover rounded-lg border border-slate-200">
                @else
                    <div class="upload-zone">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p>Sin imagen</p>
                    </div>
                @endif

                <div class="flex gap-2 flex-wrap">
                    <label for="file-banner-productos" class="btn btn-primary btn-sm cursor-pointer">
                        {{ $contact && $contact->image_banner_productos ? 'Cambiar' : 'Subir banner' }}
                    </label>
                    <input id="file-banner-productos" type="file" name="image_banner_productos" accept="image/*" class="hidden">
                    @if($contact && $contact->image_banner_productos)
                    <button type="button" class="btn btn-danger btn-sm"
                            onclick="if(confirm('¿Eliminar banner?')){this.form.appendChild(Object.assign(document.createElement('input'),{type:'hidden',name:'remove_image_banner_productos',value:'1'}));this.form.submit();}">
                        Eliminar
                    </button>
                    @endif
                </div>
                <p class="upload-hint"><b>Tamaño ideal:</b> 1360×400 px &nbsp;·&nbsp; <b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Peso máx:</b> 3 MB</p>
            </div> --}}
        </div>

        {{-- Logos --}}
        

        {{-- Info de contacto --}}
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-4">
            <span class="sec-label">Información de contacto</span>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="f-label" for="direction_adm">Dirección</label>
                    <input type="text" id="direction_adm" name="direction_adm" value="{{ $contact->direction_adm ?? '' }}" class="f-input">
                </div>
                <div>
                    <label class="f-label" for="wssp">WhatsApp flotante</label>
                    <input type="text" id="wssp" name="wssp" value="{{ $contact->wssp ?? '' }}" class="f-input" placeholder="5491112345678">
                </div>
                <div>
                    <label class="f-label" for="phone_amd">Teléfono</label>
                    <input type="text" id="phone_amd" name="phone_amd" value="{{ $contact->phone_amd ?? '' }}" class="f-input">
                </div>
                <div>
                    <label class="f-label" for="mail_adm">Email</label>
                    <input type="email" id="mail_adm" name="mail_adm" value="{{ $contact->mail_adm ?? '' }}" class="f-input">
                </div>
                <div>
                    <label class="f-label" for="horario">Horario de atención</label>
                    <input type="text" id="horario" name="horario" value="{{ $contact->horario ?? '' }}" class="f-input" placeholder="Lunes a Viernes: 8hs a 18hs">
                </div>
                <div class="md:col-span-2">
                    <label class="f-label" for="maps_adm">Link de Google Maps (dirección)</label>
                    <input type="url" id="maps_adm" name="maps_adm" value="{{ $contact->maps_adm ?? '' }}" class="f-input" placeholder="https://maps.app.goo.gl/...">
                </div>
            </div>
        </div>

        {{-- Redes sociales --}}
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-4">
            <span class="sec-label">Redes sociales</span>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach(['facebook' => 'Facebook', 'insta' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'] as $key => $label)
                <div>
                    <label class="f-label" for="rs_{{ $key }}">{{ $label }}</label>
                    <input type="url" id="rs_{{ $key }}" name="{{ $key }}" value="{{ $contact->$key ?? '' }}" class="f-input" placeholder="https://…">
                </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-4">
            <span class="sec-label">Logos del sitio</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @php
                    $iconTitles = [1 => 'Logo Principal (Nav)', 2 => 'Logo con Banner', 3 => 'Logo Footer'];
                @endphp
                @foreach([1,2,3] as $i)
                @php $icon = "icono_$i"; @endphp
                <div class="flex flex-col items-center gap-3 p-4 border border-slate-200 rounded-xl bg-slate-50/50">
                    <p class="text-sm font-medium text-slate-600 text-center">{{ $iconTitles[$i] }}</p>

                    @if($contact?->$icon)
                        <img id="preview_icono_{{ $i }}" src="{{ Storage::url($contact->$icon) }}" alt="{{ $iconTitles[$i] }}"
                             class="max-w-[160px] max-h-[100px] object-contain">
                    @else
                        <div id="preview_icono_{{ $i }}_placeholder" class="w-36 h-24 border-2 border-dashed border-slate-200 rounded-xl flex items-center justify-center bg-white">
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <img id="preview_icono_{{ $i }}" class="hidden max-w-[160px] max-h-[100px] object-contain" alt="{{ $iconTitles[$i] }}">
                    @endif

                    <input type="file" id="icono_{{ $i }}_temp" name="icono_{{ $i }}_temp" class="hidden" accept="image/*">
                    <div class="flex gap-2">
                        <button type="button" onclick="document.getElementById('icono_{{ $i }}_temp').click()" class="btn btn-primary btn-xs">
                            + Subir
                        </button>
                        @if($contact?->$icon)
                        <button type="button" onclick="removeIcono({{ $i }})" class="btn btn-danger btn-xs">Eliminar</button>
                        @endif
                    </div>
                    <p class="upload-hint text-center">
                        <b>Fondo transparente*</b><br>
                        <b>Formatos:</b> PNG, SVG, WebP<br>
                        <b>Tamaño:</b> 400×200 px &nbsp;·&nbsp; <b>Máx:</b> 2 MB
                    </p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Mapa --}}
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
            <span class="sec-label">Embed del mapa (iframe)</span>
            <textarea name="frame_adm" id="frame_adm" rows="5"
                      class="f-textarea font-mono text-xs" placeholder="<iframe src=&quot;...&quot;></iframe>">{{ $contact->frame_adm ?? '' }}</textarea>
            @if($contact?->frame_adm)
            <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50 mt-2">
                {!! $contact->frame_adm !!}
            </div>
            @endif
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn btn-primary px-8">Guardar Cambios</button>
        </div>
    </form>
</div>

<script>
function showToast(message, type = "success") {
    const toast = document.createElement("div");
    toast.className = `fixed top-5 right-5 z-50 px-4 py-3 rounded-xl shadow-lg text-white text-sm font-medium ${type === "success" ? "bg-green-600" : "bg-red-500"}`;
    toast.innerText = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}

document.querySelectorAll('input[type=file][name^="icono_"]').forEach(input => {
    input.addEventListener('change', e => {
        if (!e.target.files.length) return;
        const num = input.id.match(/icono_(\d+)_temp/)?.[1];
        if (!num) return;
        const preview = document.getElementById('preview_icono_' + num);
        const placeholder = document.getElementById('preview_icono_' + num + '_placeholder');
        preview.src = URL.createObjectURL(e.target.files[0]);
        preview.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');
    });
});

document.getElementById("contact-form").addEventListener("submit", function(e) {
    e.preventDefault();
    fetch("{{ route('admin.contacto.save') }}", {
        method: "POST",
        headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
        body: new FormData(this)
    })
    .then(async res => {
        const out = await res.text();
        if (!res.ok) { showToast("Error al guardar", "error"); return; }
        showToast("Cambios guardados correctamente");
        setTimeout(() => location.reload(), 1000);
    })
    .catch(() => showToast("Error de conexión", "error"));
});

function removeIcono(i) {
    if (!confirm("¿Eliminar este logo?")) return;
    const body = new FormData();
    body.append("remove_icono_" + i, "1");
    fetch("{{ route('admin.contacto.save') }}", { method: "POST", headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" }, body })
    .then(() => { showToast("Logo eliminado"); location.reload(); });
}
</script>
@endsection
