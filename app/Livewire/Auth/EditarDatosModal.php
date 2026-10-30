<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EditarDatosModal extends Component
{
    public bool $open = false;
    public string $nombre = '';
    public string $email = '';
    public string $telefono = '';
    public string $domicilio = '';
    public string $localidad = '';
    public string $provincia = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $successMessage = '';
    public string $errorMessage = '';

    protected $listeners = ['open-editar-datos' => 'openModal'];

    public function openModal(): void
    {
        $cliente = Auth::guard('cliente')->user();
        $this->nombre    = $cliente->nombre ?? '';
        $this->email     = $cliente->email ?? '';
        $this->telefono  = $cliente->telefono ?? '';
        $this->domicilio = $cliente->domicilio ?? '';
        $this->localidad = $cliente->localidad ?? '';
        $this->provincia = $cliente->provincia ?? '';
        $this->password  = '';
        $this->password_confirmation = '';
        $this->successMessage = '';
        $this->errorMessage   = '';
        $this->open = true;
    }

    public function closeModal(): void
    {
        $this->open = false;
    }

    public function guardar()
    {
        $this->errorMessage   = '';
        $this->successMessage = '';

        $rules = [
            'nombre'    => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'telefono'  => 'nullable|string|max:50',
            'domicilio' => 'nullable|string|max:255',
            'localidad' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
        ];

        if ($this->password) {
            $rules['password']              = 'required|min:8';
            $rules['password_confirmation'] = 'required|same:password';
        }

        $this->validate($rules);

        $cliente = Auth::guard('cliente')->user();

        // Verificar email único
        $emailTaken = \App\Models\Cliente::where('email', $this->email)
            ->where('id', '!=', $cliente->id)
            ->exists();

        if ($emailTaken) {
            $this->errorMessage = 'El email ya está en uso por otro cliente.';
            return;
        }

        $data = [
            'nombre'    => $this->nombre,
            'email'     => $this->email,
            'telefono'  => $this->telefono,
            'domicilio' => $this->domicilio,
            'localidad' => $this->localidad,
            'provincia' => $this->provincia,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        $cliente->update($data);

        $this->password              = '';
        $this->password_confirmation = '';
        $this->successMessage        = 'Datos actualizados correctamente.';
    }

    public function render()
    {
        return view('livewire.auth.editar-datos-modal');
    }
}
