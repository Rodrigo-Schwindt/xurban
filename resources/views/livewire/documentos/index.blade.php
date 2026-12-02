@extends('layouts.admin')
@section('content')
<div class="space-y-6 animate-fadeIn">
    @php $privada = \App\Models\Documento::esPrivada($seccion); $grupo = \App\Models\Documento::seccionesDelGrupo($seccion); @endphp
    @include('partials.admin.encabezado', [
        'titulo' => $privada ? 'Descargas y certificados generales (zona privada)' : 'Calidad — Documentos descargables',
        'accion' => ['url' => route('admin.documentos.create', ['seccion' => $seccion]), 'label' => 'Nuevo documento'],
    ])

    {{-- Pestañas por sección (solo si el grupo tiene más de una: Certificados / Descargas) --}}
    @if(count($grupo) > 1)
    <div class="flex flex-wrap gap-2">
        @foreach($grupo as $clave => $sec)
            <a href="{{ route('admin.documentos.index', ['seccion' => $clave]) }}"
               class="btn btn-sm {{ $seccion === $clave ? 'btn-primary' : 'btn-ghost' }}">
                {{ $sec['label'] }} <span class="opacity-70">({{ $conteos[$clave] ?? 0 }})</span>
            </a>
        @endforeach
    </div>
    @endif
    <p class="text-sm text-slate-500">
        @if(\App\Models\Documento::SECCIONES[$seccion]['privada'])
            Solo los ven los distribuidores logueados en la zona privada.
        @else
            Se muestran en la página pública de <a href="{{ route('calidad') }}" target="_blank" class="text-[#222969] hover:underline">Calidad</a>, debajo del texto. El texto y la imagen se editan en <a href="{{ route('admin.paginas.edit', 'calidad') }}" class="text-[#222969] hover:underline">Calidad → Contenido</a>.
        @endif
        Los documentos de cada producto (ficha técnica, instructivo, etc.) se cargan en la ficha del producto.
    </p>

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-slate-700">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-400 uppercase border-b border-slate-100">
                <tr>
                    <th class="px-4 py-3 text-center w-20">Orden</th>
                    <th class="px-4 py-3 text-center w-20">Ícono</th>
                    <th class="px-4 py-3 text-left">Título</th>
                    <th class="px-4 py-3 text-center w-28">Archivo</th>
                    <th class="px-4 py-3 text-center w-24 hidden sm:table-cell">Visible</th>
                    <th class="px-4 py-3 text-center w-32">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($documentos as $doc)
                <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3 text-center font-mono text-slate-500">{{ $doc->orden ?? '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <img src="{{ $doc->icono ? Storage::url($doc->icono) : asset('img/brand/icono-x.png') }}" alt="" class="h-9 w-12 object-contain mx-auto">
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $doc->titulo }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($doc->archivo)
                            <a href="{{ Storage::url($doc->archivo) }}" target="_blank" class="text-[#222969] hover:underline text-xs">Ver</a>
                        @else
                            <span class="text-xs text-amber-600" title="Sin archivo: en el sitio se muestra pero no se puede descargar">Falta</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center hidden sm:table-cell">{{ $doc->visible ? '✅' : '—' }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-3">
                            <a href="{{ route('admin.documentos.edit', $doc) }}" class="tbl-edit" title="Editar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </a>
                            <button type="button" onclick="xuDelete('{{ route('admin.documentos.destroy', $doc) }}', '¿Eliminar este documento?')" class="tbl-del cursor-pointer" title="Eliminar">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">No hay documentos en esta sección.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
