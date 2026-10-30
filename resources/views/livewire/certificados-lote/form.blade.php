@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn max-w-2xl">
    @include('partials.admin.encabezado', [
        'titulo' => $certificado->exists ? 'Editar certificado' : 'Cargar certificado',
        'volver' => route('admin.certificados-lote.index'),
    ])

    <form method="POST" action="{{ $certificado->exists ? route('admin.certificados-lote.update', $certificado) : route('admin.certificados-lote.store') }}" enctype="multipart/form-data"
          class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
        @csrf
        @if($certificado->exists) @method('PUT') @endif
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="cl-codigo" class="f-label">Código de producto <span class="text-red-400">*</span></label>
                <input id="cl-codigo" type="text" name="codigo" value="{{ old('codigo', $certificado->codigo) }}" required class="f-input f-input-mono" placeholder="30350001">
            </div>
            <div>
                <label for="cl-lote" class="f-label">N° de lote <span class="text-red-400">*</span></label>
                <input id="cl-lote" type="text" name="lote" value="{{ old('lote', $certificado->lote) }}" required class="f-input f-input-mono">
            </div>
            <div>
                <label for="cl-fecha" class="f-label">Fecha</label>
                <input id="cl-fecha" type="date" name="fecha" value="{{ old('fecha', $certificado->fecha?->format('Y-m-d')) }}" class="f-input">
            </div>
        </div>
        <p class="f-hint">Si el código coincide con un producto cargado, se vincula solo y en la zona privada se muestra su imagen.</p>
        @include('partials.admin.archivo', [
            'name' => 'archivo', 'label' => 'Certificado (PDF o imagen)', 'actual' => $certificado->archivo, 'imagen' => false,
            'requerido' => ! $certificado->exists, 'accept' => '.pdf,.jpg,.jpeg,.png',
            'hint' => '<b>Peso máx:</b> 10 MB',
        ])
        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">{{ $certificado->exists ? 'Guardar cambios' : 'Cargar' }}</button>
            <a href="{{ route('admin.certificados-lote.index') }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
