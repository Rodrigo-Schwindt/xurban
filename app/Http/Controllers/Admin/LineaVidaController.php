<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GuardaArchivos;
use App\Http\Controllers\Controller;
use App\Models\LineaVida;
use Illuminate\Http\Request;

class LineaVidaController extends Controller
{
    use GuardaArchivos;

    public function index()
    {
        return view('livewire.lineas-vida.index', [
            'lineas' => LineaVida::ordered()->get(),
        ]);
    }

    public function create()
    {
        return view('livewire.lineas-vida.form', ['linea' => new LineaVida(['visible' => true])]);
    }

    public function store(Request $request)
    {
        $linea = new LineaVida();
        $this->guardar($request, $linea);

        return redirect()->route('admin.lineas-vida.index')->with('success', 'Línea de vida creada.');
    }

    public function edit(LineaVida $linea)
    {
        return view('livewire.lineas-vida.form', compact('linea'));
    }

    public function update(Request $request, LineaVida $linea)
    {
        $this->guardar($request, $linea);

        return redirect()->route('admin.lineas-vida.index')->with('success', 'Línea de vida actualizada.');
    }

    public function toggleDestacado(LineaVida $linea)
    {
        $linea->update(['destacado' => ! $linea->destacado]);

        return response()->json(['success' => 'Estado actualizado', 'destacado' => $linea->destacado]);
    }

    public function destroy(LineaVida $linea)
    {
        $this->borrarArchivos($linea, ['imagen']);
        $linea->delete();

        return response()->json(['success' => 'Línea de vida eliminada.']);
    }

    private function guardar(Request $request, LineaVida $linea): void
    {
        $data = $request->validate([
            'titulo'      => 'required|string|max:255',
            'subtitulo'   => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:20000',
            'orden'       => 'nullable|string|max:20',
            'imagen'      => ($linea->exists ? 'nullable' : 'required') . '|image|max:5120',
        ]);

        $linea->fill([
            'titulo'      => $data['titulo'],
            'subtitulo'   => $data['subtitulo'] ?? null,
            'descripcion' => $data['descripcion'] ?? null,
            'orden'       => $data['orden'] ?? null,
            'visible'     => $request->boolean('visible'),
            'destacado'   => $request->boolean('destacado'),
        ]);
        $this->guardarArchivo($request, $linea, 'imagen', 'lineas-vida');
        $linea->save();
    }
}
