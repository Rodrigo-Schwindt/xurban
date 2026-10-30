<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactoMensaje;
use Illuminate\Http\Request;

class ContactoMensajeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $estado = (string) $request->get('estado', 'todos');

        $mensajes = ContactoMensaje::query()
            ->whereSearch(['name', 'company', 'email', 'phone', 'message'], $search)
            ->when(in_array($estado, $this->estados(), true), fn ($q) => $q->where('estado', $estado))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('livewire.contacto-mensajes.index', compact('mensajes', 'search', 'estado'));
    }

    public function show(ContactoMensaje $mensaje)
    {
        $mensaje->marcarLeida();

        return view('livewire.contacto-mensajes.show', compact('mensaje'));
    }

    public function updateEstado(Request $request, ContactoMensaje $mensaje)
    {
        $data = $request->validate([
            'estado' => 'required|in:' . implode(',', $this->estados()),
        ]);

        $mensaje->estado = $data['estado'];
        $mensaje->respondida_at = $data['estado'] === ContactoMensaje::ESTADO_RESPONDIDO ? now() : null;
        $mensaje->save();

        return back()->with('success', 'Estado actualizado.');
    }

    public function destroy(ContactoMensaje $mensaje)
    {
        $mensaje->delete();

        return redirect()->route('admin.contacto-mensajes.index')->with('success', 'Mensaje eliminado.');
    }

    private function estados(): array
    {
        return [
            ContactoMensaje::ESTADO_PENDIENTE,
            ContactoMensaje::ESTADO_RESPONDIDO,
            ContactoMensaje::ESTADO_DESCARTADO,
        ];
    }
}
