@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @include('partials.admin.encabezado', [
        'titulo' => $documento->exists ? 'Editar documento' : 'Nuevo documento',
        'volver' => route('admin.documentos.index', ['seccion' => $documento->seccion]),
    ])

    <form method="POST" action="{{ $documento->exists ? route('admin.documentos.update', $documento) : route('admin.documentos.store') }}" enctype="multipart/form-data"
          class="bg-white border border-slate-100 rounded-xl shadow-sm p-6 space-y-5">
        @csrf
        @if($documento->exists) @method('PUT') @endif

        @php $grupo = \App\Models\Documento::seccionesDelGrupo($documento->seccion); @endphp
        @if(count($grupo) > 1)
            <div>
                <label for="doc-seccion" class="f-label">Sección <span class="text-red-400">*</span></label>
                <select id="doc-seccion" name="seccion" class="f-select">
                    @foreach($grupo as $clave => $sec)
                        <option value="{{ $clave }}" @selected(old('seccion', $documento->seccion) === $clave)>{{ $sec['label'] }}</option>
                    @endforeach
                </select>
            </div>
        @else
            <input type="hidden" name="seccion" value="{{ $documento->seccion }}">
        @endif
        <div class="grid grid-cols-4 gap-4">
            <div class="col-span-3">
                <label for="doc-titulo" class="f-label">Título <span class="text-red-400">*</span></label>
                <input id="doc-titulo" type="text" name="titulo" value="{{ old('titulo', $documento->titulo) }}" required class="f-input" placeholder="Certificados ISO 9001">
            </div>
            <div>
                <label for="doc-orden" class="f-label">Orden</label>
                <input id="doc-orden" type="text" name="orden" value="{{ old('orden', $documento->orden) }}" class="f-input f-input-mono">
            </div>
        </div>
        @include('partials.admin.archivo', [
            'name' => 'archivo', 'label' => 'Archivo', 'actual' => $documento->archivo, 'imagen' => false,
            'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.zip,.jpg,.jpeg,.png',
            'hint' => '<b>Formatos:</b> PDF, Word, Excel, ZIP o imagen &nbsp;·&nbsp; <b>Peso máx:</b> 20 MB',
        ])
        @include('partials.admin.archivo', [
            'name' => 'icono', 'label' => 'Ícono (opcional)', 'actual' => $documento->icono,
            'hint' => 'Logo del certificado (ej. TÜV). Si no se carga se usa el isotipo de X-Urban. <b>Ideal:</b> PNG con fondo transparente.',
        ])
        <label class="flex items-center gap-2.5 cursor-pointer select-none">
            <input type="checkbox" name="visible" value="1" @checked(old('visible', $documento->visible)) class="w-4 h-4 rounded accent-[#222969]">
            <span class="text-sm font-medium text-slate-700">Visible</span>
        </label>

        <div class="flex gap-3 pt-2 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">{{ $documento->exists ? 'Guardar cambios' : 'Crear' }}</button>
            <a href="{{ route('admin.documentos.index', ['seccion' => $documento->seccion]) }}" class="btn btn-ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
