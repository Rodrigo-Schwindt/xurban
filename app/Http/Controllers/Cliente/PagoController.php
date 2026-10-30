<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Mail\PagoMail;
use App\Models\CarritoConfig;
use App\Models\Contact;
use App\Models\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PagoController extends Controller
{
    public function index()
    {
        $config = CarritoConfig::first();
        return view('livewire.zona.info-pagos', compact('config'));
    }

    public function enviar(Request $request)
    {
        $request->validate([
            'fecha'         => 'required|date',
            'importe'       => 'required|numeric|min:0',
            'banco'         => 'required|string|max:255',
            'sucursal'      => 'required|string|max:255',
            'facturas'      => 'nullable|string|max:255',
            'observaciones' => 'nullable|string|max:2000',
            'archivo'       => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [], [
            'archivo' => 'comprobante',
        ]);

        $archivo    = $request->file('archivo');
        $nombreOrig = $archivo->getClientOriginalName();
        $mime       = $archivo->getClientMimeType();
        $path       = $archivo->store('pagos/comprobantes', 'public');

        $cliente = Auth::guard('cliente')->user();

        $pago = Pago::create([
            'cliente_id'     => $cliente?->id,
            'fecha'          => $request->fecha,
            'importe'        => $request->importe,
            'banco'          => $request->banco,
            'sucursal'       => $request->sucursal,
            'facturas'       => $request->facturas,
            'observaciones'  => $request->observaciones,
            'archivo_path'   => $path,
            'archivo_nombre' => $nombreOrig,
            'archivo_mime'   => $mime,
        ]);

        $this->notifyAdmin($pago, $cliente);

        return redirect()->route('cliente.info-pagos')
            ->with('success', 'Comprobante enviado correctamente. Nos pondremos en contacto a la brevedad.');
    }

    private function notifyAdmin(Pago $pago, $cliente): void
    {
        $destino = optional(Contact::first())->mail_adm ?: config('mail.from.address');

        if (! $destino) {
            $pago->update(['mail_error' => 'No hay email administrativo configurado.']);
            return;
        }

        $data = [
            'fecha'          => $pago->fecha->format('Y-m-d'),
            'importe'        => $pago->importe,
            'banco'          => $pago->banco,
            'sucursal'       => $pago->sucursal,
            'facturas'       => $pago->facturas,
            'observaciones'  => $pago->observaciones,
            'archivo_path'   => \Illuminate\Support\Facades\Storage::disk('public')->path($pago->archivo_path),
            'archivo_nombre' => $pago->archivo_nombre,
            'archivo_mime'   => $pago->archivo_mime,
            'cliente'        => $cliente ? [
                'nombre'   => $cliente->nombre,
                'email'    => $cliente->email,
                'telefono' => $cliente->telefono,
            ] : null,
        ];

        try {
            Mail::to($destino)->send(new PagoMail($data));
            $pago->update(['mail_sent_at' => now(), 'mail_error' => null]);
        } catch (\Throwable $e) {
            Log::error('Error al enviar comprobante de pago: ' . $e->getMessage(), ['pago_id' => $pago->id]);
            $pago->update(['mail_error' => $e->getMessage()]);
        }
    }
}
