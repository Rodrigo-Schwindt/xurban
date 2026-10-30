{{-- Encabezado + alertas de las pantallas del admin. Params: titulo, volver (url|null), contador (int|null), accion (['url','label']|null) --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div class="flex items-center gap-3">
        @if(! empty($volver))
            <a href="{{ $volver }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition" aria-label="Volver">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
        @endif
        <h2 class="text-xl font-semibold text-slate-800">
            {{ $titulo }}
            @isset($contador)<span class="text-slate-400 font-normal text-base">({{ $contador }})</span>@endisset
        </h2>
    </div>
    @if(! empty($accion))
        <a href="{{ $accion['url'] }}" class="btn btn-primary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            {{ $accion['label'] }}
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif
