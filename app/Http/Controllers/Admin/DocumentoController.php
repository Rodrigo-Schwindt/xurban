<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GuardaArchivos;
use App\Http\Controllers\Controller;
use App\Models\Documento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Documentos descargables de Calidad (público) y de Certificados / Descargas (zona privada) */
class DocumentoController extends Controller
{
    use GuardaArchivos;

    public function index(Request $request)
    {
        $seccion = array_key_exists($request->get('seccion'), Documento::SECCIONES) ? $request->get('seccion') : 'calidad';

        return view('livewire.documentos.index', [
            'seccion'    => $seccion,
            'documentos' => Documento::seccion($seccion)->ordered()->get(),
            'conteos'    => Documento::selectRaw('seccion, count(*) as total')->groupBy('seccion')->pluck('total', 'seccion'),
        ]);
    }

    public function create(Request $request)
    {
        $seccion = array_key_exists($request->get('seccion'), Documento::SECCIONES) ? $request->get('seccion') : 'calidad';

        return view('livewire.documentos.form', ['documento' => new Documento(['seccion' => $seccion, 'visible' => true])]);
    }

    public function store(Request $request)
    {
        $documento = new Documento();
        $this->guardar($request, $documento);

        return redirect()->route('admin.documentos.index', ['seccion' => $documento->seccion])->with('success', 'Documento creado.');
    }

    public function edit(Documento $documento)
    {
        return view('livewire.documentos.form', compact('documento'));
    }

    public function update(Request $request, Documento $documento)
    {
        $this->guardar($request, $documento);

        return redirect()->route('admin.documentos.index', ['seccion' => $documento->seccion])->with('success', 'Documento actualizado.');
    }

    public function destroy(Documento $documento)
    {
        $this->borrarArchivos($documento, ['archivo', 'icono']);
        $documento->delete();

        return response()->json(['success' => 'Documento eliminado.']);
    }

    private function guardar(Request $request, Documento $documento): void
    {
        $data = $request->validate([
            'seccion' => ['required', Rule::in(array_keys(Documento::SECCIONES))],
            'titulo'  => 'required|string|max:255',
            'orden'   => 'nullable|string|max:20',
            'archivo' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,zip,jpg,jpeg,png|max:20480',
            'icono'   => 'nullable|image|max:2048',
        ]);

        $documento->fill([
            'seccion' => $data['seccion'],
            'titulo'  => $data['titulo'],
            'orden'   => $data['orden'] ?? null,
            'visible' => $request->boolean('visible'),
        ]);
        $this->guardarArchivo($request, $documento, 'archivo', 'documentos');
        $this->guardarArchivo($request, $documento, 'icono', 'documentos/iconos');
        $documento->save();
    }
}
