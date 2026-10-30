<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SolicitudCertificado;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Pedidos de certificado que llegan desde "Experiencia de usuario" */
class SolicitudCertificadoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $estado = array_key_exists($request->get('estado'), SolicitudCertificado::ESTADOS) ? $request->get('estado') : '';

        $solicitudes = SolicitudCertificado::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nombre', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('lote', 'like', "%{$search}%")
                ->orWhere('remito', 'like', "%{$search}%")))
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('livewire.solicitudes-certificado.index', compact('solicitudes', 'search', 'estado'));
    }

    public function show(SolicitudCertificado $solicitud)
    {
        return view('livewire.solicitudes-certificado.show', compact('solicitud'));
    }

    public function updateEstado(Request $request, SolicitudCertificado $solicitud)
    {
        $data = $request->validate(['estado' => ['required', Rule::in(array_keys(SolicitudCertificado::ESTADOS))]]);

        $solicitud->update([
            'estado' => $data['estado'],
            'respondida_at' => $data['estado'] === 'respondida' ? ($solicitud->respondida_at ?? now()) : $solicitud->respondida_at,
        ]);

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(SolicitudCertificado $solicitud)
    {
        $solicitud->delete();

        return response()->json(['success' => 'Solicitud eliminada.']);
    }
}
