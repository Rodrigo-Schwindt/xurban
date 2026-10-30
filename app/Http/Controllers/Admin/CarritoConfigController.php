<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarritoConfig;
use Illuminate\Http\Request;

class CarritoConfigController extends Controller
{
    public function index()
    {
        $config = CarritoConfig::first() ?? new CarritoConfig();
        return view('livewire.carrito.config', compact('config'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'informacion'       => 'nullable|string',
            'escribenos'        => 'nullable|string|max:500',
            'info_pagos_titulo' => 'nullable|string|max:255',
            'info_pagos'        => 'nullable|string',
            'iva'           => 'nullable|numeric|min:0|max:100',
            'entrega_nombre'   => 'nullable|array',
            'entrega_nombre.*' => 'nullable|string|max:120',
            'entrega_costo'    => 'nullable|array',
            'entrega_costo.*'  => 'nullable|numeric|min:0',
            'pago_nombre'      => 'nullable|array',
            'pago_nombre.*'    => 'nullable|string|max:120',
            'pago_descuento'   => 'nullable|array',
            'pago_descuento.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $tiposEntrega = $this->mapFilas(
            $request->input('entrega_nombre', []),
            $request->input('entrega_costo', []),
            'costo'
        );

        $formasPago = $this->mapFilas(
            $request->input('pago_nombre', []),
            $request->input('pago_descuento', []),
            'descuento'
        );

        $config = CarritoConfig::first() ?? new CarritoConfig();
        $config->informacion       = $request->informacion;
        $config->escribenos        = $request->escribenos;
        $config->info_pagos_titulo = $request->info_pagos_titulo;
        $config->info_pagos        = $request->info_pagos;
        $config->iva           = $request->iva ?? 21;
        $config->tipos_entrega = $tiposEntrega;
        $config->formas_pago   = $formasPago;
        $config->save();

        return redirect()->route('admin.carrito-config')->with('success', 'Configuración guardada exitosamente');
    }

    /**
     * Combina los arrays de nombres y valores en una lista de filas,
     * descartando las que no tienen nombre.
     */
    private function mapFilas(array $nombres, array $valores, string $claveValor): array
    {
        $filas = [];
        foreach ($nombres as $i => $nombre) {
            $nombre = trim((string) $nombre);
            if ($nombre === '') {
                continue;
            }
            $filas[] = [
                'nombre'     => $nombre,
                $claveValor  => round((float) ($valores[$i] ?? 0), 2),
            ];
        }
        return $filas;
    }
}
