<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarritoConfig;
use App\Models\ZonaEnvio;
use App\Support\MercadoPago;
use Illuminate\Http\Request;

/** Configuración de la tienda pública: envío gratis, retiro, datos de transferencia y zonas de envío */
class TiendaConfigController extends Controller
{
    public function edit()
    {
        return view('livewire.tienda.config', [
            'config'   => CarritoConfig::first() ?? new CarritoConfig(['tienda_retiro' => true]),
            'zonas'    => ZonaEnvio::orderBy('cp_desde')->get(),
            'mpActivo' => MercadoPago::configurado(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'tienda_envio_gratis_desde' => 'nullable|numeric|min:0',
            'tienda_info_transferencia' => 'nullable|string|max:5000',
        ]);

        $config = CarritoConfig::first() ?? new CarritoConfig();
        $config->fill([
            'tienda_envio_gratis_desde' => $data['tienda_envio_gratis_desde'] ?: null,
            'tienda_info_transferencia' => $data['tienda_info_transferencia'] ?? null,
            'tienda_retiro'             => $request->boolean('tienda_retiro'),
        ])->save();

        return back()->with('success', 'Configuración de la tienda guardada.');
    }
}
