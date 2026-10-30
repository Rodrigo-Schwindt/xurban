<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GuardaArchivos;
use App\Http\Controllers\Controller;
use App\Models\CertificadoLote;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Certificados de calidad por lote (los busca el distribuidor por código + lote) */
class CertificadoLoteController extends Controller
{
    use GuardaArchivos;

    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $certificados = CertificadoLote::with('product')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('codigo', 'like', '%' . CertificadoLote::normalizar($search) . '%')
                ->orWhere('lote', 'like', '%' . CertificadoLote::normalizar($search) . '%')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('livewire.certificados-lote.index', compact('certificados', 'search'));
    }

    public function create()
    {
        return view('livewire.certificados-lote.form', ['certificado' => new CertificadoLote()]);
    }

    public function store(Request $request)
    {
        $certificado = new CertificadoLote();
        $this->guardar($request, $certificado);

        return redirect()->route('admin.certificados-lote.index')->with('success', 'Certificado cargado.');
    }

    public function edit(CertificadoLote $certificado)
    {
        return view('livewire.certificados-lote.form', compact('certificado'));
    }

    public function update(Request $request, CertificadoLote $certificado)
    {
        $this->guardar($request, $certificado);

        return redirect()->route('admin.certificados-lote.index')->with('success', 'Certificado actualizado.');
    }

    public function destroy(CertificadoLote $certificado)
    {
        $this->borrarArchivos($certificado, ['archivo']);
        $certificado->delete();

        return response()->json(['success' => 'Certificado eliminado.']);
    }

    private function guardar(Request $request, CertificadoLote $certificado): void
    {
        // Se comparan normalizados (sin espacios, en mayúsculas) para que la búsqueda sea tolerante
        $request->merge([
            'codigo' => CertificadoLote::normalizar($request->codigo),
            'lote'   => CertificadoLote::normalizar($request->lote),
        ]);

        $data = $request->validate([
            'codigo'  => 'required|string|max:60',
            'lote'    => ['required', 'string', 'max:100', Rule::unique('certificados_lote')->where('codigo', $request->codigo)->ignore($certificado->id)],
            'fecha'   => 'nullable|date',
            'archivo' => ($certificado->exists ? 'nullable' : 'required') . '|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], ['lote.unique' => 'Ya hay un certificado cargado para ese código y lote.']);

        $certificado->fill([
            'codigo'     => $data['codigo'],
            'lote'       => $data['lote'],
            'fecha'      => $data['fecha'] ?? null,
            'product_id' => Product::where('codigo', $data['codigo'])->value('id'),
        ]);
        $this->guardarArchivo($request, $certificado, 'archivo', 'certificados');
        $certificado->save();
    }
}
