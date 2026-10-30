<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\CuentaCorriente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CuentaCorrienteController extends Controller
{
    public function index(Request $request)
    {
        $clientes = Cliente::orderBy('nombre')->get();

        $clienteSeleccionado = $request->filled('cliente')
            ? Cliente::find($request->integer('cliente'))
            : null;

        $movimientos = $clienteSeleccionado
            ? CuentaCorriente::where('cliente_id', $clienteSeleccionado->id)
                ->orderBy('fecha', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate(15)
                ->withQueryString()
            : collect();

        return view('livewire.cuenta-corriente.index', compact('clientes', 'clienteSeleccionado', 'movimientos'));
    }

    /** Columnas de la cuenta corriente del Figma (vencimiento, tipo y saldos) */
    private const REGLAS_EXTRA = [
        'vencimiento'           => 'nullable|date',
        'tipo'                  => 'nullable|string|max:20',
        'haber'                 => 'nullable|numeric',
        'saldo'                 => 'nullable|numeric',
        'importe_origen'        => 'nullable|numeric',
        'importe_moneda_origen' => 'nullable|numeric',
    ];

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id'     => 'required|exists:clientes,id',
            'fecha'          => 'required|date',
            'numero_pedido'  => 'nullable|string|max:255',
            'numero_factura' => 'nullable|string|max:255',
            'importe'        => 'required|numeric|min:0',
            'archivo'        => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ] + self::REGLAS_EXTRA);

        $archivo = $request->file('archivo');
        $path    = $archivo->store('cuenta-corriente', 'public');

        CuentaCorriente::create([
            'cliente_id'     => $request->cliente_id,
            'fecha'          => $request->fecha,
            'numero_pedido'  => $request->numero_pedido,
            'numero_factura' => $request->numero_factura,
            'importe'        => $request->importe,
            'archivo_path'   => $path,
            'archivo_nombre' => $archivo->getClientOriginalName(),
        ] + $request->only(array_keys(self::REGLAS_EXTRA)));

        return redirect()->route('admin.cuenta-corriente', ['cliente' => $request->cliente_id])
            ->with('success', 'Movimiento agregado correctamente');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'fecha'          => 'required|date',
            'numero_pedido'  => 'nullable|string|max:255',
            'numero_factura' => 'nullable|string|max:255',
            'importe'        => 'required|numeric|min:0',
            'archivo'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ] + self::REGLAS_EXTRA);

        $movimiento = CuentaCorriente::findOrFail($id);
        $movimiento->fecha          = $request->fecha;
        $movimiento->numero_pedido  = $request->numero_pedido;
        $movimiento->numero_factura = $request->numero_factura;
        $movimiento->importe        = $request->importe;
        // Solo se tocan las columnas extra que vienen en el formulario (la tabla edita algunas)
        foreach (array_keys(self::REGLAS_EXTRA) as $campo) {
            if ($request->exists($campo)) {
                $movimiento->{$campo} = $request->input($campo) === '' ? null : $request->input($campo);
            }
        }

        if ($request->hasFile('archivo')) {
            if ($movimiento->archivo_path) {
                Storage::disk('public')->delete($movimiento->archivo_path);
            }
            $archivo = $request->file('archivo');
            $movimiento->archivo_path   = $archivo->store('cuenta-corriente', 'public');
            $movimiento->archivo_nombre = $archivo->getClientOriginalName();
        }

        $movimiento->save();

        return redirect()->route('admin.cuenta-corriente', ['cliente' => $movimiento->cliente_id])
            ->with('success', 'Movimiento actualizado');
    }

    public function destroy(int $id)
    {
        $movimiento = CuentaCorriente::findOrFail($id);
        $clienteId  = $movimiento->cliente_id;

        if ($movimiento->archivo_path) {
            Storage::disk('public')->delete($movimiento->archivo_path);
        }
        $movimiento->delete();

        return redirect()->route('admin.cuenta-corriente', ['cliente' => $clienteId])
            ->with('success', 'Movimiento eliminado');
    }
}
