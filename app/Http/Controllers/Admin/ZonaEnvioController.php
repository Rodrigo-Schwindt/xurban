<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ZonaEnvio;
use Illuminate\Http\Request;

/** Zonas de envío de la tienda (se administran dentro de la pantalla de configuración de la tienda) */
class ZonaEnvioController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.tienda.config');
    }

    public function store(Request $request)
    {
        ZonaEnvio::create($this->datos($request));

        return redirect()->route('admin.tienda.config')->with('success', 'Zona de envío agregada.');
    }

    public function update(Request $request, ZonaEnvio $zona)
    {
        $zona->update($this->datos($request));

        return redirect()->route('admin.tienda.config')->with('success', 'Zona de envío actualizada.');
    }

    public function destroy(ZonaEnvio $zona)
    {
        $zona->delete();

        return response()->json(['success' => 'Zona eliminada.']);
    }

    private function datos(Request $request): array
    {
        $data = $request->validate([
            'nombre'   => 'required|string|max:120',
            'cp_desde' => 'required|integer|min:1000|max:9999',
            'cp_hasta' => 'required|integer|min:1000|max:9999|gte:cp_desde',
            'costo'    => 'required|numeric|min:0',
            'demora'   => 'nullable|string|max:120',
        ], [
            'cp_hasta.gte' => 'El CP "hasta" tiene que ser mayor o igual al CP "desde".',
        ]);

        return $data + ['activo' => $request->boolean('activo')];
    }
}
