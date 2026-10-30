<?php

namespace App\Livewire\Zona;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\CuentaCorriente as CuentaCorrienteModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.zone')]
class CuentaCorriente extends Component
{
    public function mount()
    {
        if (! Auth::guard('cliente')->check()) {
            return redirect()->route('home');
        }
    }

    public function descargar(int $id)
    {
        $cliente = Auth::guard('cliente')->user();

        $movimiento = CuentaCorrienteModel::where('cliente_id', $cliente->id)->findOrFail($id);

        if (! $movimiento->archivo_path || ! Storage::disk('public')->exists($movimiento->archivo_path)) {
            $this->dispatch('show-toast', ['message' => 'El archivo no está disponible', 'type' => 'error']);
            return;
        }

        return Storage::disk('public')->download($movimiento->archivo_path, $movimiento->archivo_nombre);
    }

    public function render()
    {
        $cliente = Auth::guard('cliente')->user();

        $movimientos = CuentaCorrienteModel::where('cliente_id', $cliente->id)
            ->orderBy('fecha', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.zona.cuenta-corriente', compact('movimientos'));
    }
}
