<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comprador;
use Illuminate\Http\Request;

/**
 * Compradores de la tienda online: se registran solos desde el ícono de usuario del sitio y no necesitan aprobación.
 * (Los distribuidores son otra cosa: App\Models\Cliente, sección "Cuentas de distribuidores".)
 */
class CompradorController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $compradores = Comprador::query()
            ->whereSearch(['nombre', 'email', 'celular', 'cuit', 'localidad'], $search)
            ->withCount('ventas')
            ->withSum(['ventas as total_pagado' => fn ($q) => $q->whereNotNull('pagada_at')], 'total')
            ->withMax('ventas', 'created_at')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('livewire.compradores.index', [
            'compradores' => $compradores,
            'search'      => $search,
            'total'       => Comprador::count(),
        ]);
    }

    public function destroy(Comprador $comprador)
    {
        // Las ventas quedan (comprador_id pasa a null): no se pierde el historial de la tienda
        $comprador->delete();

        return response()->json(['success' => 'Comprador eliminado. Sus compras siguen en Ventas tienda online.']);
    }
}
