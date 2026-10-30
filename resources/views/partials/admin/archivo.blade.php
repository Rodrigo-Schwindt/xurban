{{--
    Campo de archivo con vista del actual y opción de quitarlo (el controller lee "remove_{name}").
    Params: name, label, actual (ruta en disco public|null), accept, hint, imagen (bool), requerido (bool)
--}}
@php
    $id = 'f-' . str_replace(['[', ']', '.'], '-', $name);
    $esImagen = $imagen ?? true;
@endphp
<div x-data="{ preview: null }">
    <label for="{{ $id }}" class="f-label">{{ $label }} @if($requerido ?? false)<span class="text-red-400">*</span>@endif</label>

    @if(! empty($actual))
        <div class="flex items-center gap-3 mb-2 p-2.5 bg-slate-50 rounded-lg border border-slate-200" x-show="!preview">
            @if($esImagen)
                <img src="{{ Storage::url($actual) }}" alt="" class="h-16 w-24 object-contain rounded bg-white border border-slate-100">
            @endif
            <a href="{{ Storage::url($actual) }}" target="_blank" class="text-sm text-[#222969] hover:underline truncate flex-1">Ver archivo actual</a>
            @unless($requerido ?? false)
                <label class="flex items-center gap-1.5 text-sm text-red-500 cursor-pointer shrink-0">
                    <input type="checkbox" name="remove_{{ $name }}" value="1" class="accent-red-500"> Quitar
                </label>
            @endunless
        </div>
    @endif

    <template x-if="preview">
        <img :src="preview" alt="Vista previa" class="h-24 mb-2 object-contain rounded border border-slate-200 bg-white">
    </template>

    <input id="{{ $id }}" type="file" name="{{ $name }}" accept="{{ $accept ?? ($esImagen ? 'image/*' : '') }}" class="file-input"
           @if($esImagen) @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" @endif>
    @if(! empty($hint))
        <p class="upload-hint">{!! $hint !!}</p>
    @endif
</div>
