@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn max-w-2xl">
    @include('partials.admin.encabezado', ['titulo' => 'Solicitud de certificado', 'volver' => route('admin.solicitudes-certificado.index')])

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
            <div><dt class="text-xs text-slate-400 uppercase font-semibold mb-1">Nombre</dt><dd class="text-slate-800 font-medium">{{ $solicitud->nombre }}</dd></div>
            <div><dt class="text-xs text-slate-400 uppercase font-semibold mb-1">Email</dt><dd><a href="mailto:{{ $solicitud->email }}?subject={{ rawurlencode('Certificado lote ' . $solicitud->lote) }}" class="text-[#222969] hover:underline">{{ $solicitud->email }}</a></dd></div>
            <div><dt class="text-xs text-slate-400 uppercase font-semibold mb-1">N° de lote</dt><dd class="text-slate-800 font-mono text-base">{{ $solicitud->lote }}</dd></div>
            <div><dt class="text-xs text-slate-400 uppercase font-semibold mb-1">Remito</dt><dd class="text-slate-800 font-mono text-base">{{ $solicitud->remito ?: '—' }}</dd></div>
            <div><dt class="text-xs text-slate-400 uppercase font-semibold mb-1">Recibida</dt><dd class="text-slate-800">{{ $solicitud->created_at->format('d/m/Y H:i') }}</dd></div>
            <div><dt class="text-xs text-slate-400 uppercase font-semibold mb-1">Respondida</dt><dd class="text-slate-800">{{ $solicitud->respondida_at?->format('d/m/Y H:i') ?? '—' }}</dd></div>
        </dl>

        @if($solicitud->mail_error)
            <div class="alert-error">No se pudo avisar por mail al recibirla: {{ \Illuminate\Support\Str::limit($solicitud->mail_error, 200) }}</div>
        @endif

        <form method="POST" action="{{ route('admin.solicitudes-certificado.estado', $solicitud) }}" class="flex flex-wrap items-end gap-3 pt-4 border-t border-slate-100">
            @csrf @method('PATCH')
            <div>
                <label for="sc-estado" class="f-label">Estado</label>
                <select id="sc-estado" name="estado" class="f-select">
                    @foreach(\App\Models\SolicitudCertificado::ESTADOS as $clave => $label)
                        <option value="{{ $clave }}" @selected($solicitud->estado === $clave)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Guardar estado</button>
            <a href="mailto:{{ $solicitud->email }}?subject={{ rawurlencode('Certificado lote ' . $solicitud->lote) }}" class="btn btn-ghost">Responder por mail</a>
        </form>
    </div>
</div>
@endsection
